<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use App\Models\Payment;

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
            'payment_status' => 'required|in:pending,completed,failed'
        ]);

        $order = Order::findOrFail($orderId);

        $payment = $order->payment;

        if (!$payment) {
            $payment = new Payment();
            $payment->order_id = $order->id;
            $payment->payment_method = strtoupper($order->payment_method ?? 'COD');
            $payment->amount = $order->amount;
        }

        $isStripe = strtolower((string) $order->payment_method) === 'stripe';
        $payment->payment_status = $isStripe ? 'completed' : $request->payment_status;
        $payment->save();

        return redirect()->route('admin.payment-status.index')
            ->with('success', 'Payment status updated successfully!');
    }
}
