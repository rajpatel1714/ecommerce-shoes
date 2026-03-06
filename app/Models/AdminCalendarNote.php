<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AdminCalendarNote extends Model
{
    protected $fillable = [
        'admin_user_id',
        'title',
        'notes',
        'reminder_at',
        'priority',
        'is_done',
        'notified_at',
    ];

    protected $casts = [
        'reminder_at' => 'datetime',
        'is_done' => 'boolean',
        'notified_at' => 'datetime',
    ];

    public function admin()
    {
        return $this->belongsTo(AdminUser::class, 'admin_user_id');
    }
}
