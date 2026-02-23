@extends('layouts.app')

@section('content')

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
                                        <input type="radio" name="payment_method" value="bank">
                                        Direct Bank Transfer
                                    </label>
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <div class="col-md-12">
                                <div class="radio">
                                    <label>
                                        <input type="radio" name="payment_method" value="cod" checked>
                                        Cash on delivery
                                    </label>
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <div class="col-md-12">
                                <div class="radio">
                                    <label>
                                        <input type="radio" name="payment_method" value="stripe" id="stripe-radio">
                                        Stripe (Card)
                                    </label>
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
@endsection


@push('scripts')
<script>
const stripeRadio = document.getElementById('stripe-radio');
const placeOrderBtn = document.getElementById('place-order-btn');
const savedAddressRadios = document.querySelectorAll('input[name="saved_address_id"]');
const termsCheckbox = document.getElementById('terms-checkbox');
const termsError = document.getElementById('terms-error');

function updatePayButton() {
    if (!placeOrderBtn) return;

    if (stripeRadio && stripeRadio.checked) {
        placeOrderBtn.textContent = 'Pay with Card';
        placeOrderBtn.dataset.mode = 'stripe';
    } else {
        placeOrderBtn.textContent = 'Place an order';
        placeOrderBtn.dataset.mode = 'normal';
    }
}

document.querySelectorAll('input[name="payment_method"]').forEach(radio => {
    radio.addEventListener('change', updatePayButton);
});

updatePayButton();

if (placeOrderBtn) {
    placeOrderBtn.addEventListener('click', function (e) {

        if (!termsCheckbox.checked) {
            e.preventDefault();
            termsError.classList.remove('d-none');
            return;
        } else {
            termsError.classList.add('d-none');
        }

        if (!(stripeRadio && stripeRadio.checked)) {
            return; // COD or Bank normal submit
        }

        e.preventDefault();
        placeOrderBtn.disabled = true;

        const selectedAddress = Array.from(savedAddressRadios).find(r => r.checked);

        fetch("{{ route('stripe.checkout-session') }}", {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "X-CSRF-TOKEN": "{{ csrf_token() }}"
            },
            body: JSON.stringify({
                address_id: selectedAddress ? selectedAddress.value : null,
                save_address: 0
            })
        })
        .then(res => res.json())
        .then(data => {
            if (!data.url) {
                throw new Error(data.error || 'Stripe session failed.');
            }
            window.location.href = data.url;
        })
        .catch(err => {
            alert(err?.message || 'Stripe payment failed. Please try again.');
        })
        .finally(() => {
            placeOrderBtn.disabled = false;
        });
    });
}
</script>
@endpush
