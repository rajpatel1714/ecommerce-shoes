<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\AdminUser;
use Illuminate\Http\Request;
use App\Models\Payment;
use Illuminate\Notifications\DatabaseNotification;

class PaymentStatusController extends Controller
{
    public function index()
    {
        $orders = Order::with(['user', 'payment'])->latest()->paginate(10);
        return view('admin.payment-status.index', compact('orders'));
    }

    public function update(Request $request, $orderId)
    {
        $request->validate([
            'payment_status' => 'required|in:pending,paid'
        ]);

        $order = Order::findOrFail($orderId);

        $payment = $order->payment;

        if (!$payment) {
            $payment = new Payment();
            $payment->order_id = $order->id;
            $payment->payment_method = strtoupper($order->payment_method ?? 'COD');
            $payment->amount = $order->amount;
        }

        $onlineMethods = ['stripe', 'razorpay_upi'];
        $isOnline = in_array(strtolower((string) $order->payment_method), $onlineMethods, true);
        $orderStatusRaw = strtolower(str_replace(' ', '_', (string) ($order->order_status ?? 'order_placed')));
        $isDelivered = $orderStatusRaw === 'delivered';
        $currentPaymentStatus = strtolower((string) ($payment->payment_status ?? 'pending'));

        if (!$isStripe && strtolower((string) $order->payment_method) === 'cod' && $request->payment_status === 'paid' && !$isDelivered) {
            return redirect()->route('admin.payment-status.index')
                ->with('error', 'Products has not delivered yet.');
        }

        // Once marked paid, do not allow reverting to pending.
        if ($currentPaymentStatus === 'paid' && $request->payment_status !== 'paid') {
            return redirect()->route('admin.payment-status.index')
                ->with('error', 'Paid status cannot be changed back to pending.');
        }

        $payment->payment_status = $isOnline ? 'paid' : $request->payment_status;
        $payment->save();

        // COD delivered-payment reminder should disappear once payment is marked as paid.
        if (!$isStripe && strtolower((string) $order->payment_method) === 'cod' && $payment->payment_status === 'paid') {
            AdminUser::query()->each(function (AdminUser $admin) use ($order) {
                $relatedUnread = $admin->unreadNotifications
                    ->filter(function (DatabaseNotification $notification) use ($order) {
                        $data = (array) $notification->data;
                        return ($data['type'] ?? null) === 'cod_delivered_pending_payment'
                            && (int) ($data['order_id'] ?? 0) === (int) $order->id;
                    });

                if ($relatedUnread->isNotEmpty()) {
                    $relatedUnread->markAsRead();
                }
            });
        }

        return redirect()->route('admin.payment-status.index')
            ->with('success', 'Payment status updated successfully!');
    }
}
