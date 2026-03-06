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
                        <div class="cart-row" id="cart-row-{{ $id }}">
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
                                            <div class="cart-variant">Size: {{ $details['size'] }}</div>
                                        </div>
                                    </a>
                                @else
                                    <div class="cart-product-link">
                                        <div class="cart-thumb">
                                            <img src="{{ $details['image'] ? asset($details['image']) : asset('images/item-6.jpg') }}" alt="{{ $details['name'] }}">
                                        </div>
                                        <div class="cart-meta">
                                            <div class="cart-title">{{ $details['name'] }}</div>
                                            <div class="cart-variant">Size: {{ $details['size'] }}</div>
                                        </div>
                                    </div>
                                @endif
                            </div>
                            <div class="cart-col cart-col-price">
                                <div class="cart-value">₹{{ number_format($details['price'], 2) }}</div>
                            </div>
                            <div class="cart-col cart-col-qty">
                                <input
                                    type="number"
                                    name="quantity"
                                    class="cart-qty-input"
                                    data-item-id="{{ $id }}"
                                    data-prev-qty="{{ $details['quantity'] }}"
                                    data-size="{{ $details['size'] }}"
                                    value="{{ $details['quantity'] }}"
                                    min="1"
                                    inputmode="numeric"
                                >
                            </div>
                            <div class="cart-col cart-col-total">
                                <div class="cart-value" id="item-total-{{ $id }}">₹{{ number_format($details['price'] * $details['quantity'], 2) }}</div>
                            </div>
                            <div class="cart-col cart-col-remove">
                                <button type="button" onclick="removeCartItem({{ $id }})" class="cart-remove-btn" aria-label="Remove">
                                    <span aria-hidden="true">&times;</span>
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
        grid-template-columns: minmax(0, 2.5fr) minmax(120px, 1fr) minmax(120px, 1fr) minmax(120px, 1fr) minmax(90px, 0.6fr);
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
        grid-template-columns: minmax(0, 2.5fr) minmax(120px, 1fr) minmax(120px, 1fr) minmax(120px, 1fr) minmax(90px, 0.6fr);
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
    .cart-col-price,
    .cart-col-qty,
    .cart-col-total,
    .cart-col-remove {
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .cart-head .cart-col-product {
        justify-content: flex-start;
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
    .cart-page .row-pb-lg {
        padding-bottom: 24px;
    }</style>
@endpush





@push('scripts')
<script>
    const formatINR = (value) => `₹${Number(value || 0).toLocaleString('en-IN', { minimumFractionDigits: 2, maximumFractionDigits: 2 })}`;

    function getSummaryElements() {
        const subtotalEl = document.querySelector('.cart-summary .sub p:first-child span:last-child');
        const grandEl = document.querySelector('.cart-summary .grand-total p span:last-child');
        return { subtotalEl, grandEl };
    }

    function applyTotals(subtotal) {
        const { subtotalEl, grandEl } = getSummaryElements();
        if (subtotalEl) subtotalEl.textContent = formatINR(subtotal);
        if (grandEl) grandEl.textContent = formatINR(subtotal);
    }

    function showInlineMessage(message, isError = false) {
        let box = document.getElementById('cart-inline-message');
        if (!box) {
            box = document.createElement('div');
            box.id = 'cart-inline-message';
            box.className = 'alert mb-3';
            const container = document.querySelector('.cart-modern');
            if (container && container.parentNode) {
                container.parentNode.insertBefore(box, container);
            }
        }
        box.className = `alert mb-3 ${isError ? 'alert-danger' : 'alert-success'}`;
        box.textContent = message;
    }

    function updateCartQuantity(id, quantity, inputEl = null) {
        if (quantity < 1) return;

        fetch('{{ route("cart.update") }}', {
            method: 'PATCH',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({ id: id, quantity: parseInt(quantity, 10) })
        })
        .then(async (response) => {
            const data = await response.json().catch(() => ({}));

            if (!response.ok) {
                throw {
                    message: data.message || 'Unable to update quantity.',
                    currentQty: data.current_qty ?? null
                };
            }

            const totalEl = document.getElementById(`item-total-${id}`);
            if (totalEl && typeof data.item_total !== 'undefined') {
                totalEl.textContent = formatINR(data.item_total);
            }
            if (typeof data.subtotal !== 'undefined') {
                applyTotals(data.subtotal);
            }

            if (inputEl) {
                inputEl.dataset.prevQty = String(quantity);
            }

            showInlineMessage(data.message || 'Cart updated.');
        })
        .catch((err) => {
            if (inputEl) {
                const fallback = parseInt(inputEl.dataset.prevQty || '1', 10);
                const rollback = parseInt(err.currentQty ?? fallback, 10);
                inputEl.value = rollback;
                inputEl.dataset.prevQty = String(rollback);
            }
            showInlineMessage(err.message || 'Unable to update quantity.', true);
        });
    }

    function removeCartItem(id) {
        AppDialog.confirm({
            title: 'Remove Item',
            message: 'Are you sure you want to remove this item?',
            onConfirm: () => {
                fetch('{{ route("cart.remove") }}', {
                    method: 'DELETE',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({ id: id })
                })
                .then(async (response) => { /* your existing success block */ })
                .catch((err) => showInlineMessage(err.message, true));
            }
        })
        .then(async (response) => {
            const data = await response.json().catch(() => ({}));
            if (!response.ok) throw new Error(data.message || 'Unable to remove item.');

            const row = document.getElementById(`cart-row-${id}`);
            if (row) row.remove();

            if (typeof data.subtotal !== 'undefined') {
                applyTotals(data.subtotal);
            }

            showInlineMessage(data.message || 'Product removed.');

            const rowsLeft = document.querySelectorAll('.cart-row').length;
            if (rowsLeft === 0) {
                const summarySection = document.querySelector('.total-wrap')?.closest('.row.row-pb-lg');
                const cartHead = document.querySelector('.cart-head');
                if (summarySection) summarySection.classList.add('d-none');
                if (cartHead) cartHead.classList.add('d-none');

                const col = document.querySelector('.cart-modern .col-md-12');
                if (col && !document.getElementById('empty-cart-dynamic')) {
                    const wrap = document.createElement('div');
                    wrap.id = 'empty-cart-dynamic';
                    wrap.className = 'product-cart d-flex justify-content-center p-5';
                    wrap.innerHTML = `
                        <div class="text-center">
                            <h3>Your cart is empty</h3>
                            <a href="{{ route('products.index') }}" class="btn btn-primary mt-3">Continue Shopping</a>
                        </div>`;
                    col.appendChild(wrap);
                }
            }
        })
        .catch((err) => showInlineMessage(err.message, true));
    }

    const qtyTimers = {};
    function bindQuantityAutoUpdate() {
        document.querySelectorAll('.cart-qty-input[data-item-id]').forEach((input) => {
            input.addEventListener('keydown', (e) => {
                if (e.key === 'Enter') {
                    e.preventDefault();
                }
            });

            input.addEventListener('input', () => {
                const id = parseInt(input.dataset.itemId || '0', 10);
                const qty = parseInt(input.value || '0', 10);
                if (!id || qty < 1) return;

                clearTimeout(qtyTimers[id]);
                updateCartQuantity(id, qty, input);
            });

            input.addEventListener('change', () => {
                const id = parseInt(input.dataset.itemId || '0', 10);
                const qty = parseInt(input.value || '0', 10);
                if (!id || qty < 1) return;
                updateCartQuantity(id, qty);
            });
        });
    }

    document.addEventListener('DOMContentLoaded', bindQuantityAutoUpdate);
</script>
@endpush
