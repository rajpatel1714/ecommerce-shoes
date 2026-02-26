<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Conversation;
use Illuminate\Http\Request;

class ChatController extends Controller
{
    public function index()
    {
        $conversation = Conversation::firstOrCreate(
            ['user_id' => auth()->id()],
            ['last_message_at' => now()]
        );

        $messages = $conversation->messages()->orderBy('id')->get();

        $conversation->messages()
            ->where('sender_type', 'admin')
            ->where('is_read', false)
            ->update(['is_read' => true]);

        return view('chat.userchat', compact('conversation', 'messages'));
    }

    public function send(Request $request, Conversation $conversation)
    {
        abort_unless($conversation->user_id === auth()->id(), 403);

        $data = $request->validate([
            'message' => ['required', 'string', 'max:2000'],
        ]);

        $conversation->messages()->create([
            'sender_type' => 'user',
            'sender_id' => auth()->id(),
            'message' => $data['message'],
            'is_read' => false,
        ]);

        $conversation->last_message_at = now();
        $conversation->save();

        return back()->with('success', 'Message sent.');
    }
}
