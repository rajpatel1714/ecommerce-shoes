<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Address;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use App\Models\OrderItem;
use App\Models\ProductVariant;
use Illuminate\Support\Facades\DB;
use RuntimeException;


class StripeController extends Controller
{
    public function createCheckoutSession(Request $request)
    {
        $secretKey = config('services.stripe.secret');
        if (!$secretKey) {
            return response()->json(['error' => 'Stripe secret key not configured.'], 500);
        }

        $cart = auth()->check()
            ? (auth()->user()->cart_json ?? [])
            : session()->get('cart', []);

        if (empty($cart)) {
            return response()->json(['error' => 'Cart is empty.'], 422);
        }

        $total = array_reduce($cart, function ($carry, $item) {
            $price = isset($item['price']) ? (float) $item['price'] : 0;
            $qty = isset($item['quantity']) ? (int) $item['quantity'] : 0;
            return $carry + ($price * $qty);
        }, 0.0);

        $currency = strtolower((string) config('services.stripe.currency', 'inr'));
        $amount = (int) round($total * 100);

        $baseUrl = $request->getSchemeAndHttpHost();
        $successUrl = $baseUrl . route('stripe.success', [], false) . '?session_id={CHECKOUT_SESSION_ID}';
        $cancelUrl = $baseUrl . route('stripe.cancel', [], false);

        $addressId = $request->input('address_id');
        $savedAddress = null;
        if ($addressId) {
            $savedAddress = Address::where('user_id', auth()->id())
                ->where('id', $addressId)
                ->first();
        }

        $meta = [
            'full_name' => $savedAddress?->full_name ?? $request->input('full_name'),
            'phone' => $savedAddress?->phone ?? $request->input('phone'),
            'address' => $savedAddress?->address ?? $request->input('address'),
            'state' => $savedAddress?->state ?? $request->input('state'),
            'city' => $savedAddress?->city ?? $request->input('city'),
            'zip' => $savedAddress?->zip ?? $request->input('zip'),
        ];

        $hasSaved = Address::where('user_id', auth()->id())->exists();
        if ($hasSaved && !$savedAddress) {
            return response()->json([
                'error' => 'Please select a saved delivery address.'
            ], 422);
        }

        $required = ['full_name', 'phone', 'address', 'state', 'city', 'zip'];
        foreach ($required as $field) {
            if (empty($meta[$field])) {
                return response()->json([
                    'error' => 'Please select or enter a complete delivery address.'
                ], 422);
            }
        }

        if (!$savedAddress && $request->boolean('save_address')) {
            Address::create([
                'user_id' => auth()->id(),
                'full_name' => $meta['full_name'],
                'phone' => $meta['phone'],
                'address' => $meta['address'],
                'state' => $meta['state'],
                'city' => $meta['city'],
                'zip' => $meta['zip'],
                'is_default' => false,
            ]);
        }
        session()->put('stripe_order_meta', $meta);

        // Stock pre-check before creating Stripe session
        foreach ($cart as $item) {
            $variantId = (int) ($item['variant_id'] ?? 0);
            $qty = (int) ($item['quantity'] ?? 0);

            if (!$variantId || $qty < 1) {
                return response()->json(['error' => 'Invalid cart item.'], 422);
            }

            $variant = ProductVariant::find($variantId);

            if (!$variant) {
                return response()->json(['error' => 'Selected product variant not found.'], 422);
            }

            if ((int) $variant->stock_quantity < $qty) {
                return response()->json([
                    'error' => "Only {$variant->stock_quantity} left for size {$variant->size}."
                ], 422);
            }
        }
        
        $response = Http::asForm()
            ->withToken($secretKey)
            ->post('https://api.stripe.com/v1/checkout/sessions', [
                'mode' => 'payment',
                'success_url' => $successUrl,
                'cancel_url' => $cancelUrl,
                'customer_email' => auth()->user()->email,
                'line_items[0][price_data][currency]' => $currency,
                'line_items[0][price_data][product_data][name]' => 'Footwear Order',
                'line_items[0][price_data][unit_amount]' => $amount,
                'line_items[0][quantity]' => 1,
                'metadata[user_id]' => (string) auth()->id(),
            ]);

        if (!$response->successful()) {
            Log::error('Stripe checkout session failed.', [
                'status' => $response->status(),
                'body' => $response->json(),
            ]);
            return response()->json(['error' => 'Stripe checkout session failed.'], 500);
        }

        $session = $response->json();

        return response()->json([
            'url' => $session['url'] ?? null,
            'id' => $session['id'] ?? null,
        ]);
    }

