<?php

namespace App\Notifications;

use App\Models\Order;
use Illuminate\Notifications\Notification;

class AdminCodDeliveredNotification extends Notification
{
    public function __construct(private readonly Order $order)
    {
    }

    public function via($notifiable): array
    {
        return ['database'];
    }

    public function toDatabase($notifiable): array
    {
        $customerName = $this->order->full_name ?: ($this->order->user?->name ?? 'N/A');
        $customerEmail = $this->order->payer_email ?: ($this->order->user?->email ?? 'N/A');
        $currency = strtoupper((string) $this->order->currency);
        $amount = number_format((float) $this->order->amount, 2);
        $phone = $this->order->phone ?: 'N/A';

        return [
            'type' => 'cod_delivered_pending_payment',
            'title' => "COD delivered: Order #{$this->order->id}",
            'message' => "Customer: {$customerName} | Email: {$customerEmail} | Phone: {$phone} | Amount: {$currency} {$amount}. Update payment Pending to Paid.",
            'order_id' => $this->order->id,
            'customer_name' => $customerName,
            'customer_email' => $customerEmail,
            'phone' => $phone,
            'amount' => $this->order->amount,
            'currency' => $currency,
            'url' => route('admin.payment-status.index'),
        ];
    }
}
