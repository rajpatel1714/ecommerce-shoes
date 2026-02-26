@extends('layouts.app')

@push('styles')
<style>
    .chat-page-shell {
        margin: 24px 0 36px;
        border: 1px solid #dbe4ef;
        border-radius: 22px;
        background:
            radial-gradient(circle at 8% 4%, rgba(56, 189, 248, 0.16), transparent 34%),
            radial-gradient(circle at 92% 0%, rgba(14, 165, 233, 0.12), transparent 30%),
            linear-gradient(180deg, #f8fbff 0%, #f7fafc 100%);
        box-shadow: 0 20px 45px rgba(15, 23, 42, 0.1);
        overflow: hidden;
    }
    .chat-head {
        padding: 16px 20px;
        border-bottom: 1px solid #e2e8f0;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }
    .chat-head-title {
        margin: 0;
        font-family: 'Rokkitt', serif;
        font-size: 36px;
        line-height: 1;
        color: #0f172a;
    }
    .chat-head-state {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        color: #0f172a;
        font-size: 12px;
        font-weight: 700;
        letter-spacing: .04em;
        text-transform: uppercase;
    }
    .chat-head-state .dot {
        width: 9px;
        height: 9px;
        border-radius: 50%;
        background: #22c55e;
        box-shadow: 0 0 0 0 rgba(34, 197, 94, 0.45);
        animation: chatLivePulse 2s infinite;
    }
    .chat-scroll {
        height: 420px;
        overflow: auto;
        padding: 18px 20px 14px;
    }
    .chat-empty {
        height: 100%;
        display: grid;
        place-items: center;
        color: #64748b;
        font-weight: 600;
        border: 1px dashed #cbd5e1;
        border-radius: 16px;
        background: #ffffffb5;
    }
    .chat-row {
        display: flex;
        margin-bottom: 11px;
    }
    .chat-row.user {
        justify-content: flex-end;
    }
    .chat-row.admin {
        justify-content: flex-start;
    }
    .chat-bubble {
        max-width: min(72%, 680px);
        padding: 10px 13px;
        border-radius: 14px;
        font-size: 14px;
        font-weight: 600;
        line-height: 1.45;
        box-shadow: 0 8px 18px rgba(15, 23, 42, 0.08);
        word-break: break-word;
        animation: bubbleIn .2s ease-out;
    }
    .chat-row.user .chat-bubble {
        border-bottom-right-radius: 6px;
        background: linear-gradient(135deg, #00beee, #1e3a8a);
        color: #fff;
    }
    .chat-row.admin .chat-bubble {
        border-bottom-left-radius: 6px;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        color: #0f172a;
    }
    .chat-compose {
        padding: 14px 20px 18px;
        border-top: 1px solid #e2e8f0;
        background: #f8fbff;
    }
    .chat-compose-form {
        display: grid;
        grid-template-columns: 1fr auto;
        gap: 10px;
    }
    .chat-input {
        border: 1px solid #cbd5e1;
        border-radius: 12px;
        height: 46px;
        padding: 0 14px;
        color: #0f172a;
        font-weight: 600;
        background: #fff;
    }
    .chat-input:focus {
        border-color: #60a5fa;
        outline: none;
        box-shadow: 0 0 0 3px rgba(96, 165, 250, .2);
    }
    .chat-send-btn {
        border: 0;
        border-radius: 12px;
        min-width: 104px;
        height: 46px;
        color: #fff;
        font-weight: 800;
        letter-spacing: .02em;
        background: linear-gradient(135deg, #00beee, #0f172a);
        box-shadow: 0 10px 22px rgba(30, 64, 175, .28);
    }
    .chat-send-btn:hover {
        filter: brightness(1.50);
    }

    .chat-scroll {
        scroll-behavior: smooth;
    }
    @keyframes chatLivePulse {
        0% { box-shadow: 0 0 0 0 rgba(34, 197, 94, 0.45); }
        70% { box-shadow: 0 0 0 8px rgba(34, 197, 94, 0); }
        100% { box-shadow: 0 0 0 0 rgba(34, 197, 94, 0); }
    }
    @keyframes bubbleIn {
        from { opacity: 0; transform: translateY(3px); }
        to { opacity: 1; transform: translateY(0); }
    }
    @media (max-width: 768px) {
        .chat-head-title {
            font-size: 30px;
        }
        .chat-scroll {
            height: 360px;
            padding: 14px 12px 10px;
        }
        .chat-compose {
            padding: 12px;
        }
        .chat-bubble {
            max-width: 84%;
        }
        .chat-send-btn {
            min-width: 84px;
        }
    }
</style>
@endpush

@section('content')
<div class="container">
    <div class="chat-page-shell">
        <div class="chat-head">
            <h3 class="chat-head-title">Chat with Admin</h3>
            <div class="chat-head-state"><span class="dot"></span> Support Online</div>
        </div>

        <div class="chat-scroll" id="chatScrollArea">
            @forelse($messages as $msg)
                <div class="chat-row {{ $msg->sender_type === 'user' ? 'user' : 'admin' }}">
                    <div class="chat-bubble">{{ $msg->message }}</div>
                </div>
            @empty
                <div class="chat-empty">No messages yet. Start conversation with support.</div>
            @endforelse

            <div id="chatBottom"></div>
        </div>

        <div class="chat-compose">
            <form method="POST" action="{{ route('chat.send', $conversation) }}"
            class="chat-compose-form" onsubmit="setTimeout(scrollChatToBottom, 300)">
                @csrf
                <input type="text" name="message" class="chat-input" placeholder="Type your message..." required>
                <button class="chat-send-btn" type="submit">Send</button>
            </form>
        </div>
    </div>
</div>
@endsection



@push('scripts')
<script>
    function scrollChatToBottom() {
        const bottom = document.getElementById('chatBottom');
        if (bottom) {
            bottom.scrollIntoView({ behavior: 'smooth' });
        }
    }

    window.addEventListener('load', function () {
        setTimeout(scrollChatToBottom, 100);
    });
</script>
@endpush
