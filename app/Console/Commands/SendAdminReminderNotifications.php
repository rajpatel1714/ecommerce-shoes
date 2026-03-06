<?php

namespace App\Console\Commands;

use App\Models\AdminCalendarNote;
use App\Notifications\AdminReminderDueNotification;
use Illuminate\Console\Command;

class SendAdminReminderNotifications extends Command
{
    protected $signature = 'calendar:notify-reminders';
    protected $description = 'Send due reminder notifications to admins';

    public function handle(): int
    {
        $now = now();

        $notes = AdminCalendarNote::with('admin')
            ->where('is_done', false)
            ->whereNull('notified_at')
            ->where('reminder_at', '<=', $now)
            ->get();

        $sent = 0;

        foreach ($notes as $note) {
            if (!$note->admin) {
                continue;
            }

            $note->admin->notify(new AdminReminderDueNotification($note));
            $note->forceFill(['notified_at' => $now])->save();
            $sent++;
        }

        $this->info("Reminder notifications sent: {$sent}");

        return self::SUCCESS;
    }
}
