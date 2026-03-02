<?php

namespace App\Http\Controllers;

use App\Models\Address;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\ProductVariant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;
use RuntimeException;

class RazorpayController extends Controller
{
    public function createUpiLink(Request $request)
    {
        $request->validate([
            'address_id' => [
                'required',
                Rule::exists('addresses', 'id')->where(fn ($q) => $q->where('user_id', auth()->id())),
            ],
            'terms' => ['accepted'],
        ]);

        $address = Address::where('id', $request->input('address_id'))
            ->where('user_id', auth()->id())
            ->first();

        if (!$address || empty($address->phone)) {
            return response()->json(['error' => 'Selected address is missing phone number.'], 422);
        }

        $key = (string) config('services.razorpay.key');
        $secret = (string) config('services.razorpay.secret');
        if ($key === '' || $secret === '') {
            return response()->json(['error' => 'Razorpay keys are not configured.'], 500);
        }

        $cart = auth()->check()
            ? (auth()->user()->cart_json ?? [])
            : session()->get('cart', []);

        if (empty($cart)) {
            return response()->json(['error' => 'Cart is empty.'], 422);
        }

        $total = array_reduce($cart, function ($carry, $item) {
            $price = (float) ($item['price'] ?? 0);
            $qty = (int) ($item['quantity'] ?? 0);
            return $carry + ($price * $qty);
        }, 0.0);

        if ($total <= 0) {
            return response()->json(['error' => 'Invalid cart amount.'], 422);
        }

        DB::beginTransaction();
        try {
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
                'payment_method' => 'razorpay_upi',
                'order_status' => 'order_placed',
                'amount' => $total,
                'currency' => 'INR',
                'full_name' => $address->full_name,
                'phone' => $address->phone,
                'address' => $address->address,
                'city' => $address->city,
                'zip' => $address->zip,
                'notes' => 'Awaiting Razorpay UPI payment.',
            ]);
            $order->assignOrderNoIfMissing();

