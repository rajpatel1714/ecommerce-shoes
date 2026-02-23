<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;
use App\Notifications\OrderStatusNotification;

class OrderController extends Controller
{
    public function updateStatus(Request $request, $id)
    {
        $order = Order::findOrFail($id);
        $previousStatus = $order->order_status;

        $request->validate([
            'order_status' => 'required|string',
            'notes' => 'nullable|string|required_if:order_status,rejected'
        ]);

        $order->order_status = $request->order_status;
        $order->notes = $order->order_status === 'rejected' ? $request->notes : null;
        $order->save();

        // Notify user when admin changes order to rejected or approved.
        if (
            $order->user &&
            $previousStatus !== $order->order_status &&
            in_array($order->order_status, ['rejected', 'approved'], true)
        ) {
            $order->user->notify(new OrderStatusNotification($order));
        }

        return back()->with('success', 'Order status updated successfully.');
    }
}
