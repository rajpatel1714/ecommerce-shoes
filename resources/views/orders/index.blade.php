@extends('layouts.app')

@push('styles')
<style>
    .orders-page {
        --orders-accent: #0f766e;
        --orders-accent-soft: #14b8a61a;
        --orders-surface: #ffffff;
        --orders-bg: linear-gradient(135deg, #f8fbff 0%, #f2f7f5 45%, #f9fafb 100%);
        --orders-text: #0f172a;
        --orders-muted: #64748b;
        --orders-border: #e2e8f0;
        background: var(--orders-bg);
        border-radius: 24px;
        padding: 10px 24px 28px;
        margin-top: 0;
        box-shadow: 0 20px 45px rgba(15, 23, 42, 0.07);
    }

    .orders-title {
        font-family: 'Rokkitt', serif;
        font-size: 34px;
        line-height: 1;
        letter-spacing: 0.4px;
        color: var(--orders-text);
        margin: 0;
    }

    .orders-subtitle {
        color: var(--orders-muted);
        font-size: 14px;
        margin-top: 8px;
        margin-bottom: 0;
    }

    .orders-list {
        margin-top: 28px;
    }

    .order-card {
        background: var(--orders-surface);
        border: 1px solid var(--orders-border);
        border-radius: 18px;
        padding: 12px 14px;
        margin-bottom: 12px;
        transition: transform 0.22s ease, box-shadow 0.22s ease, border-color 0.22s ease;
        box-shadow: 0 8px 22px rgba(15, 23, 42, 0.04);
    }

    .order-card:hover {
        transform: translateY(-2px);
        border-color: #cbd5e1;
        box-shadow: 0 14px 28px rgba(15, 23, 42, 0.09);
    }

    .order-meta {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 4px 10px;
        border-radius: 999px;
        font-size: 11px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.06em;
        background: var(--orders-accent-soft);
        color: var(--orders-accent);
        margin-bottom: 8px;
    }

    .order-info {
        color: var(--orders-text);
        font-size: 13px;
        margin-bottom: 2px;
    }

    .order-info strong {
        font-weight: 700;
    }

    .order-side {
        text-align: right;
    }

    .order-status {
        display: inline-flex;
        align-items: center;
        justify-content: flex-end;
        gap: 7px;
        color: var(--orders-text);
        font-weight: 700;
        margin-bottom: 4px;
    }

    .order-status::before {
        content: '';
        width: 9px;
        height: 9px;
        border-radius: 50%;
        background: #22c55e;
        box-shadow: 0 0 0 4px #22c55e26;
    }

    .order-amount {
        font-size: 18px;
        font-weight: 700;
        color: var(--orders-text);
    }

    .order-items-wrap {
        margin-top: 6px;
        padding-top: 6px;
        border-top: 1px dashed var(--orders-border);
    }

    .order-item-card {
        display: flex;
        align-items: center;
        gap: 8px;
        border: 1px solid var(--orders-border);
        border-radius: 14px;
        padding: 6px 8px;
        background: #fbfdff;
        height: 100%;
    }

    .order-item-thumb {
        width: 44px;
        height: 44px;
        border-radius: 10px;
        background: #f1f5f9;
        overflow: hidden;
        flex-shrink: 0;
        border: 1px solid #e2e8f0;
    }

    .order-item-thumb img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .order-item-name {
        font-weight: 700;
        color: var(--orders-text);
        line-height: 1.2;
        margin-bottom: 2px;
    }

    .order-item-meta {
        color: var(--orders-muted);
        font-size: 11px;
        margin-bottom: 0;
    }

    .orders-empty {
        text-align: center;
        padding: 36px 16px;
        border: 1px dashed var(--orders-border);
        border-radius: 14px;
        background: #ffffffb3;
        color: var(--orders-muted);
        font-weight: 600;
    }

    .orders-pagination {
        margin-top: 10px;
    }

    .orders-page .pagination {
        justify-content: center;
        flex-wrap: wrap;
        gap: 8px;
    }

    .orders-page .page-link {
        border-radius: 10px;
        border-color: var(--orders-border);
        color: var(--orders-text);
        min-width: 40px;
        text-align: center;
        font-weight: 600;
    }

    .orders-page .page-item.active .page-link {
        background: var(--orders-accent);
        border-color: var(--orders-accent);
        color: #fff;
    }

    .colorlib-product {
        padding-top: 0 !important;
    }

    .colorlib-product .row {
        margin-top: 0 !important;
    }

    .breadcrumbs {
        margin-bottom: 5px !important;
    }


    @media (max-width: 767.98px) {
        .orders-page {
            padding: 20px 14px;
            border-radius: 18px;
        }

        .orders-title {
            font-size: 30px;
        }

        .order-side {
            text-align: left;
            margin-top: 14px;
        }

        .order-status {
            justify-content: flex-start;
        }

        .order-amount {
            font-size: 18px;
        }
    }
</style>
@endpush

@section('content')
<div class="breadcrumbs" style="margin-bottom: 10px;">
    <div class="container">
        <div class="row" style="margin-top:0; margin-bottom:0;">
            <div class="col">
                <p class="bread"><span><a href="{{ route('home') }}">Home</a></span> / <span>My Orders</span></p>
            </div>
        </div>
    </div>
</div>

<div class="colorlib-product">
    <div class="container" style="padding-top:0;">
        <div class="row">
            <div class="col-12">
                <div class="orders-page">
                    <h2 class="orders-title">My Orders</h2>
                    <p class="orders-subtitle">Track recent purchases and item details in one place.</p>

                    <div class="orders-list">
                        @forelse($orders as $order)
                            <div class="order-card">
                                <div class="order-meta">Order #{{ $order->id }}</div>

                                <div class="d-flex justify-content-between flex-wrap">
                                    <div>
                                        <div class="order-info"><strong>Order #:</strong> {{ $order->id }}</div>
                                        <div class="order-info"><strong>Date:</strong> {{ $order->created_at->format('Y-m-d H:i') }}</div>
                                    </div>
                                    <div class="order-side">
                                        <div class="order-status">
                                            @php
                                                $status = $order->order_status ?? 'pending';

                                                if($status == 'pending'){
                                                    $color = 'orange';
                                                } elseif($status == 'approved'){
                                                    $color = 'green';
                                                } elseif($status == 'rejected'){
                                                    $color = 'red';
                                                } else {
                                                    $color = 'gray';
                                                }

                                            @endphp

                                            <div style="display:flex; align-items:center; gap:6px;">
                                                <span style="width:10px; height:10px; border-radius:50%; background-color: {{ $color }};"></span>
                                                <span style="font-weight:600;">
                                                    {{ ucfirst($status) }}
                                                </span>
                                            </div>
                                        </div>
                                        <div class="order-amount">{{ strtoupper($order->currency) }} {{ number_format($order->amount, 2) }}</div>
                                    </div>
                                </div>

                                <div class="order-items-wrap">
                                    @php
                                        $items = is_array($order->cart_items) ? $order->cart_items : [];
                                    @endphp

                                    @if(count($items) === 0)
                                        @if($order->items->count() > 0)
                                            <div class="row">
                                                @foreach($order->items as $item)
                                                    @php
                                                        $product = $item->product;
                                                        $image = $product?->image;
                                                        if (!$image && $product && $product->images->count() > 0) {
                                                            $image = $product->images->first()->image_path;
                                                        }
                                                        $image = $image ?: 'images/placeholder.png';
                                                    @endphp
                                                    <div class="col-md-6 mb-3">
                                                        <div class="order-item-card">
                                                            <div class="order-item-thumb">
                                                                <img src="{{ asset($image) }}" alt="{{ $item->product_name }}">
                                                            </div>
                                                            <div>
                                                                <div class="order-item-name">{{ $item->product_name }}</div>
                                                                <div class="order-item-meta">Qty: {{ $item->quantity }}</div>
                                                                <div class="order-item-meta">Price: &#8377;{{ number_format($item->price, 2) }}</div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                @endforeach
                                            </div>
                                        @else
                                            <div class="text-muted">
                                                <p>No items found for this order.</p>
                                            </div>
                                        @endif
                                    @else
                                        <div class="row">
                                            @foreach($items as $item)
                                                <div class="col-md-6 mb-3">
                                                    <div class="order-item-card">
                                                        <div class="order-item-thumb">
                                                            <img src="{{ asset($item['image'] ?? 'images/placeholder.png') }}" alt="{{ $item['name'] ?? 'Product' }}">
                                                        </div>
                                                        <div>
                                                            <div class="order-item-name">{{ $item['name'] ?? 'Product' }}</div>
                                                            <div class="order-item-meta">Qty: {{ $item['quantity'] ?? 1 }}</div>
                                                            <div class="order-item-meta">Price: &#8377;{{ number_format($item['price'] ?? 0, 2) }}</div>
                                                            @if(!empty($item['size']) || !empty($item['color']))
                                                                <div class="order-item-meta">
                                                                    @if(!empty($item['size'])) Size: {{ $item['size'] }} @endif
                                                                    @if(!empty($item['color'])) | Color: {{ $item['color'] }} @endif
                                                                </div>
                                                            @endif
                                                        </div>
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                    @endif
                                </div>
                            </div>
                        @empty
                            <div class="orders-empty">No orders found.</div>
                        @endforelse
                    </div>

                    <div class="orders-pagination">
                        {{ $orders->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
