<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Address;
use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use Illuminate\Support\Facades\DB;
use App\Models\ProductVariant;
use Illuminate\Validation\Rule;
use RuntimeException;

class CheckoutController extends Controller
{
    public function index()
    {
        $cart = auth()->check() ? (auth()->user()->cart_json ?? []) : session()->get('cart', []);

        if (empty($cart)) {
            return redirect()->route('cart.index')
                ->with('error', 'Your cart is empty');
        }

        $total = array_reduce($cart, function ($carry, $item) {
            return $carry + ($item['price'] * $item['quantity']);
        }, 0);

        $stripeCurrency = strtoupper((string) config('services.stripe.currency', 'INR'));
        $exchangeRate = (float) config('services.stripe.exchange_rate', 1);
        $stripeAmount = $stripeCurrency === 'INR'
            ? $total
            : ($exchangeRate > 0 ? $total * $exchangeRate : $total);

        $addresses = auth()->check()
            ? Address::where('user_id', auth()->id())->latest()->get()
            : collect();

        return view('checkout', [
            'cart' => $cart,
            'total' => $total,
            'stripe_currency' => $stripeCurrency,
            'stripe_amount' => $stripeAmount,
            'addresses' => $addresses,
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'saved_address_id' => [
                'required',
                Rule::exists('addresses', 'id')->where(fn ($q) => $q->where('user_id', auth()->id())),
            ],
            'payment_method' => ['required', Rule::in(['cod', 'stripe', 'bank', 'bank_transfer'])],
            'bank_reference' => ['nullable', 'string', 'max:100', 'required_if:payment_method,bank,bank_transfer'],
            'terms' => ['accepted'],
        ]);

        $address = Address::where('id', $request->saved_address_id)
            ->where('user_id', auth()->id())
            ->first();

        if (!$address || empty($address->phone)) {
            return back()->with('error', 'Selected address is missing phone number.');
        }


        $cart = auth()->check()
            ? (auth()->user()->cart_json ?? [])
            : session()->get('cart', []);

        if (empty($cart)) {
            return redirect()->route('cart.index')
                ->with('error', 'Your cart is empty');
        }

        if ($request->payment_method === 'stripe') {
            return back()->with('error', 'Online payment must be completed first.');
        }

        $paymentMethod = $request->payment_method === 'bank' ? 'bank_transfer' : $request->payment_method;
        $bankReference = $paymentMethod === 'bank_transfer'
            ? trim((string) $request->input('bank_reference'))
            : null;

        DB::beginTransaction();

        try {
            $total = 0;
            foreach ($cart as $item) {
                $total += $item['price'] * $item['quantity'];
            }

            $groupRequested = [];
            foreach ($cart as $item) {
                $variantId = (int) ($item['variant_id'] ?? 0);
                $qty = (int) ($item['quantity'] ?? 0);
                if (!$variantId || $qty < 1) {
                    throw new RuntimeException('Invalid cart variant.');
                }

                $variant = ProductVariant::where('id', $variantId)->lockForUpdate()->first();
                if (!$variant) {
                    throw new RuntimeException('Invalid cart variant.');
                }

                $groupKey = $variant->product_id . '|' . $variant->size;
                if (!isset($groupRequested[$groupKey])) {
                    $groupRequested[$groupKey] = [
                        'product_id' => (int) $variant->product_id,
                        'size' => (string) $variant->size,
                        'qty' => 0,
                    ];
                }
                $groupRequested[$groupKey]['qty'] += $qty;
            }

            foreach ($cart as $item) {
                $variantId = (int) ($item['variant_id'] ?? 0);
                $qty = (int) ($item['quantity'] ?? 0);

                $variant = $variantId ? ProductVariant::find($variantId) : null;
                if (!$variant || $qty < 1) {
                    return redirect()->route('cart.index')
                        ->with('error', 'Invalid cart item found. Please update your cart.');
                }

                if ($qty > (int) $variant->stock_quantity) {
                    return redirect()->route('cart.index')
                        ->with('error', "Stock not available, only {$variant->stock_quantity} available for size {$variant->size}.");
                }
            }

            foreach ($groupRequested as $group) {
                $sizeVariants = ProductVariant::where('product_id', $group['product_id'])
                    ->where('size', $group['size'])
                    ->lockForUpdate()
                    ->get();

                if ($sizeVariants->isEmpty()) {
                    throw new RuntimeException('Invalid cart variant.');
                }

                $available = (int) $sizeVariants->min('stock_quantity');
                if ($available < $group['qty']) {
                    throw new RuntimeException("Insufficient stock for size {$group['size']}.");
                }
            }

            $order = Order::create([
                'user_id' => auth()->id(),
                'payment_method' => $paymentMethod,
                'order_status' => 'order_placed',
                'amount' => $total,
                'currency' => 'INR',
                'full_name' => $address->full_name,
                'phone' => $address->phone,
                'address' => $address->address,
                'city' => $address->city,
                'zip' => $address->zip,
                'notes' => $bankReference ? ('Bank Ref: ' . $bankReference) : null,
            ]);
            $order->assignOrderNoIfMissing();

            foreach ($cart as $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item['product_id'] ?? null,
                    'product_variant_id' => $item['variant_id'] ?? null,
                    'product_name' => $item['name'],
                    'size' => $item['size'] ?? null,
                    'color' => null,
                    'price' => $item['price'],
                    'quantity' => $item['quantity'],
                    'total' => $item['price'] * $item['quantity'],
                ]);
            }

            foreach ($groupRequested as $group) {
                ProductVariant::where('product_id', $group['product_id'])
                    ->where('size', $group['size'])
                    ->decrement('stock_quantity', $group['qty']);
            }

            Payment::create([
                'order_id' => $order->id,
                'payment_method' => $paymentMethod,
                'payment_status' => in_array($paymentMethod, ['cod', 'bank_transfer'], true) ? 'pending' : 'paid',
                'amount' => $total,
                'transaction_id' => $paymentMethod === 'bank_transfer' ? $bankReference : null,
            ]);

            DB::commit();


            if (auth()->check()) {
                auth()->user()->update(['cart_json' => null]);
            } else {
                session()->forget('cart');
            }

            return redirect()->route('order.success')
                ->with('success', 'Order placed successfully!')
                ->with('last_order_id', $order->id);

        } catch (\Exception $e) {
            DB::rollback();

            return back()->with('error', $e->getMessage());
        }
    }
}

