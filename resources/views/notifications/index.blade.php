@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <h3 class="mb-4">My Notifications</h3>

    @forelse($notifications as $notification)
        @php
            $isUnread = is_null($notification->read_at);
            $data = (array) $notification->data;
            $type = $data['type'] ?? 'order_update';
            $status = $data['status'] ?? null;
            $title = $data['title'] ?? (($data['order_id'] ?? null) ? 'Order #'.$data['order_id'] : 'Notification');
            $message = str_replace('Reason:', "\nReason:", (string) ($data['message'] ?? ''));
            $url = $data['url'] ?? null;
        @endphp

        @php
            if ($type === 'chat_reply') {
                $redirectUrl = route('chat.index');
            } elseif (!empty($data['order_id'])) {
                $redirectUrl = route('orders.show', $data['order_id']);
            } else {
                $redirectUrl = '#';
            }
        @endphp

        <a href="{{ $redirectUrl }}"
            class="notification-card {{ $isUnread ? 'unread' : '' }}"
            style="text-decoration:none; color:inherit;">
            <div class="icon">
                @if($type === 'chat_reply')
                    &#128172;
                @elseif($status === 'approved')
                    &#10004;
                @elseif($status === 'canceled')
                    &#10006;
                @else
                    &#128276;
                @endif
            </div>

            <div class="content">
                <div class="title">{{ $title }}</div>

                <div class="message">{!! nl2br(e($message)) !!}</div>

                <div class="time">{{ $notification->created_at->diffForHumans() }}</div>
            </div>
        </a>
    @empty
        <div class="text-center text-muted">No notifications yet</div>
    @endforelse
</div>

<style>
.notification-card {
    display: flex;
    gap: 15px;
    padding: 18px;
    border-radius: 16px;
    background: #ffffff;
    margin-bottom: 15px;
    border: 1px solid #e5e7eb;
    box-shadow: 0 4px 12px rgba(0,0,0,0.05);
    transition: 0.3s ease;
}

.notification-card:hover {
    transform: translateY(-3px);
}

.notification-card.unread {
    border-left: 5px solid #0d6efd;
    background: #f8fbff;
}

.icon {
    font-size: 22px;
}

.title {
    font-weight: 600;
    font-size: 16px;
}

.message {
    font-size: 14px;
    color: #555;
}

.time {
    font-size: 12px;
    color: #999;
    margin-top: 5px;
}

.notification-card {
    cursor: pointer;
}
</style>

@endsection

