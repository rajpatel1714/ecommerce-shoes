@extends('layouts.app')

@section('content')

@if(session('error'))
    <div class="alert alert-danger mb-3">
        {{ session('error') }}
    </div>
@endif

@if ($errors->any())
    <div class="alert alert-danger mb-3">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

@if(session('address_error'))
    <div class="alert alert-danger mb-3">
        {{ session('address_error') }}
    </div>
@endif

<div class="breadcrumbs">
    <div class="container checkout-wide">

        <form method="post" action="{{ route('checkout.store') }}" id="checkout-form">
            @csrf

            <div class="row checkout-row g-4 align-items-stretch">
                {{-- LEFT COLUMN - ADDRESS --}}
                <div class="col-lg-4 d-flex">
                    <div class="w-100">
                        <h2>Delivery Address</h2>

                        @if(isset($addresses) && $addresses->count() > 0)
                            <div class="mb-3">
                                <label>Choose Delivery Address</label>
                                <div class="border rounded p-3">
                                    @foreach($addresses as $address)
                                        <label class="d-block mb-2">
                                            <input type="radio"
                                                name="saved_address_id"
                                                value="{{ $address->id }}"
                                                {{ old('saved_address_id', optional($addresses->firstWhere('is_default', true))->id ?? optional($addresses->first())->id) == $address->id ? 'checked' : '' }}
                                                required>

                                            <strong>Address</strong>
                                            <div class="text-muted">
                                                {{ $address->full_name }}
                                                ({{ $address->phone }}) —
                                                {{ $address->address }},
                                                {{ $address->state }},
                                                {{ $address->city }}
                                                {{ $address->zip }}
                                            </div>
                                        </label>
                                    @endforeach

                                    <a href="{{ route('addresses.index') }}"
                                       class="btn btn-outline-primary btn-sm">
                                        Manage Addresses
                                    </a>
                                </div>
                            </div>
                        @else
                            <div class="alert alert-info mb-3">
                                No saved address found. Please add an address to continue.
                            </div>

                            <a href="{{ route('addresses.index') }}"
                                class="btn btn-primary">
                                Add Address
                            </a>
                        @endif
                    </div>
                </div>

                {{-- MIDDLE COLUMN - ORDER SUMMARY --}}
                <div class="col-lg-4 d-flex">
                    <div class="cart-detail cart-summary h-100 w-100">
                        <div class="checkout-summary-header">
                            <div class="checkout-summary-title">Order Summary</div>
                            <div class="checkout-summary-meta">
                                {{ count($cart) }} items
                            </div>
                        </div>

                        <ul class="checkout-summary-list">
                            @foreach($cart as $id => $details)
                                <li>
                                    <span class="checkout-summary-item">
                                        {{ $details['quantity'] }} x {{ $details['name'] }}
                                    </span>
                                    <span class="checkout-summary-amount">
                                        &#8377;{{ number_format($details['price'] * $details['quantity'], 2) }}
                                    </span>
                                </li>
                            @endforeach

                            <li>
                                <span class="checkout-summary-item">Shipping</span>
                                <span class="checkout-summary-amount">&#8377;0.00</span>
                            </li>
                        </ul>

                        <div class="checkout-summary-divider"></div>

                        <div class="checkout-summary-total">
                            <span>Order Total</span>
                            <span>&#8377;{{ number_format($total, 2) }}</span>
                        </div>
                    </div>
                </div>

                {{-- RIGHT COLUMN - PAYMENT --}}
                <div class="col-lg-4 d-flex">
                    <div class="cart-detail h-100 w-100">

                        <h2>Payment Method</h2>

                        <div class="form-group">
                            <div class="col-md-12">
                                <div class="radio">
                                    <label>
                                        <input type="radio"
                                               name="payment_method"
                                               id="razorpay-upi-radio"
                                               value="razorpay_upi"
                                               {{ old('payment_method') === 'razorpay_upi' ? 'checked' : '' }}>
                                        UPI / QR (Razorpay)
                                    </label>
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <div class="col-md-12">
                                <div class="radio">
                                    <label>
                                        <input type="radio"
                                               name="payment_method"
                                               value="cod"
                                               {{ old('payment_method', 'cod') === 'cod' ? 'checked' : '' }}>
                                        Cash on delivery
                                    </label>
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <div class="col-md-12">
                                <div class="radio">
                                    <label>
                                        <input type="radio"
                                               name="payment_method"
                                               value="stripe"
                                               id="stripe-radio"
                                               {{ old('payment_method') === 'stripe' ? 'checked' : '' }}>
                                        Stripe (Card)
                                    </label>
                                </div>
                            </div>
                        </div>

                        <div class="form-group d-none" id="razorpay-upi-box">
                            <div class="col-md-12">
                                <div class="border rounded p-3 bg-light mb-2">
                                    <strong>Razorpay UPI Payment</strong>
                                    <div class="small text-muted mt-2">
                                        You will be redirected to Razorpay secure page.
                                    </div>
                                    <div class="small mt-2">
                                        Pay via UPI app or QR. Payment confirmation is automatic.
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <div class="col-md-12">
                                <div class="checkbox">
                                    <label>
                                        <input type="checkbox" id="terms-checkbox" name="terms" value="1">
                                        I have read and accept the terms and conditions
                                    </label>
                                </div>
                                
                                <small id="terms-error" class="text-danger d-none">
                                    Please accept the terms and conditions
                                </small>
                            </div>
                        </div>

                        <div class="form-group mt-3">
                            <div class="col-md-12">
                                <button type="submit"
                                        class="btn btn-primary w-100"
                                        id="place-order-btn">
                                    Place an order
                                </button>
                            </div>
                        </div>

                    </div>
                </div>

            </div>
        </form>

    </div>
