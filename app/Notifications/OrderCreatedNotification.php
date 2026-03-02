<?php

namespace App\Notifications;

use App\Models\Order;
use App\Notifications\Channels\TwilioSmsChannel;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class OrderCreatedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public Order $order)
    {
        $this->order->loadMissing(['items.product.images']);
    }

    public function via(object $notifiable): array
    {
        $channels = ['database', 'mail'];

        if (!empty($this->order->phone)) {
            $channels[] = TwilioSmsChannel::class;
        }

        return $channels;
    }

    public function toMail(object $notifiable): MailMessage
    {
        $orderLabel = $this->order->order_no ?? ('#' . $this->order->id);

        return (new MailMessage)
            ->subject("Order {$orderLabel} Confirmed")
            ->markdown('emails.orders.created', [
                'user' => $notifiable,
                'order' => $this->order,
                'orderLabel' => $orderLabel,
                'items' => $this->mailItems(),
                'trackUrl' => route('orders.show', $this->order),
            ]);
    }

    public function toArray(object $notifiable): array
    {
        $orderLabel = $this->order->order_no ?? ('#' . $this->order->id);

        return [
            'type' => 'order_created',
            'order_id' => $this->order->id,
            'order_no' => $this->order->order_no,
            'message' => "Order {$orderLabel} confirmed.",
        ];
    }

    public function toTwilio(object $notifiable): array
    {
        $orderLabel = $this->order->order_no ?? ('#' . $this->order->id);

        return [
            'to' => $this->order->phone,
            'body' => "Footwear Studio: Order {$orderLabel} confirmed. Amount {$this->order->amount} {$this->order->currency}.\nThank you for showing interest.\nTeam Footwear Studio.",
        ];
    }

    private function mailItems(): array
    {
        return $this->order->items->map(function ($item) {
            $img = $item->product?->image
                ?? optional($item->product?->images->firstWhere('is_primary', true))->image_path
                ?? optional($item->product?->images->first())->image_path
                ?? 'images/placeholder.png';

            return [
                'name' => $item->product_name,
                'qty' => (int) $item->quantity,
                'price' => (float) $item->price,
                'total' => (float) $item->total,
                'size' => $item->size,
                'image' => asset(ltrim($img, '/')),
            ];
        })->toArray();
    }
}
