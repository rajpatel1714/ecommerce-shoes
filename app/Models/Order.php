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
        'user_id',
        'payment_method',
        'stripe_session_id',
        'stripe_payment_intent_id',
        'status',
        'order_status',
        'amount',
        'currency',
        'payer_email',
        'payer_id',
        'full_name',
        'phone',
        'address',
        'state',
        'city',
        'zip',
        'notes',
        'cart_items',
        'stripe_response',
        'notes',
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
}
