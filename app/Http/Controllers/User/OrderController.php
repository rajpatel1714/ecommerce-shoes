<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Order;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::where('user_id', auth()->id())
                        ->with(['items.product.images'])
                        ->latest()
                        ->paginate(10);

        return view('orders.index', compact('orders'));
    }

    public function show(Order $order)
    {
        abort_unless($order->user_id === auth()->id(), 403);
        $order->load(['items.product.images']);
        return view('orders.show', compact('order'));
    }

    public function cancel(Order $order)
    {
        abort_unless($order->user_id === auth()->id(), 403);

        $statusRaw = strtolower(str_replace(' ', '_', (string) ($order->order_status ?? 'order_placed')));
        $isCanceled = in_array($statusRaw, ['canceled', 'cancelled'], true);
        $status = $isCanceled ? 'canceled' : $statusRaw;

        if ($status === 'canceled') {
            return back()->with('success', 'Order is already canceled.');
        }

        if (!in_array($status, ['order_placed', 'dispatched'], true)) {
            return back()->with('error', 'This order can no longer be canceled.');
        }

        $order->order_status = 'canceled';
        $order->save();

        return back()->with('success', 'Order canceled successfully.');
    }
}
