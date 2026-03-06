@extends('layouts.app')

@push('styles')
<style>
    .orders-hub {
        background: linear-gradient(140deg, #f8fbff 0%, #f3f8f4 50%, #f8fafc 100%);
        border: 1px solid #dbe4ef;
        border-radius: 24px;
        padding: 20px;
        box-shadow: 0 18px 40px rgba(15, 23, 42, 0.07);
    }
    .orders-headline {
        font-family: 'Rokkitt', serif;
        font-size: 36px;
        line-height: 1;
        margin: 0;
        color: #0f172a;
    }
    .orders-subline {
        margin: 8px 0 0;
        color: #64748b;
        font-size: 14px;
    }
    .order-summary-card {
        margin-top: 14px;
        border: 1px solid #dbe4ef;
        border-radius: 18px;
        padding: 14px;
        background: #ffffff;
        transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease;
    }
    .order-summary-card:hover {
        transform: translateY(-2px);
        border-color: #c7d4e6;
        box-shadow: 0 14px 30px rgba(15, 23, 42, 0.08);
    }
    .order-chip {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: #e0f2fe;
        color: #0f172a;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.06em;
        padding: 4px 10px;
    }
    .summary-status {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-weight: 700;
        color: #0f172a;
    }

    .summary-status .dot {
        position: relative;
        width: 10px;
        height: 10px;
        border-radius: 50%;
        background: #fff;
        margin-right: 5px;
        animation: zoomPulse 1.5s ease-in-out infinite;
    }

    .summary-status .dot::before {
        content: "";
        position: absolute;
        inset: -3px;
        border-radius: 50%;
        border: 2px solid currentColor;
    }
    .summary-status .dot-static {
        animation: none;
        transform: none;
    }
    @keyframes zoomPulse {
        0% {
            transform: scale(1);
            opacity: 1;
        }
        50% {
            transform: scale(1.2);
            opacity: 0.85;
        }
        100% {
            transform: scale(1);
            opacity: 1;
        }
    }

    .summary-amount {
        font-size: 10px;
        font-weight: 700;
        color: #7e0000;
        line-height: 1;
    }
    .summary-track-btn {
        font-size: 11px;
        padding: 4px 10px;
        border-radius: 999px;
        font-weight: 600;
    }
    .summary-cancel-btn {
        font-size: 11px;
        padding: 4px 10px;
        border-radius: 999px;
        font-weight: 600;
    }
    .summary-actions {
        margin-top: 8px;
        display: flex;
        flex-direction: row;
        justify-content: flex-end;
        align-items: center;
        gap: 10px;
        flex-wrap: nowrap;
    }
    .summary-action-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        min-width: 132px;
        min-height: 38px;
        padding: 9px 14px;
        border-radius: 12px;
        line-height: 1;
    }
    .summary-action-icon {
        width: 16px;
        height: 16px;
        display: inline-block;
        flex-shrink: 0;
    }
    .summary-track-btn.summary-action-btn {
        background: #0f172a;
        border-color: #0f172a;
    }
    .summary-track-btn.summary-action-btn:hover {
        background: #1e293b;
        border-color: #1e293b;
    }
    .summary-cancel-btn.summary-action-btn {
        background: transparent;
        border: 2px solid #dc2626;
        color: #dc2626;
    }
    .summary-cancel-btn.summary-action-btn:hover {
        background: #fef2f2;
        border-color: #dc2626;
        color: #b91c1c;
    }
    .summary-count {
        margin-top: 5px;
        color: #64748b;
        font-size: 11px;
        font-weight: 600;
    }
    .summary-side {
        max-width: 320px;
        margin-left: auto;
    }
    .summary-products {
        margin-top: 8px;
        padding-top: 8px;
        border-top: 1px dashed #dbe4ef;
    }
    .summary-product {
        display: flex;
        align-items: center;
        gap: 9px;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        background: #f8fafc;
        padding: 7px 8px;
        min-height: 54px;
    }
    .summary-product-thumb {
        width: 50px;
        height: 50px;
        border-radius: 9px;
        overflow: hidden;
        border: 1px solid #dbe4ef;
        flex-shrink: 0;
        background: #f1f5f9;
    }
    .summary-product-thumb img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    .summary-product-name {
        font-size: 13px;
        font-weight: 700;
        color: #0f172a;
        line-height: 1.2;
        margin-bottom: 2px;
    }
    .summary-product-meta {
        font-size: 10px;
        color: #64748b;
        font-weight: 600;
    }
    .orders-empty {
        margin-top: 12px;
        text-align: center;
        border: 1px dashed #dbe4ef;
        border-radius: 14px;
        padding: 32px 14px;
        color: #64748b;
        font-weight: 600;
        background: #ffffffc9;
    }
</style>
@endpush

@section('content')
<div class="breadcrumbs">
    <div class="container">
        <div class="row">
            <div class="col">
                <p class="bread"><span><a href="{{ route('home') }}">Home</a></span> / <span>My Orders</span></p>
            </div>
        </div>
    </div>
</div>

