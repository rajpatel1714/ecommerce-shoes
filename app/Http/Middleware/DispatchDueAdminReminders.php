<?php

namespace App\Http\Middleware;

use App\Models\AdminCalendarNote;
use App\Notifications\AdminReminderDueNotification;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class DispatchDueAdminReminders
{
    public function handle(Request $request, Closure $next): Response
    {
        $admin = auth('admin')->user();

        if ($admin) {
            $now = now();

            $notes = AdminCalendarNote::query()
                ->where('admin_user_id', $admin->id)
                ->where('is_done', false)
                ->whereNull('notified_at')
                ->where('reminder_at', '<=', $now)
                ->get();

            foreach ($notes as $note) {
                $admin->notify(new AdminReminderDueNotification($note));
                $note->forceFill(['notified_at' => $now])->save();
            }
        }

        return $next($request);
    }
}