    public function success(Request $request)
    {
        $secretKey = config('services.stripe.secret');
        $sessionId = $request->query('session_id');
        $order = null;

        if (!$secretKey || !$sessionId) {
            return redirect()->route('order.success')
                ->with('last_order_id', $order?->id);
        }

        $sessionResponse = Http::withToken($secretKey)
            ->get("https://api.stripe.com/v1/checkout/sessions/{$sessionId}");

        if (!$sessionResponse->successful()) {
            return redirect()->route('order.success')
                ->with('last_order_id', $order?->id);
        }

        $session = $sessionResponse->json();
        if (($session['payment_status'] ?? null) !== 'paid') {
            return redirect()->route('checkout')
                ->with('error', 'Payment not completed.');
        }

        $existingOrder = Order::where('stripe_session_id', $session['id'] ?? $sessionId)->first();
        if ($existingOrder) {
            return redirect()->route('order.success')
                ->with('last_order_id', $existingOrder?->id);
        }

        $paymentIntentId = $session['payment_intent'] ?? null;

        $payment = null;
        if ($paymentIntentId) {
            $paymentResponse = Http::withToken($secretKey)
                ->get("https://api.stripe.com/v1/payment_intents/{$paymentIntentId}");
            $payment = $paymentResponse->successful() ? $paymentResponse->json() : null;
        }

        $meta = session()->get('stripe_order_meta', []);
        session()->forget('stripe_order_meta');

        $cart = auth()->check()
            ? (auth()->user()->cart_json ?? [])
            : session()->get('cart', []);

        if (empty($cart)) {
            return redirect()->route('cart.index')
                ->with('error', 'Cart is empty.');
        }

        $amount = isset($session['amount_total']) ? ((int) $session['amount_total']) / 100 : null;
        $currency = isset($session['currency']) ? strtoupper($session['currency']) : 'INR';

        $order = null;
        try {
            DB::transaction(function () use ($cart, $session, $sessionId, $paymentIntentId, $payment, $meta, $amount, $currency, &$order) {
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
                    'payment_method' => 'stripe',
                    'stripe_session_id' => $session['id'] ?? $sessionId,
                    'stripe_payment_intent_id' => $paymentIntentId,
                    'order_status' => 'order_placed',
                    'amount' => $amount ?? 0,
                    'currency' => $currency,
                    'full_name' => $meta['full_name'] ?? null,
                    'phone' => $meta['phone'] ?? null,
                    'address' => $meta['address'] ?? null,
                    'state' => $meta['state'] ?? null,
                    'city' => $meta['city'] ?? null,
                    'zip' => $meta['zip'] ?? null,
                    'cart_items' => $cart,
                    'stripe_response' => [
                        'session' => $session,
                        'payment_intent' => $payment,
                    ],
                ]);
                $order->assignOrderNoIfMissing();

                foreach ($cart as $item) {
                    $variantId = (int) ($item['variant_id'] ?? 0);
                    $qty = (int) ($item['quantity'] ?? 0);

                    OrderItem::create([
                        'order_id' => $order->id,
                        'product_id' => $item['product_id'] ?? null,
                        'product_variant_id' => $variantId,
                        'product_name' => $item['name'] ?? 'Product',
                        'size' => $item['size'] ?? null,
                        'color' => null,
                        'price' => $item['price'] ?? 0,
                        'quantity' => $qty,
                        'total' => ($item['price'] ?? 0) * $qty,
                    ]);
                }

                foreach ($groupRequested as $group) {
                    ProductVariant::where('product_id', $group['product_id'])
                        ->where('size', $group['size'])
                        ->decrement('stock_quantity', $group['qty']);
                }
            });
        } catch (\Throwable $e) {
            return redirect()->route('checkout')->with('error', $e->getMessage());
        }

        if (auth()->check()) {
            $user = auth()->user();
            $user->update(['cart_json' => []]);
        }
        session()->forget('cart');

        return redirect()->route('order.success')
            ->with('last_order_id', $order?->id);
    }

    public function cancel()
    {
        return redirect()->route('checkout')
            ->with('error', 'Payment canceled. Please try again.');
    }
}

