<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\AdminUser;
use App\Notifications\OrderStatusNotification;
use App\Notifications\AdminCodDeliveredNotification;
use App\Models\Payment;
use Illuminate\Notifications\DatabaseNotification;
use App\Models\ProductVariant;
use Illuminate\Support\Facades\DB;


class OrderController extends Controller
{
    public function updateStatus(Request $request, $id)
    {
        $order = Order::with('items')->findOrFail($id);
        $previousStatus = $order->order_status;
        $newStatus = $request->input('order_status');

        $request->validate([
            'order_status' => 'required|in:order_placed,dispatched,out_for_delivery,delivered,canceled',
            'notes' => 'nullable|string',
        ]);

        $allowedTransitions = [
            'order_placed' => ['dispatched', 'canceled'],
            'dispatched' => ['out_for_delivery', 'canceled'],
            'out_for_delivery' => ['delivered', 'canceled'],
            'delivered' => [],
            'canceled' => [],
        ];

        if ($previousStatus !== $newStatus && !in_array($newStatus, $allowedTransitions[$previousStatus] ?? [], true)) {
            return back()->with('error', "Invalid status transition: {$previousStatus} -> {$newStatus}");
        }

        DB::transaction(function () use ($order, $newStatus, $previousStatus) {
            $order->order_status = $newStatus;
            $order->save();

            if ($previousStatus !== 'canceled' && $newStatus === 'canceled') {
                $grouped = [];

                foreach ($order->items as $item) {
                    $productId = (int) ($item->product_id ?? 0);
                    $size = trim((string) ($item->size ?? ''));
                    $qty = (int) ($item->quantity ?? 0);

                    if (!$productId || $size === '' || $qty < 1) {
                        continue;
                    }

                    $key = $productId . '|' . $size;
                    if (!isset($grouped[$key])) {
                        $grouped[$key] = ['product_id' => $productId, 'size' => $size, 'qty' => 0];
                    }
                    $grouped[$key]['qty'] += $qty;
                }

                foreach ($grouped as $g) {
                    ProductVariant::where('product_id', $g['product_id'])
                        ->where('size', $g['size'])
                        ->increment('stock_quantity', $g['qty']);
                }
            }


            // Keep COD payment pending by default; admin updates to paid manually from payment-status page.
            if (strtolower((string)$order->payment_method) === 'cod') {
                Payment::firstOrCreate(
                    ['order_id' => $order->id],
                    [
                        'payment_method' => 'COD',
                        'amount' => $order->amount,
                        'payment_status' => 'pending',
                        'transaction_id' => null,
                    ]
                );
            }
        });

        if ($previousStatus !== $order->order_status && $order->order_status === 'delivered') {
            if ($order->user) {
                $order->user->notify(new OrderStatusNotification($order));
            }

            if (strtolower((string) $order->payment_method) === 'cod') {
                $order->loadMissing('user');
                AdminUser::query()->each(function (AdminUser $admin) use ($order) {
                    $hasOpenNotification = $admin->unreadNotifications
                        ->contains(function (DatabaseNotification $notification) use ($order) {
                            $data = (array) $notification->data;
                            return ($data['type'] ?? null) === 'cod_delivered_pending_payment'
                                && (int) ($data['order_id'] ?? 0) === (int) $order->id;
                        });

                    if (!$hasOpenNotification) {
                        $admin->notify(new AdminCodDeliveredNotification($order));
                    }
                });
            }
        }

        return back()->with('success', 'Order status updated successfully.');
    }
}
