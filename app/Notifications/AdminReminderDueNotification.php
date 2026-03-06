<?php

namespace App\Notifications;

use App\Models\AdminCalendarNote;
use Illuminate\Notifications\Notification;

class AdminReminderDueNotification extends Notification
{
    public function __construct(private readonly AdminCalendarNote $note)
    {
    }

    public function via($notifiable): array
    {
        return ['database'];
    }

    public function toDatabase($notifiable): array
    {
        $date = $this->note->reminder_at?->format('Y-m-d');

        return [
            'type' => 'admin_reminder_due',
            'title' => "Reminder due: {$this->note->title}",
            'message' => $this->note->notes ?: 'Your scheduled reminder is due now.',
            'priority' => $this->note->priority,
            'reminder_id' => $this->note->id,
            'reminder_at' => optional($this->note->reminder_at)->toDateTimeString(),
            'url' => $date ? route('admin.calendar.day-events', ['date' => $date]) : route('admin.calendar.index'),
        ];
    }
}

