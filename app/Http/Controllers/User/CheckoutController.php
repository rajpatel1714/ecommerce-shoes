<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Address;
use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Notifications\OrderStatusNotification;
use Illuminate\Support\Facades\DB;
use App\Models\ProductVariant;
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
            'saved_address_id' => ['required', 'exists:addresses,id'],
            'payment_method'   => ['required'],
            'terms'            => ['accepted'],
        ]);

        $address = Address::where('id', $request->saved_address_id)
            ->where('user_id', auth()->id())
            ->first();

        $cart = auth()->check()
            ? (auth()->user()->cart_json ?? [])
            : session()->get('cart', []);

        if (empty($cart)) {
            return redirect()->route('cart.index')
                ->with('error', 'Your cart is empty');
        }

        if ($request->payment_method === 'stripe') {
            return back()->with('error', 'Stripe payment must be completed first.');
        }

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
                'payer_email' => auth()->user()->email,
                'payment_method' => $request->payment_method,
                'order_status' => 'order_placed',
                'amount' => $total,
                'currency' => 'INR',
                'full_name' => $address->full_name,
                'phone' => $address->phone,
                'address' => $address->address,
                'city' => $address->city,
                'zip' => $address->zip,
                'notes' => null,
            ]);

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
                'payment_method' => $request->payment_method,
                'payment_status' => $request->payment_method === 'cod' ? 'pending' : 'paid',
                'amount' => $total,
                'transaction_id' => null,
            ]);

            DB::commit();

            if (auth()->check()) {
                auth()->user()->update(['cart_json' => null]);
            } else {
                session()->forget('cart');
            }

            return redirect()->route('home')
                ->with('success', 'Order placed successfully!');
        } catch (\Exception $e) {
            DB::rollback();

            return back()->with('error', $e->getMessage());
        }
    }
}
