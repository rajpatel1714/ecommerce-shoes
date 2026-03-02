@extends('layouts.app')

@push('styles')
<style>
    .track-shell {
        background: radial-gradient(circle at 20% 0, #eff6ff 0, #f8fafc 40%, #f8fafc 100%);
        border: 1px solid #dbe4ef;
        border-radius: 24px;
        padding: 20px;
        box-shadow: 0 18px 40px rgba(15, 23, 42, 0.08);
    }
    .track-title {
        font-family: 'Rokkitt', serif;
        font-size: 36px;
        line-height: 1;
        margin: 0;
        color: #0f172a;
    }
    .track-sub {
        margin-top: 8px;
        color: #64748b;
        font-size: 14px;
    }
    .track-card {
        margin-top: 14px;
        border: 1px solid #dbe4ef;
        border-radius: 18px;
        background: #fff;
        padding: 16px;
    }

    .track-line {
        position: relative;
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 10px;
        margin: 10px 0 16px;
    }

    /* base light line */
    .track-line::before {
        content: '';
        position: absolute;
        top: 14px;
        left: 22px;
        right: 22px;
        height: 2px;
        background: #dbe4ef;
        z-index: 0;
    }

    /* completed dark/green line */
    .track-line::after {
        content: '';
        position: absolute;
        top: 14px;
        left: 22px;
        right: 22px;
        height: 2px;
        background: linear-gradient(90deg, #000000, #16a34a);
        z-index: 0;
        transform-origin: left center;
        transform: scaleX(var(--progress-scale, 0));
        transition: transform 0.4s ease;
    }

    .track-point {
        position: relative;
        z-index: 2;
        display: flex;
        flex-direction: column;
        align-items: center;
    }

    .track-icon {
        width: 14px;
        height: 14px;
        stroke: currentColor;
        stroke-width: 2.3;
        fill: none;
    }
    .track-point.done .track-dot {
        background: #ffffff;
        border: 2px solid #16a34a;
        animation: none;
    }

    .track-text {
        margin-top: 8px;
        text-align: center;
        color: #94a3b8;
        font-size: 12px;
        font-weight: 700;
        line-height: 1.2;
    }

    .track-dot {
        width: 28px;
        height: 28px;
        border-radius: 50%;
        border: 2px solid #cbd5e1;
        background: #fff;
        color: #94a3b8;
        font-weight: 800;
        font-size: 12px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        z-index: 3;
    }
    .track-point.done .track-dot {
        background: #ffffff;
        border: 2px solid #000000;
        color: #16a34a;
        animation: none;
    }
    .track-point.current .track-dot {
        border-color: #1d4ed8;
        background: linear-gradient(135deg, #2563eb, #1e40af);
        color: #fff;
        animation: trackPulse 2s ease-in-out infinite;
    }
    .track-point.current.delivered .track-dot {
        animation: none;
        background: #ffffff;
        border-color: #16a34a;
        color: #16a34a;
    }
    .track-point.delivered .track-dot {
        animation: none !important;
        background: linear-gradient(135deg, #22c55e, #15803d);
        border-color: #15803d;
        color: #ffffff;
        box-shadow: 0 0 0 4px #dcfce7;
        transform: none !important;
    }
    .track-point.delivered .track-text {
        color: #0f172a;
    }
    .track-point.canceled .track-text {
        color: #dc2626;
    }

    .track-point.canceled .track-tick-symbol {
        color: #dc2626;
    }
    .track-tick-symbol {
        font-size: 20px;
        font-weight: 900;
        color: #000000;
        line-height: 1;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .track-delivered-symbol {
        font-size: 18px;
        font-weight: 900;
        line-height: 1;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .track-point.current .track-text {
        color: #0f172a;
    }
    .track-point.done .track-text {
        color: #0f172a;
    }
    .track-canceled {
        margin: 10px 0 2px;
        color: #b91c1c;
        font-weight: 700;
        font-size: 13px;
        display: inline-flex;
        align-items: center;
        gap: 7px;
    }
    .track-canceled .dot {
        width: 9px;
        height: 9px;
        border-radius: 50%;
        background: #ef4444;
    }
    .ordered-item {
        border: 1px solid #dbe4ef;
        border-radius: 14px;
        background: #fbfdff;
        padding: 10px;
        height: 100%;
    }
    .ordered-link {
        display: flex;
        gap: 10px;
        text-decoration: none;
    }
    .ordered-thumb {
        width: 60px;
        height: 60px;
        border-radius: 12px;
        overflow: hidden;
        border: 1px solid #e2e8f0;
        flex-shrink: 0;
        background: #f1f5f9;
    }
    .ordered-thumb img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    .ordered-name {
        color: #0f172a;
        font-size: 18px;
        font-weight: 800;
        line-height: 1.2;
        margin-bottom: 4px;
    }
    .ordered-meta {
        color: #64748b;
        font-size: 13px;
        font-weight: 600;
    }
    .track-cancel-btn {
        border-radius: 999px;
        font-size: 12px;
        font-weight: 700;
        padding: 6px 12px;
    }
    .track-point.canceled .track-dot,
    .track-point.delivered .track-dot {
        animation: none !important;
    }
    .track-point.current.canceled .track-dot,
    .track-point.current.delivered .track-dot {
        animation: none !important;
        transform: none !important;
        box-shadow: none !important;
    }
    .track-point.canceled svg {
        display: none !important;
    }
</style>
@endpush

@section('content')
@php
    $statusRaw = strtolower(str_replace(' ', '_', (string) ($order->order_status ?? 'order_placed')));
    $isCanceled = in_array($statusRaw, ['canceled', 'cancelled'], true);
    $status = $isCanceled ? 'canceled' : $statusRaw;
    $steps = ['order_placed', 'dispatched', 'out_for_delivery', 'delivered'];
    $labels = [
        'order_placed' => 'Order Placed',
        'dispatched' => 'Dispatched',
        'out_for_delivery' => 'Out for Delivery',
        'delivered' => 'Delivered',
    ];
    $currentIndex = array_search($status, $steps, true);
    $isCancelable = in_array($status, ['order_placed', 'dispatched'], true);
    $items = is_array($order->cart_items) ? $order->cart_items : [];
    if (count($items) === 0 && $order->items->count()) {
        $items = $order->items->map(function ($item) {
            $image = $item->product?->image;
            if (!$image && $item->product && $item->product->images->count() > 0) {
                $image = $item->product->images->first()->image_path;
            }
            return [
                'name' => $item->product_name,
                'quantity' => $item->quantity,
                'price' => $item->price,
                'image' => $image ?: 'images/placeholder.png',
                'size' => $item->size,
                'product_slug' => $item->product?->slug,
            ];
        })->toArray();
    }
@endphp

<div class="breadcrumbs">
    <div class="container">
        <div class="row">
            <div class="col">
                <p class="bread">
                    <span><a href="{{ route('home') }}">Home</a></span> /
                    <span><a href="{{ route('orders.index') }}">My Orders</a></span> /
                    <span>{{ $order->order_no ?? ('#' . $order->id) }}</span>
                </p>
            </div>
        </div>
    </div>
</div>

<div class="colorlib-product pt-0">
    <div class="container">
        <div class="track-shell">
            <h2 class="track-title">Track {{ $order->order_no ?? ('#' . $order->id) }}</h2>
            <p class="track-sub">Live progress and ordered product details.</p>

            <div class="track-card">
                <div class="row">
                    <div class="col-md-8">
                        <div class="text-dark font-weight-bold">Placed: {{ $order->created_at->format('Y-m-d H:i') }}</div>
                    </div>
                    <div class="col-md-4 text-md-right mt-2 mt-md-0">
                        <div class="h4 mb-0 font-weight-bold text-dark">{{ strtoupper($order->currency) }} {{ number_format($order->amount, 2) }}</div>
                        @if($isCancelable)
                            <form action="{{ route('orders.cancel', $order) }}" method="POST" class="mt-2">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="btn btn-danger track-cancel-btn" onclick="return confirm('Are you sure you want to cancel this order?');">
                                    Cancel Order
                                </button>
                            </form>
                        @endif
                    </div>
                </div>

                @php
                    $progressScale = 0;

                    if ($currentIndex !== false && $currentIndex > 0) {
                        $progressScale = $currentIndex / (count($steps) - 1);
                    }
                @endphp

                <div class="track-line" style="--progress-scale: {{ $progressScale }};">
                    @foreach($steps as $i => $step)
                    @php
                        $classes = 'track-point';

                        if ($currentIndex !== false) {

                            if ($i < $currentIndex) {
                                $classes .= ' done';
                            }

                            if ($i === $currentIndex && !in_array($status, ['canceled', 'delivered'], true)) {
                                $classes .= ' current';
                            }

                            if ($status === 'canceled' && $i === $currentIndex) {
                                $classes .= ' canceled';
                            }

                            if ($status === 'delivered' && $i === $currentIndex) {
                                $classes .= ' delivered';
                            }
                        }
                    @endphp
                        <div class="{{ $classes }}">
                            <span class="track-dot">
                                @if($status === 'canceled' && $i === $currentIndex)
                                    &times;
                                @elseif($status === 'delivered' && $i === $currentIndex)
                                    <span class="track-delivered-symbol">&#10003;</span>
                                @elseif($status !== 'canceled' && $i < $currentIndex)
                                    <span class="track-tick-symbol">&#10003;</span>
                                @elseif($status !== 'canceled' && $i === $currentIndex)
                                    <svg class="track-icon" viewBox="0 0 24 24">
                                        <circle cx="12" cy="12" r="9"></circle>
                                        <path d="M12 7v5l3 2"></path>
                                    </svg>
                                @else
                                    {{ $i + 1 }}
                                @endif
                            </span>
                            <span class="track-text">{{ $labels[$step] }}</span>
                        </div>
                    @endforeach
                </div>

                @if($status === 'canceled')
                    <div class="track-canceled"><span class="dot"></span> Order Canceled</div>
                @endif

                <div class="row mt-2">
                    @forelse($items as $item)
                        @php
                            $productUrl = !empty($item['product_slug']) ? route('products.show', $item['product_slug']) : null;
                        @endphp
                        <div class="col-md-6 mb-3">
                            <div class="ordered-item">
                                @if($productUrl)
                                    <a href="{{ $productUrl }}" class="ordered-link">
                                        <div class="ordered-thumb">
                                            <img src="{{ asset($item['image'] ?? 'images/placeholder.png') }}" alt="{{ $item['name'] ?? 'Product' }}">
                                        </div>
                                        <div>
                                            <div class="ordered-name">{{ $item['name'] ?? 'Product' }}</div>
                                            <div class="ordered-meta">Qty: {{ $item['quantity'] ?? 1 }}</div>
                                            @if(!empty($item['size']))
                                                <div class="ordered-meta">Size: {{ $item['size'] }}</div>
                                            @endif
                                            <div class="ordered-meta">Price: ₹{{ number_format($item['price'] ?? 0, 2) }}</div>
                                        </div>
                                    </a>
                                @else
                                    <div class="ordered-link">
                                        <div class="ordered-thumb">
                                            <img src="{{ asset($item['image'] ?? 'images/placeholder.png') }}" alt="{{ $item['name'] ?? 'Product' }}">
                                        </div>
                                        <div>
                                            <div class="ordered-name">{{ $item['name'] ?? 'Product' }}</div>
                                            <div class="ordered-meta">Qty: {{ $item['quantity'] ?? 1 }}</div>
                                            @if(!empty($item['size']))
                                                <div class="ordered-meta">Size: {{ $item['size'] }}</div>
                                            @endif
                                            <div class="ordered-meta">Price: ₹{{ number_format($item['price'] ?? 0, 2) }}</div>
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>
                    @empty
                        <div class="col-12 text-muted">No ordered products found.</div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@endsection