            foreach ($cart as $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item['product_id'] ?? null,
                    'product_variant_id' => $item['variant_id'] ?? null,
                    'product_name' => $item['name'] ?? 'Product',
                    'size' => $item['size'] ?? null,
                    'color' => null,
                    'price' => $item['price'] ?? 0,
                    'quantity' => $item['quantity'] ?? 0,
                    'total' => ($item['price'] ?? 0) * ($item['quantity'] ?? 0),
                ]);
            }

            foreach ($groupRequested as $group) {
                ProductVariant::where('product_id', $group['product_id'])
                    ->where('size', $group['size'])
                    ->decrement('stock_quantity', $group['qty']);
            }

            $payment = Payment::create([
                'order_id' => $order->id,
                'payment_method' => 'razorpay_upi',
                'payment_status' => 'pending',
                'amount' => $total,
                'transaction_id' => null,
            ]);

            $callbackUrl = route('razorpay.success', ['order' => $order->id]);
            $amountPaise = (int) round($total * 100);

            $response = Http::withBasicAuth($key, $secret)
                ->asJson()
                ->post('https://api.razorpay.com/v1/payment_links', [
                    'amount' => $amountPaise,
                    'currency' => 'INR',
                    'accept_partial' => false,
                    'description' => 'Footwear order ' . ($order->order_no ?? ('#' . $order->id)),
                    'reference_id' => substr((string) ($order->order_no ?? ('FW-' . $order->id)), 0, 40),
                    'customer' => [
                        'name' => (string) ($address->full_name ?? auth()->user()->name),
                        'email' => (string) auth()->user()->email,
                        'contact' => preg_replace('/\D+/', '', (string) $address->phone),
                    ],
                    'notify' => [
                        'sms' => false,
                        'email' => false,
                    ],
                    'reminder_enable' => false,
                    'callback_url' => $callbackUrl,
                    'callback_method' => 'get',
                    'upi_link' => true,
                    'notes' => [
                        'order_id' => (string) $order->id,
                        'user_id' => (string) auth()->id(),
                    ],
                ]);

            if (!$response->successful()) {
                Log::error('Razorpay payment link creation failed.', [
                    'status' => $response->status(),
                    'body' => $response->json(),
                    'order_id' => $order->id,
                ]);
                throw new RuntimeException('Razorpay payment link creation failed.');
            }

            $linkId = (string) ($response->json('id') ?? '');
            $shortUrl = (string) ($response->json('short_url') ?? '');
            if ($linkId === '' || $shortUrl === '') {
                throw new RuntimeException('Invalid Razorpay payment link response.');
            }

            $payment->transaction_id = $linkId;
            $payment->save();

            $order->notes = trim(($order->notes ? ($order->notes . ' ') : '') . 'Razorpay Link: ' . $linkId);
            $order->save();

            DB::commit();

            return response()->json([
                'url' => $shortUrl,
                'order_id' => $order->id,
                'order_no' => $order->order_no,
            ]);
        } catch (\Throwable $e) {
            DB::rollBack();
            return response()->json(['error' => $e->getMessage()], 422);
        }
    }

    public function success(Request $request, Order $order)
    {
        abort_unless($order->user_id === auth()->id(), 403);

        $payment = $order->payment;
        if (!$payment) {
            return redirect()->route('checkout')
                ->with('error', 'Payment record not found for this order.');
        }

        if (strtolower((string) $payment->payment_status) === 'paid') {
            $this->clearUserCart();
            return redirect()->route('order.success')->with('last_order_id', $order->id);
        }

        $key = (string) config('services.razorpay.key');
        $secret = (string) config('services.razorpay.secret');
        if ($key === '' || $secret === '') {
            return redirect()->route('checkout')
                ->with('error', 'Razorpay keys are not configured.');
        }

        $linkId = (string) ($request->query('razorpay_payment_link_id') ?: $payment->transaction_id);
        if ($linkId === '') {
            return redirect()->route('checkout')
                ->with('error', 'Razorpay link id is missing.');
        }

        $response = Http::withBasicAuth($key, $secret)
            ->get("https://api.razorpay.com/v1/payment_links/{$linkId}");

        if (!$response->successful()) {
            return redirect()->route('checkout')
                ->with('error', 'Unable to verify Razorpay payment.');
        }

        $link = $response->json();
        $status = strtolower((string) ($link['status'] ?? ''));
        if ($status !== 'paid') {
            return redirect()->route('checkout')
                ->with('error', 'Payment not completed yet. Please try again.');
        }

        DB::transaction(function () use ($order, $payment, $link, $linkId) {
            $paymentEntity = (array) ($link['payments'][0] ?? []);
            $gatewayPaymentId = (string) ($paymentEntity['payment_id'] ?? '');

            $payment->payment_method = 'razorpay_upi';
            $payment->payment_status = 'paid';
            $payment->transaction_id = (string) ($payment->transaction_id ?: $linkId);
            $payment->save();

            $existingNotes = (string) ($order->notes ?? '');
            if ($gatewayPaymentId !== '' && !str_contains($existingNotes, $gatewayPaymentId)) {
                $order->notes = trim($existingNotes . ' Razorpay Payment: ' . $gatewayPaymentId);
            }
            $order->save();
        });

        $this->clearUserCart();

        return redirect()->route('order.success')
            ->with('last_order_id', $order->id);
    }

    public function webhook(Request $request)
    {
        $secret = (string) config('services.razorpay.webhook_secret');
        if ($secret === '') {
            return response()->json(['ok' => false, 'error' => 'Webhook secret not configured'], 400);
        }

        $signature = (string) $request->header('X-Razorpay-Signature', '');
        $rawPayload = $request->getContent();
        $expectedSignature = hash_hmac('sha256', $rawPayload, $secret);

        if (!hash_equals($expectedSignature, $signature)) {
            return response()->json(['ok' => false, 'error' => 'Invalid signature'], 400);
        }

        $event = (string) $request->input('event', '');
        if ($event !== 'payment_link.paid') {
            return response()->json(['ok' => true]);
        }

        $linkEntity = (array) $request->input('payload.payment_link.entity', []);
        $paymentEntity = (array) $request->input('payload.payment.entity', []);
        $linkId = (string) ($linkEntity['id'] ?? '');
        $gatewayPaymentId = (string) ($paymentEntity['id'] ?? '');

        if ($linkId === '') {
            return response()->json(['ok' => true]);
        }

        $payment = Payment::where('transaction_id', $linkId)->first();
        if (!$payment) {
            return response()->json(['ok' => true]);
        }

        if (strtolower((string) $payment->payment_status) !== 'paid') {
            $payment->payment_status = 'paid';
            $payment->payment_method = 'razorpay_upi';
            $payment->save();

            $order = $payment->order;
            if ($order) {
                $existingNotes = (string) ($order->notes ?? '');
                if ($gatewayPaymentId !== '' && !str_contains($existingNotes, $gatewayPaymentId)) {
                    $order->notes = trim($existingNotes . ' Razorpay Payment: ' . $gatewayPaymentId);
                    $order->save();
                }

                if ($order->user) {
                    $order->user->update(['cart_json' => []]);
                }
            }
        }

        return response()->json(['ok' => true]);
    }

    private function clearUserCart(): void
    {
        if (auth()->check()) {
            auth()->user()->update(['cart_json' => []]);
        }
        session()->forget('cart');
    }
}
