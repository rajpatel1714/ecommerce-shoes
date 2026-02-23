@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <h3 class="mb-4">My Notifications</h3>

    @forelse($notifications as $notification)
        @php
            $isUnread = is_null($notification->read_at);
            $data = $notification->data;
        @endphp

        <div class="notification-card {{ $isUnread ? 'unread' : '' }}">
            
            <div class="icon">
                @if($data['status'] == 'approved')
                    ✔
                @elseif($data['status'] == 'rejected')
                    ✖
                @else
                    🔔
                @endif
            </div>

            <div class="content">
                <div class="title">
                    Order #{{ $data['order_id'] ?? 'N/A' }}
                </div>

                <div class="message">
                    @php
                        $message = str_replace('Reason:', "\nReason:", $data['message'] ?? '');
                    @endphp
                    {!! nl2br(e($message)) !!}
                </div>

                <div class="time">
                    {{ $notification->created_at->diffForHumans() }}
                </div>
            </div>
        </div>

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
</style>

@endsection