</div>

<div id="confirmOrderModal" class="co-modal d-none">
    <div class="co-modal-card">
        <div class="co-icon">🛒</div>
        <h3 id="coModalTitle">Confirm your order?</h3>
        <p id="coModalSub" class="mb-2 text-muted"></p>
        <div class="co-actions">
            <button type="button" class="btn btn-primary" id="coConfirmBtn">Confirm</button>
            <button type="button" class="btn" id="coCancelBtn">Cancel</button>
        </div>
    </div>
</div>

@endsection




@push('styles')
<style>
.co-modal{position:fixed;inset:0;background:rgba(15,23,42,.55);display:flex;align-items:center;justify-content:center;z-index:2000}
.co-modal-card{
    width:min(92vw,360px);
    background:#ffffff;
    border:1px solid #e5e7eb;
    border-radius:18px;
    padding:24px;
    text-align:center;
    box-shadow:0 20px 40px rgba(15,23,42,.16);
    animation:popIn .22s ease;
}
.co-modal-card h3{color:#0f172a;margin-bottom:8px}
.co-modal-card p{color:#475569;margin-bottom:14px}
.co-icon{font-size:38px;margin-bottom:8px}
.co-actions{display:flex;gap:10px;justify-content:center;align-items:center;margin-top:14px}
.co-actions .btn{
    min-width:100px;
    border-radius:999px;
    font-weight:600;
}
#coConfirmBtn{
    background:#0f172a;
    color:#ffffff;
    border:1px solid #0f172a;
}
#coCancelBtn{
    background:#ffffff;
    color:#0f172a;
    border:1px solid #cbd5e1;
}
#coCancelBtn:hover{
    background:#f8fafc;
    color:#0f172a;
}
@keyframes popIn{from{transform:translateY(10px) scale(.96);opacity:0}to{transform:translateY(0) scale(1);opacity:1}}
</style>
@endpush

@push('scripts')
<script>
const stripeRadio = document.getElementById('stripe-radio');
const razorpayUpiRadio = document.getElementById('razorpay-upi-radio');
const placeOrderBtn = document.getElementById('place-order-btn');
const savedAddressRadios = document.querySelectorAll('input[name="saved_address_id"]');
const termsCheckbox = document.getElementById('terms-checkbox');
const termsError = document.getElementById('terms-error');
const razorpayUpiBox = document.getElementById('razorpay-upi-box');
const checkoutForm = document.getElementById('checkout-form');
const confirmModal = document.getElementById('confirmOrderModal');
const confirmBtn = document.getElementById('coConfirmBtn');
const cancelBtn = document.getElementById('coCancelBtn');
const coModalTitle = document.getElementById('coModalTitle');
const coModalSub = document.getElementById('coModalSub');
let isSubmitting = false;


