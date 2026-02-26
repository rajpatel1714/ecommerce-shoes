@extends('admin.layouts.admin')

@section('content')
<style>
    .admin-chat-shell {
        border: 1px solid rgba(255, 255, 255, 0.08);
        border-radius: 14px;
        background: linear-gradient(180deg, rgba(45, 52, 63, 0.9) 0%, rgba(35, 41, 50, 0.9) 100%);
        box-shadow: 0 16px 34px rgba(0, 0, 0, 0.22);
    }
    .admin-chat-head {
        padding: 14px 16px;
        border-bottom: 1px solid rgba(255, 255, 255, 0.08);
        color: #f8fafc;
        font-size: 22px;
        font-weight: 700;
    }
    .admin-chat-list {
        max-height: 560px;
        overflow: auto;
        padding: 8px;
    }
    .chat-user-item {
        display: block;
        padding: 12px 10px;
        margin-bottom: 8px;
        border-radius: 10px;
        text-decoration: none;
        color: #e2e8f0;
        background: rgba(15, 23, 42, 0.22);
        border: 1px solid rgba(148, 163, 184, 0.16);
        transition: all .2s ease;
    }
    .chat-user-item:hover {
        text-decoration: none;
        color: #fff;
        background: rgba(30, 41, 59, 0.55);
    }
    .chat-user-item.active {
        background: rgba(14, 165, 233, 0.16);
        border-color: rgba(56, 189, 248, 0.5);
        box-shadow: 0 0 0 2px rgba(14, 165, 233, 0.1) inset;
    }
    .chat-user-name {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        font-weight: 700;
    }
    .chat-user-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
    }
    .chat-user-meta {
        margin-top: 7px;
        font-size: 13px;
        color: #94a3b8;
        white-space: nowrap;
    }
    .chat-avatar {
        width: 28px;
        height: 28px;
        border-radius: 50%;
        display: inline-grid;
        place-items: center;
        font-size: 11px;
        font-weight: 800;
        color: #0f172a;
        background: linear-gradient(135deg, #67e8f9, #38bdf8);
    }
    .admin-chat-thread {
        height: 480px;
        overflow: auto;
        padding: 14px;
        background: rgba(2, 6, 23, 0.18);
    }
    .chat-row {
        display: flex;
        margin-bottom: 10px;
    }
    .chat-row.admin {
        justify-content: flex-end;
    }
    .chat-row.user {
        justify-content: flex-start;
    }
    .chat-bubble {
        max-width: min(72%, 620px);
        padding: 10px 12px;
        border-radius: 12px;
        font-size: 13px;
        font-weight: 600;
        line-height: 1.4;
        word-break: break-word;
        box-shadow: 0 8px 18px rgba(0, 0, 0, 0.18);
    }
    .chat-row.admin .chat-bubble {
        color: #fff;
        border-bottom-right-radius: 4px;
        background: linear-gradient(135deg, #0284c7, #2563eb);
    }
    .chat-row.user .chat-bubble {
        color: #f8fafc;
        border-bottom-left-radius: 4px;
        border: 1px solid rgba(148, 163, 184, 0.25);
        background: rgba(30, 41, 59, 0.82);
    }
    .admin-chat-compose {
        border-top: 1px solid rgba(255, 255, 255, 0.08);
        padding: 12px;
        background: rgba(15, 23, 42, 0.25);
    }
    .admin-chat-form {
        display: grid;
        grid-template-columns: 1fr auto;
        gap: 8px;
    }
    .admin-chat-form input {
        height: 42px;
        border-radius: 10px;
        border: 1px solid rgba(148, 163, 184, 0.3);
        background: rgba(15, 23, 42, 0.56);
        color: #e2e8f0;
        padding: 0 12px;
    }
    .admin-chat-form input:focus {
        outline: none;
        border-color: rgba(56, 189, 248, 0.65);
        box-shadow: 0 0 0 3px rgba(14, 165, 233, 0.12);
    }
    .admin-chat-form button {
        border: 0;
        border-radius: 10px;
        min-width: 88px;
        color: #fff;
        font-weight: 700;
        background: linear-gradient(135deg, #0284c7, #2563eb);
        box-shadow: 0 10px 18px rgba(37, 99, 235, 0.25);
    }
</style>

<div class="row">
    <div class="col-md-4 mb-3">
        <div class="admin-chat-shell">
            <div class="admin-chat-head">User Chats</div>
            <div class="admin-chat-list">
                @forelse($conversations as $c)
                    @php
                        $isActive = (int) request('conversation') === (int) $c->id;
                        $name = $c->user->name ?? 'User';
                        $initials = strtoupper(substr($name, 0, 1));
                    @endphp
                    <a href="{{ route('admin.chats.index', ['conversation' => $c->id]) }}"
                       class="chat-user-item {{ $isActive ? 'active' : '' }}">
                        <div class="chat-user-top">
                            <span class="chat-user-name">
                                <span class="chat-avatar">{{ $initials }}</span>
                                <span>{{ $name }}</span>
                            </span>
                            @if($c->unread_count > 0)
                                <span class="badge badge-danger">{{ $c->unread_count }}</span>
                            @endif
                        </div>
                        <div class="chat-user-meta">Conv: {{ $c->id }} | User_id: #{{ $c->user_id }}</div>
                    </a>
                @empty
                    <div class="text-muted p-2">No chats yet.</div>
                @endforelse
            </div>
        </div>
        <div class="mt-2">{{ $conversations->links() }}</div>
    </div>

    <div class="col-md-8 mb-3">
        <div class="admin-chat-shell">
            <div class="admin-chat-head">
                @if($active && $active->user)
                    Conversation with
                    {{ $active->user->name }}
                    <span style="font-size:13px;color:#94a3b8;">
                        ({{ $active->user->email }})
                    </span>
                @else
                    Conversation
                @endif
            </div>
            
            <div class="admin-chat-thread" id="adminChatThread">
                @if($active)
                    @foreach($messages as $msg)
                        <div class="chat-row {{ $msg->sender_type === 'admin' ? 'admin' : 'user' }}">
                            <div class="chat-bubble">{{ $msg->message }}</div>
                        </div>
                    @endforeach
                @else
                    <p class="text-muted mb-0">Select a chat from left panel.</p>
                @endif
            </div>
            @if($active)
                <div class="admin-chat-compose">
                    <form method="POST" action="{{ route('admin.chats.send', $active) }}" class="admin-chat-form">
                        @csrf
                        <input type="text" name="message" placeholder="Type reply..." required>
                        <button type="submit">Reply</button>
                    </form>
                </div>
            @endif
        </div>
    </div>
</div>

<script>
    (function () {
        var thread = document.getElementById('adminChatThread');
        if (thread) {
            thread.scrollTop = thread.scrollHeight;
        }
    })();
</script>
@endsection
