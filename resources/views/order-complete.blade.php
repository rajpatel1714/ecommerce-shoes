@extends('layouts.app')

@section('content')
<div class="breadcrumbs">
    <div class="container">
        <div class="row">
            <div class="col">
                <p class="bread"><span><a href="{{ route('home') }}">Home</a></span> / <span>Purchase Complete</span></p>
            </div>
        </div>
    </div>
</div>

<div class="colorlib-product">
    <style>
        .order-complete-hero {
            background: #edf4ff;
            border: 1px solid #dbeafe;
            border-radius: 24px;
            padding: 32px 28px;
            box-shadow: 0 18px 40px rgba(18, 38, 63, 0.08);
        }
        .oc-steps {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 16px;
            margin-bottom: 28px;
        }
        .oc-step {
            background: #ffffff;
            border: 1px solid #e5e7eb;
            border-radius: 18px;
            padding: 18px 16px;
            text-align: center;
            position: relative;
        }
        .oc-step-number {
            width: 44px;
            height: 44px;
            border-radius: 999px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: #0f172a;
            color: #ffffff;
            font-weight: 700;
            margin-bottom: 10px;
        }
        .oc-step-title {
            font-size: 13px;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: #111827;
            font-weight: 700;
        }
        .oc-check {
            width: 86px;
            height: 86px;
            border-radius: 999px;
            background: #0f172a;
            color: #ffffff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 34px;
            margin: 8px auto 18px;
            box-shadow: 0 12px 28px rgba(15, 23, 42, 0.25);
        }
        .oc-actions .btn {
            min-width: 180px;
        }
        @media (max-width: 767px) {
            .oc-steps {
                grid-template-columns: 1fr;
            }
        }
    </style>
    <div class="container">
        <div class="row row-pb-lg">
            <div class="col-sm-10 offset-md-1">
                <div class="order-complete-hero">
                    <div class="oc-steps">
                        <div class="oc-step">
                            <div class="oc-step-number">01</div>
                            <div class="oc-step-title">Shopping Cart</div>
                        </div>
                        <div class="oc-step">
                            <div class="oc-step-number">02</div>
                            <div class="oc-step-title">Checkout</div>
                        </div>
                        <div class="oc-step">
                            <div class="oc-step-number">03</div>
                            <div class="oc-step-title">Order Complete</div>
                        </div>
                    </div>
                    <div class="text-center">
                        <div class="oc-check">
                            <i class="icon-check"></i>
                        </div>
                        @php 
                            $order = $order ?? null;
                            $orderLabel = $order->order_no ?? ('#' . ($order->id ?? ''));
                        @endphp

                        <h2 class="mb-3">Way to go! Your order is confirmed.</h2>
                        @if($order)
                            <p class="text-muted mb-2">Order: <strong>{{ $orderLabel }}</strong></p>
                            <p class="text-muted mb-4">Amount: <strong>{{ strtoupper($order->currency) }} {{ number_format((float)$order->amount, 2) }}</strong></p>
                        @else
                            <p class="text-muted mb-4">Your order has been placed successfully.</p>
                        @endif
                        <div class="oc-actions d-flex flex-wrap justify-content-center gap-3">
                            <a href="{{ route('home') }}" class="btn btn-primary">Home</a>
                            <a href="{{ route('products.index') }}" class="btn btn-outline-primary"><i class="icon-shopping-cart"></i> Continue Shopping</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
