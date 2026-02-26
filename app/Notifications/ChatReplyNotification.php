<?php

namespace App\Notifications;

use App\Models\Conversation;
use Illuminate\Notifications\Notification;

class ChatReplyNotification extends Notification
{
    public function __construct(
        private readonly Conversation $conversation,
        private readonly string $replyMessage
    ) {
    }

    public function via($notifiable): array
    {
        return ['database'];
    }

    public function toDatabase($notifiable): array
    {
        $preview = mb_strlen($this->replyMessage) > 120
            ? mb_substr($this->replyMessage, 0, 120) . '...'
            : $this->replyMessage;

        return [
            'type' => 'chat_reply',
            'title' => 'Support team replied in chat',
            'message' => $preview,
            'conversation_id' => $this->conversation->id,
            'url' => route('chat.index'),
        ];
    }
}