<div class="colorlib-product pt-0">
    <div class="container">
        <div class="orders-hub">
            <h2 class="orders-headline">My Orders</h2>
            <p class="orders-subline">Open any order to track progress and view ordered products.</p>

            @forelse($orders as $order)
                @php
                    $statusRaw = strtolower(str_replace(' ', '_', (string) ($order->order_status ?? 'order_placed')));
                    $isCanceled = in_array($statusRaw, ['canceled', 'cancelled'], true);
                    $status = $isCanceled ? 'canceled' : $statusRaw;
                    $statusColors = [
                        'order_placed' => '#e6c300',
                        'dispatched' => '#001c47',
                        'out_for_delivery' => '#3a3efd',
                        'delivered' => '#00802f',
                        'canceled' => '#ff0000',
                    ];
                    $dotColor = $statusColors[$status] ?? '#9ca3af';
                    $dotClass = in_array($status, ['delivered', 'canceled'], true) ? 'dot-static' : '';
                    $isCancelable = in_array($status, ['order_placed', 'dispatched'], true);

                    $cartItems = is_array($order->cart_items) ? $order->cart_items : [];
                    $itemCount = count($cartItems)
                        ? (int) collect($cartItems)->sum(fn ($item) => (int) ($item['quantity'] ?? 0))
                        : (int) $order->items->sum('quantity');
                    $previewItems = [];
                    if (count($cartItems)) {
                        $previewItems = array_slice($cartItems, 0, 2);
                    } elseif ($order->items->count()) {
                        $previewItems = $order->items->take(2)->map(function ($item) {
                            $image = $item->product?->image;
                            if (!$image && $item->product && $item->product->images->count() > 0) {
                                $image = $item->product->images->first()->image_path;
                            }
                            return [
                                'name' => $item->product_name,
                                'quantity' => $item->quantity,
                                'price' => $item->price,
                                'image' => $image ?: 'images/placeholder.png',
                            ];
                        })->toArray();
                    }
                @endphp

                <div class="order-summary-card">
                    <div class="row align-items-start">
                        <div class="col-md-8">
                            <span class="order-chip">{{ $order->order_no ?? ('#' . $order->id) }}</span>
                            <div class="mt-2 text-dark font-weight-bold">Placed: {{ $order->created_at->format('Y-m-d H:i') }}</div>
                        </div>
                        <div class="col-md-4 text-md-right mt-3 mt-md-0">
                            <div class="summary-side">
                                <div class="summary-status justify-content-md-end">
                                    <span class="dot {{ $dotClass }}" style="background: {{ $dotColor }}; color: {{ $dotColor }};"></span>
                                    <span>{{ ucwords(str_replace('_', ' ', $status)) }}</span>
                                </div>
                                <div class="summary-amount">{{ strtoupper($order->currency) }} {{ number_format($order->amount, 2) }}</div>
                                <div class="summary-count">{{ $itemCount }} items</div>
                                <div class="summary-actions">
                                    <a href="{{ route('orders.show', $order) }}" class="btn btn-primary summary-track-btn summary-action-btn">
                                        <svg class="summary-action-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4">
                                            <path d="M12 21s-6-5.2-6-10a6 6 0 1 1 12 0c0 4.8-6 10-6 10z"></path>
                                            <circle cx="12" cy="11" r="2.2"></circle>
                                        </svg>
                                        <span>Track Order</span>
                                    </a>
                                @if($isCancelable)
                                    <form action="{{ route('orders.cancel', $order) }}" method="POST" class="m-0">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn summary-cancel-btn summary-action-btn" onclick="event.preventDefault(); openCancelOrderModal(this.form);">
                                            <svg class="summary-action-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4">
                                                <path d="M18 6L6 18M6 6l12 12"></path>
                                            </svg>
                                            <span>Cancel Order</span>
                                        </button>
                                    </form>
                                @endif
                                </div>
                            </div>
                        </div>
                    </div>

                    @if(count($previewItems))
                        <div class="row summary-products">
                            @foreach($previewItems as $item)
                                <div class="col-md-6 mb-2">
                                    <div class="summary-product">
                                        <div class="summary-product-thumb">
                                            <img src="{{ asset($item['image'] ?? 'images/placeholder.png') }}" alt="{{ $item['name'] ?? 'Product' }}">
                                        </div>
                                        <div>
                                            <div class="summary-product-name">{{ $item['name'] ?? 'Product' }}</div>
                                            <div class="summary-product-meta">Qty: {{ $item['quantity'] ?? 1 }} | Price: ₹{{ number_format($item['price'] ?? 0, 2) }}</div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            @empty
                <div class="orders-empty">No orders yet.</div>
            @endforelse

            <div class="mt-3">
                {{ $orders->links() }}
            </div>
        </div>
    </div>
</div>
@endsection


@push('scripts')
<script>
function openCancelOrderModal(form) {
    AppDialog.confirm({
        title: 'Cancel Order',
        message: 'Are you sure you want to cancel this order?',
        onConfirm: () => form.submit()
    });
}
</script>
@endpush
