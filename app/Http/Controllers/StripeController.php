<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Address;
use App\Notifications\OrderStatusNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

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

        $response = Http::asForm()
            ->withToken($secretKey)
            ->post('https://api.stripe.com/v1/checkout/sessions', [
                'mode' => 'payment',
                'success_url' => $successUrl,
                'cancel_url' => $cancelUrl,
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

        if (!$secretKey || !$sessionId) {
            return redirect()->route('order.success');
        }

        $sessionResponse = Http::withToken($secretKey)
            ->get("https://api.stripe.com/v1/checkout/sessions/{$sessionId}");

        if (!$sessionResponse->successful()) {
            return redirect()->route('order.success');
        }

        $session = $sessionResponse->json();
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

        $amount = isset($session['amount_total']) ? ((int) $session['amount_total']) / 100 : null;
        $currency = isset($session['currency']) ? strtoupper($session['currency']) : 'INR';
        $paymentStatus = ($session['payment_status'] ?? null) === 'paid'
            ? 'completed'
            : 'pending';


        Order::create([
            'user_id' => auth()->id(),
            'payment_method' => 'stripe',
            'stripe_session_id' => $session['id'] ?? null,
            'stripe_payment_intent_id' => $paymentIntentId,
            'order_status' => 'approved',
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

        if (auth()->check()) {
            $user = auth()->user();
            $user->update(['cart_json' => []]);
        }
        session()->forget('cart');

        if (auth()->check()) {
            $latestOrder = Order::where('user_id', auth()->id())->latest()->first();
            if ($latestOrder) {
                auth()->user()->notify(new OrderStatusNotification($latestOrder));
            }
        }

        return redirect()->route('order.success');
    }

    public function cancel()
    {
        return redirect()->route('checkout')
            ->with('error', 'Payment canceled. Please try again.');
    }
}
