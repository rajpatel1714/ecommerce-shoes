@extends('layouts.app')

@section('content')
<div class="breadcrumbs">
    <div class="container">
        <div class="row">
            <div class="col">
                <p class="bread"><span><a href="{{ route('home') }}">Home</a></span> / <span>Address</span></p>
            </div>
        </div>
    </div>
</div>

<div class="colorlib-product">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-7">
                <div class="cart-detail">
                    <h2>Address Details</h2>
                    <p><strong>Name:</strong> {{ $address->full_name }}</p>
                    <p><strong>Phone:</strong> {{ $address->phone }}</p>
                    <p><strong>Address:</strong> {{ $address->address }}</p>
                    <p><strong>State:</strong> {{ $address->state }}</p>
                    <p><strong>City:</strong> {{ $address->city }}</p>
                    <p><strong>Zip:</strong> {{ $address->zip }}</p>
                    <div class="mt-3">
                        <a href="{{ route('addresses.edit', $address) }}" class="btn btn-outline-primary">Edit</a>
                        <a href="{{ route('addresses.index') }}" class="btn btn-outline-dark">Back</a>
                    </div>
                </div>
           </div>
        </div>
    </div>
</div>
@endsection
