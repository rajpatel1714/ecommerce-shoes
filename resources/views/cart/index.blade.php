@extends('layouts.app')

@section('content')
<div class="breadcrumbs">
    <div class="container">
        <div class="row">
            <div class="col">
                <p class="bread"><span><a href="{{ route('home') }}">Home</a></span> / <span>Shopping Cart</span></p>
            </div>
        </div>
    </div>
</div>

<div class="colorlib-product cart-page">
    <div class="container">
        <div class="row row-pb-lg">
            <div class="col-md-10 offset-md-1">
                <div class="process-wrap">
                    <div class="process text-center active">
                        <p><span>01</span></p>
                        <h3>Shopping Cart</h3>
                    </div>
                    <div class="process text-center">
                        <p><span>02</span></p>
                        <h3>Checkout</h3>
                    </div>
                    <div class="process text-center">
                        <p><span>03</span></p>
                        <h3>Order Complete</h3>
                    </div>
                </div>
            </div>
        </div>

        <div class="row row-pb-lg cart-modern">
            <div class="col-md-12">
                <div class="cart-head">
                    <div class="cart-col cart-col-product">Product</div>
                    <div class="cart-col cart-col-price">Price</div>
                    <div class="cart-col cart-col-qty">Quantity</div>
                    <div class="cart-col cart-col-total">Total</div>
                    <div class="cart-col cart-col-remove">Remove</div>
                </div>

                @if(count($cart) > 0)
                    @foreach($cart as $id => $details)
                        <div class="cart-row">
                            <div class="cart-col cart-col-product">
                                @php
                                    $productUrl = null;
                                    if (!empty($details['product_slug'])) {
                                        $productUrl = route('products.show', $details['product_slug']);
                                    } elseif (!empty($details['product_id'])) {
                                        $productUrl = route('products.show', $details['product_id']);
                                    }
                                @endphp
                                @if($productUrl)
                                    <a href="{{ $productUrl }}" class="cart-product-link">
                                        <div class="cart-thumb">
                                            <img src="{{ $details['image'] ? asset($details['image']) : asset('images/item-6.jpg') }}" alt="{{ $details['name'] }}">
                                        </div>
                                        <div class="cart-meta">
                                            <div class="cart-title">{{ $details['name'] }}</div>
                                            <div class="cart-variant">Size: {{ $details['size'] }} <span class="dot">�</span> Color: {{ $details['color'] }}</div>
                                        </div>
                                    </a>
                                @else
                                    <div class="cart-product-link">
                                        <div class="cart-thumb">
                                            <img src="{{ $details['image'] ? asset($details['image']) : asset('images/item-6.jpg') }}" alt="{{ $details['name'] }}">
                                        </div>
                                        <div class="cart-meta">
                                            <div class="cart-title">{{ $details['name'] }}</div>
                                            <div class="cart-variant">Size: {{ $details['size'] }} <span class="dot">�</span> Color: {{ $details['color'] }}</div>
                                        </div>
                                    </div>
                                @endif
                            </div>
                            <div class="cart-col cart-col-price">
                                <div class="cart-value">₹{{ number_format($details['price'], 2) }}</div>
                            </div>
                            <div class="cart-col cart-col-qty">
                                <input type="number" name="quantity" class="cart-qty-input" value="{{ $details['quantity'] }}" min="1" max="100" onchange="updateCartQuantity({{ $id }}, this.value)">
                            </div>
                            <div class="cart-col cart-col-total">
                                <div class="cart-value">₹{{ number_format($details['price'] * $details['quantity'], 2) }}</div>
                            </div>
                            <div class="cart-col cart-col-remove">
                                <button type="button" onclick="removeCartItem({{ $id }})" class="cart-remove-btn" aria-label="Remove">
                                    <span aria-hidden="true">�</span>
                                </button>
                            </div>
                        </div>
                    @endforeach
                @else
                    <div class="product-cart d-flex justify-content-center p-5">
                        <div class="text-center">
                            <h3>Your cart is empty</h3>
                            <a href="{{ route('products.index') }}" class="btn btn-primary mt-3">Continue Shopping</a>
                        </div>
                    </div>
                @endif
            </div>
        </div>

        @if(count($cart) > 0)
            <div class="row row-pb-lg">
                <div class="col-md-12">
                    <div class="total-wrap">
                        <div class="row">
                            <div class="col-md-8">
                                <div class="cart-info-card">
                                    <h4>Order Notes</h4>
                                    <p>Review your items and quantities before checkout.</p>
                                    <p>Fast delivery, secure payment, and easy returns.</p>
                                    <p class="mb-0">Need help? Contact support anytime.</p>
                                </div>
                            </div>
                            <div class="col-md-4 text-center">
                                <div class="total cart-summary">
                                    <div class="sub">
                                        <p><span>Subtotal:</span> <span>₹{{ number_format($total, 2) }}</span></p>
                                        <p><span>Delivery:</span> <span>₹0.00</span></p>
                                        <p><span>Discount:</span> <span>₹0.00</span></p>
                                    </div>
                                    <div class="grand-total">
                                        <p><span><strong>Total:</strong></span> <span>₹{{ number_format($total, 2) }}</span></p>
                                    </div>
                                    <div class="mt-4">
                                        <a href="{{ route('checkout') }}" class="btn btn-primary btn-block">Proceed to Checkout</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endif

                </div>
