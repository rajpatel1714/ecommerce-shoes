<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Conversation;
use App\Notifications\ChatReplyNotification;
use Illuminate\Http\Request;

class ChatController extends Controller
{
    public function index(Request $request)
    {
        $conversations = Conversation::with('user')
            ->withCount([
                'messages as unread_count' => function ($q) {
                    $q->where('sender_type', 'user')
                    ->where('is_read', false);
                }
            ])
            ->orderByDesc('last_message_at')
            ->paginate(20);

        $active = null;
        $messages = collect();

        if ($request->filled('conversation')) {
            $active = Conversation::with('user')->find($request->conversation);
            if (!$active) {
                return redirect()->route('admin.chats.index')
                    ->with('error', 'Conversation not found.');
            }

            $messages = $active->messages()->orderBy('id')->get();

            $active->messages()
                ->where('sender_type', 'user')
                ->where('is_read', false)
                ->update(['is_read' => true]);
        }

        return view('admin.chat.chat', compact('conversations', 'active', 'messages'));
    }

    public function send(Request $request, Conversation $conversation)
    {
        $data = $request->validate([
            'message' => ['required', 'string', 'max:2000'],
        ]);

        if (!$conversation->admin_user_id) {
            $conversation->admin_user_id = auth('admin')->id();
        }

        $conversation->messages()->create([
            'sender_type' => 'admin',
            'sender_id' => auth('admin')->id(),
            'message' => $data['message'],
            'is_read' => false,
        ]);

        $conversation->last_message_at = now();
        $conversation->save();

        $conversation->loadMissing('user');
        if ($conversation->user) {
            $conversation->user->notify(new ChatReplyNotification($conversation, $data['message']));
        }

        return redirect()->route('admin.chats.index', ['conversation' => $conversation->id])
            ->with('success', 'Reply sent.');
    }
}
