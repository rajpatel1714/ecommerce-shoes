<?php

namespace App\Notifications;

use Illuminate\Notifications\Notification;

class OrderStatusNotification extends Notification
{
    protected $order;

    public function __construct($order)
    {
        $this->order = $order;
    }

    public function via($notifiable): array
    {
        $channels = ['database'];

        if (strtolower((string) $this->order->order_status) === 'delivered') {
            $channels[] = 'mail';
            if (!empty($this->order->phone)) {
                $channels[] = \App\Notifications\Channels\TwilioSmsChannel::class;
            }
        }

        return $channels;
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
        $orderLabel = $this->order->order_no ?? ('#' . $this->order->id);

        if ($this->order->order_status == 'delivered') {
            return "Your order {$orderLabel} is successfully delivered at {$this->order->address}, {$this->order->city}.";
        }

        return "Your order {$orderLabel} status updated.";
    }

    public function toMail($notifiable): \Illuminate\Notifications\Messages\MailMessage
    {
        $orderLabel = $this->order->order_no ?? ('#' . $this->order->id);

        return (new \Illuminate\Notifications\Messages\MailMessage)
            ->subject("Order {$orderLabel} Delivered")
            ->markdown('emails.orders.delivered', [
                'user' => $notifiable,
                'order' => $this->order,
                'orderLabel' => $orderLabel,
                'trackUrl' => route('orders.show', $this->order),
            ]);
    }

    public function toTwilio($notifiable): array
    {
        $orderLabel = $this->order->order_no ?? ('#' . $this->order->id);

        return [
            'to' => $this->order->phone,
            'body' => "Your order {$orderLabel} is successfully delivered at {$this->order->address}, {$this->order->city}.\nThank you for showing interest.\nTeam Footwear Studio.",
        ];
    }
}