function updatePayButton() {
    if (!placeOrderBtn) return;

    if (stripeRadio && stripeRadio.checked) {
        placeOrderBtn.textContent = 'Pay with Card';
        placeOrderBtn.dataset.mode = 'stripe';
    } else if (razorpayUpiRadio && razorpayUpiRadio.checked) {
        placeOrderBtn.textContent = 'Pay with UPI';
        placeOrderBtn.dataset.mode = 'razorpay';
    } else {
        placeOrderBtn.textContent = 'Place an order';
        placeOrderBtn.dataset.mode = 'normal';
    }
}

function updateUpiBox() {
    if (!razorpayUpiBox) return;
    const isRazorpayUpi = razorpayUpiRadio && razorpayUpiRadio.checked;
    razorpayUpiBox.classList.toggle('d-none', !isRazorpayUpi);
}

function getSelectedAddress() {
    return Array.from(savedAddressRadios).find(r => r.checked);
}

function openConfirmModal() {
    const isStripe = stripeRadio && stripeRadio.checked;
    const isRazorpayUpi = razorpayUpiRadio && razorpayUpiRadio.checked;

    coModalTitle.textContent = 'Confirm your order?';
    coModalSub.textContent = isStripe
        ? 'You will be redirected to Stripe payment.'
        : (isRazorpayUpi
            ? 'You will be redirected to Razorpay UPI/QR payment.'
            : 'Cash on Delivery order will be placed now.');

    confirmModal.classList.remove('d-none');
}

function closeConfirmModal() {
    confirmModal.classList.add('d-none');
}


document.querySelectorAll('input[name="payment_method"]').forEach(radio => {
    radio.addEventListener('change', function () {
        updatePayButton();
        updateUpiBox();
    });
});

updatePayButton();
updateUpiBox();

if (placeOrderBtn) {
    placeOrderBtn.addEventListener('click', function (e) {
        e.preventDefault();

        if (!termsCheckbox.checked) {
            termsError.classList.remove('d-none');
            return;
        }
        termsError.classList.add('d-none');

        const selectedAddress = getSelectedAddress();
        if (!selectedAddress) {
            alert('Please select a delivery address.');
            return;
        }

        openConfirmModal();
    });
}


confirmBtn?.addEventListener('click', function () {
    if (isSubmitting) return;
    isSubmitting = true;

    closeConfirmModal();
    placeOrderBtn.disabled = true;
    confirmBtn.disabled = true;

    const selectedAddress = getSelectedAddress();
    const isStripe = stripeRadio && stripeRadio.checked;
    const isRazorpayUpi = razorpayUpiRadio && razorpayUpiRadio.checked;

    // COD
    if (!isStripe && !isRazorpayUpi) {
        checkoutForm.submit();
        return;
    }

    // Stripe / Razorpay
    const endpoint = isStripe
        ? "{{ route('stripe.checkout-session') }}"
        : "{{ route('razorpay.upi-link') }}";

    const payload = isStripe
        ? { address_id: selectedAddress.value, save_address: 0 }
        : { address_id: selectedAddress.value, terms: 1 };

    fetch(endpoint, {
        method: "POST",
        headers: {
            "Content-Type": "application/json",
            "X-CSRF-TOKEN": "{{ csrf_token() }}"
        },
        body: JSON.stringify(payload)
    })
    .then(res => res.json())
    .then(data => {
        if (!data.url) throw new Error(data.error || 'Payment session failed.');
        window.location.href = data.url;
    })
    .catch(err => {
        alert(err?.message || 'Payment start failed. Please try again.');
        isSubmitting = false;
        placeOrderBtn.disabled = false;
        confirmBtn.disabled = false;
    });
});

cancelBtn?.addEventListener('click', function () {
    closeConfirmModal();
});

</script>
@endpush
