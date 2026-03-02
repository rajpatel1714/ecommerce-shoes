<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected static function booted()
    {
        static::creating(function ($order) {
            if (empty($order->order_status)) {
                $order->order_status = 'order_placed';
            }
        });
    }

    protected $fillable = [
        'order_no',
        'user_id',
        'payment_method',
        'stripe_session_id',
        'stripe_payment_intent_id',
        'order_status',
        'amount',
        'currency',
        'full_name',
        'phone',
        'address',
        'state',
        'city',
        'zip',
        'notes',
        'cart_items',
        'stripe_response',
    ];

    protected $casts = [
        'cart_items' => 'array',
        'stripe_response' => 'array',
    ];

    public function items()
    {
        return $this->hasMany(\App\Models\OrderItem::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function payment()
    {
        return $this->hasOne(\App\Models\Payment::class);
    }

    public function assignOrderNoIfMissing(): void
    {
        if (!empty($this->order_no)) {
            return;
        }

        $this->order_no = sprintf('FW-%s-%06d', now()->format('Ymd'), $this->id);
        $this->save();
    }
}
