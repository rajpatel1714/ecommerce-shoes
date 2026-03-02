<?php

namespace App\Notifications\Channels;

use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class TwilioSmsChannel
{
    public function send(object $notifiable, Notification $notification): void
    {
        if (!method_exists($notification, 'toTwilio')) {
            return;
        }

        $data = $notification->toTwilio($notifiable);
        $to = $this->normalizePhone($data['to'] ?? null);
        $body = $data['body'] ?? null;

        if (!$to || !$body) {
            return;
        }

        $sid = config('services.twilio.sid');
        $token = config('services.twilio.token');
        $from = $this->normalizePhone(config('services.twilio.from'));

        if (!$sid || !$token || !$from) {
            Log::warning('Twilio SMS skipped: missing config.');
            return;
        }

        if ($from === $to) {
            Log::warning('Twilio SMS skipped: "From" and "To" are identical.', [
                'to' => $to,
                'from' => $from,
            ]);
            return;
        }

        $response = Http::asForm()
            ->withBasicAuth($sid, $token)
            ->post("https://api.twilio.com/2010-04-01/Accounts/{$sid}/Messages.json", [
                'From' => $from,
                'To' => $to,
                'Body' => $body,
            ]);

        if (!$response->successful()) {
            Log::error('Twilio SMS failed.', [
                'status' => $response->status(),
                'body' => $response->body(),
            ]);
        }
    }

    private function normalizePhone(?string $phone): ?string
    {
        if (!$phone) return null;
        $phone = preg_replace('/\s+/', '', $phone);

        // if already + format
        if (preg_match('/^\+[1-9]\d{9,14}$/', $phone)) return $phone;

        // India fallback: 10-digit local -> +91
        if (preg_match('/^\d{10}$/', $phone)) return '+91' . $phone;

        return null;
    }
}