@endsection

@push('styles')
<style>
    :root {
        --cart-bg: #f6f7fb;
        --cart-card: #ffffff;
        --cart-ink: #0f172a;
        --cart-muted: #6b7280;
        --cart-border: #e5e7eb;
        --cart-accent: #0b1320;
    }
    .cart-modern {
        background: #eef5ff;
        border-radius: 18px;
        padding: 18px;
        box-shadow: 0 18px 40px rgba(15, 23, 42, 0.06);
        margin-bottom: 16px;
    }
    .total-wrap {
        margin-top: 24px;
        margin-bottom: 16px;
    }
    .cart-head {
        display: grid;
        grid-template-columns: 2.4fr 1fr 1fr 1fr 0.6fr;
        gap: 16px;
        padding: 14px 18px;
        background: var(--cart-bg);
        border-radius: 14px;
        text-transform: uppercase;
        font-weight: 700;
        font-size: 12px;
        letter-spacing: 0.1em;
        color: var(--cart-muted);
    }
    .cart-row {
        display: grid;
        grid-template-columns: 2.4fr 1fr 1fr 1fr 0.6fr;
        gap: 16px;
        align-items: center;
        padding: 20px;
        margin-top: 12px;
        background: var(--cart-card);
        border: 1px solid var(--cart-border);
        border-radius: 18px;
        box-shadow: 0 8px 24px rgba(15, 23, 42, 0.06);
    }
    .cart-col-product {
        display: flex;
        align-items: center;
    }
    .cart-product-link {
        display: flex;
        align-items: center;
        gap: 18px;
        text-decoration: none;
    }
    .cart-thumb {
        width: 110px;
        height: 110px;
        border-radius: 16px;
        background: #f3f4f6;
        overflow: hidden;
        border: 1px solid var(--cart-border);
        flex-shrink: 0;
    }
    .cart-thumb img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    .cart-meta {
        display: flex;
        flex-direction: column;
        gap: 8px;
    }
    .cart-title {
        font-size: 22px;
        font-weight: 800;
        color: var(--cart-ink);
    }
    .cart-variant {
        font-size: 15px;
        color: var(--cart-muted);
    }
    .cart-variant .dot {
        margin: 0 6px;
    }
    .cart-value {
        font-size: 18px;
        font-weight: 700;
        color: var(--cart-ink);
        text-align: center;
    }
    .cart-qty-input {
        width: 76px;
        height: 46px;
        border-radius: 12px;
        border: 1px solid var(--cart-border);
        text-align: center;
        font-weight: 700;
        color: var(--cart-ink);
        background: #ffffff;
        margin: 0 auto;
    }
    .cart-remove-btn {
        width: 42px;
        height: 42px;
        border-radius: 12px;
        border: 1px solid var(--cart-border);
        background: #ffffff;
        color: #ef4444;
        font-size: 22px;
        line-height: 1;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all 0.2s ease;
    }
    .cart-remove-btn:hover {
        background: #fee2e2;
        border-color: #fecaca;
    }
    @media (max-width: 991px) {
        .cart-head {
            display: none;
        }
        .cart-row {
            grid-template-columns: 1fr;
            gap: 12px;
        }
        .cart-value {
            text-align: left;
        }
        .cart-qty-input {
            margin: 0;
        }
    }
    .cart-page {
        padding-top: 10px;
    }
    .cart-page .process-wrap {
        margin-bottom: 12px;
    }
    .cart-page .row-pb-lg {
        padding-bottom: 24px;
    }</style>
@endpush

@push('scripts')
<script>
    function updateCartQuantity(id, quantity) {
        if (quantity < 1) return;
        fetch('{{ route("cart.update") }}', {
            method: 'PATCH',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({ id: id, quantity: parseInt(quantity) })
        }).then(response => {
            if (response.ok) window.location.reload();
        });
    }

    function removeCartItem(id) {
        if(confirm('Are you sure you want to remove this item?')) {
            fetch('{{ route("cart.remove") }}', {
                method: 'DELETE',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({ id: id })
            }).then(response => {
                if (response.ok) window.location.reload();
            });
        }
    }
</script>
@endpush








