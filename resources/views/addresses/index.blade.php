@extends('layouts.app')

@section('content')
<div class="breadcrumbs">
    <div class="container">
        <div class="row">
            <div class="col">
                <p class="bread"><span><a href="{{ route('home') }}">Home</a></span> / <span>My Addresses</span></p>
            </div>
        </div>
    </div>
</div>

<div class="colorlib-product">
    <style>
        .address-wrap {
            max-width: 1200px;
        }
        .address-pane {
            min-height: 620px;
            display: flex;
            flex-direction: column;
            border-radius: 28px;
            box-shadow: 0 18px 40px rgba(18, 38, 63, 0.08);
            background: #dbe9ff;
            border: 1px solid #eef2f7;
            padding: 28px;
        }
        .address-pane .address-scroll {
            flex: 1;
        }
        .address-card {
            border: 1px solid #eef2f7;
            border-radius: 22px;
            background: #e6f0ff;
            box-shadow: 0 8px 22px rgba(18, 38, 63, 0.06);
        }
        .address-card h5 {
            font-size: 16px;
            margin-bottom: 6px;
        }
        .address-actions .btn {
            min-width: 72px;
            border-radius: 12px;
        }
        .address-pane .form-control,
        .address-pane select.form-control,
        .address-pane input.form-control {
            color: #000000;
        }
    </style>
    <div class="container address-wrap">
        <div class="row align-items-stretch">
            <div class="col-lg-8 mb-4 d-flex">
                <div class="address-pane w-100">
                    <h2>Add Address</h2>
                    <form method="post" action="{{ route('addresses.store') }}" class="colorlib-form">
                        @csrf
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="state">State</label>
                                    <select id="state" name="state" class="form-control" required>
                                        <option value="">Select state</option>
                                        <option>Andhra Pradesh</option>
                                        <option>Arunachal Pradesh</option>
                                        <option>Assam</option>
                                        <option>Bihar</option>
                                        <option>Chhattisgarh</option>
                                        <option>Goa</option>
                                        <option>Gujarat</option>
                                        <option>Haryana</option>
                                        <option>Himachal Pradesh</option>
                                        <option>Jharkhand</option>
                                        <option>Karnataka</option>
                                        <option>Kerala</option>
                                        <option>Madhya Pradesh</option>
                                        <option>Maharashtra</option>
                                        <option>Manipur</option>
                                        <option>Meghalaya</option>
                                        <option>Mizoram</option>
                                        <option>Nagaland</option>
                                        <option>Odisha</option>
                                        <option>Punjab</option>
                                        <option>Rajasthan</option>
                                        <option>Sikkim</option>
                                        <option>Tamil Nadu</option>
                                        <option>Telangana</option>
                                        <option>Tripura</option>
                                        <option>Uttar Pradesh</option>
                                        <option>Uttarakhand</option>
                                        <option>West Bengal</option>
                                        <option>Delhi</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="full_name">Full Name</label>
                                    <input type="text" id="full_name" name="full_name" class="form-control" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="phone">Phone</label>
                                    <input type="text" id="phone" name="phone" class="form-control" required>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="address">Address</label>
                                    <input type="text" id="address" name="address" class="form-control" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="city">City</label>
                                    <input type="text" id="city" name="city" class="form-control" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="zip">Zip/Postal</label>
                                    <input type="text" id="zip" name="zip" class="form-control" required>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label>
                                        <input type="checkbox" name="is_default" value="1">
                                        Set as default
                                    </label>
                                </div>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-primary">Save Address</button>
                    </form>
                </div>
            </div>

            <div class="col-lg-4 d-flex">
                <div class="address-pane w-100">
                    <h2>Saved Addresses</h2>
                    <div class="address-scroll">
                        <div class="row">
                            @forelse($addresses as $address)
                                        <div class="col-12 mb-3">
                                            <div class="address-card p-3 h-100">
                                                <div>
                                                    <h5 class="mb-1">
                                                        Address
                                                        @if($address->is_default)
                                                            <span class="badge badge-success ml-2">Default</span>
                                                        @endif
                                                    </h5>
                                                    <div class="mt-2">{{ $address->full_name }} ({{ $address->phone }})</div>
                                                    <div>{{ $address->address }}, {{ $address->state }}, {{ $address->city }} {{ $address->zip }}</div>
                                                </div>
                                                <div class="mt-3 address-actions">
                                                <div class="row g-2">
                                                    <div class="col-6">
                                                        <a href="{{ route('addresses.show', $address) }}" class="btn btn-outline-dark btn-sm w-100">View</a>
                                                    </div>
                                                    <div class="col-6">
                                                        <a href="{{ route('addresses.edit', $address) }}" class="btn btn-outline-primary btn-sm w-100">Edit</a>
                                                    </div>
                                                    <div class="col-6">
                                                        <form method="post" action="{{ route('addresses.default', $address) }}">
                                                            @csrf
                                                            @method('PATCH')
                                                            <button type="submit" class="btn btn-outline-success btn-sm w-100">Default</button>
                                                        </form>
                                                    </div>
                                                    <div class="col-6">
                                                        <form method="post" action="{{ route('addresses.destroy', $address) }}">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="btn btn-outline-danger btn-sm w-100">Remove</button>
                                                        </form>
                                                    </div>
                                                </div>
                                                </div>
                                            </div>
                                        </div>
                                    @empty
                                <div class="col-12 text-muted">No saved addresses yet.</div>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection




