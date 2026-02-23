<?php

namespace App\Notifications;

use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\DatabaseMessage;

class OrderStatusNotification extends Notification
{
    protected $order;

    public function __construct($order)
    {
        $this->order = $order;
    }

    public function via($notifiable)
    {
        return ['database'];
    }

    public function toDatabase($notifiable)
    {
        return [
            'order_id' => $this->order->id,
            'status' => $this->order->order_status,
            'notes' => $this->order->notes,
            'message' => $this->getMessage(),
        ];
    }

    private function getMessage()
    {
        if ($this->order->order_status == 'approved') {
            return "Your order #{$this->order->id} has been confirmed.";
        }

        if ($this->order->order_status == 'rejected') {
            $reason = $this->order->notes ?: 'No reason provided.';
            return "Your order #{$this->order->id} was rejected. Reason: {$reason}";
        }

        return "Your order status updated.";
    }
}
