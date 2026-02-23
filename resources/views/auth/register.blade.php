@extends('layouts.app')

@section('content')
<div class="breadcrumbs">
    <div class="container">
        <div class="row">
            <div class="col">
                <p class="bread"><span><a href="{{ route('home') }}">Home</a></span> / <span>Register</span></p>
            </div>
        </div>
    </div>
</div>

<section class="colorlib-product">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="row no-gutters bg-white shadow-lg rounded overflow-hidden">
                    <div class="col-md-6 d-none d-md-flex align-items-stretch" style="background: linear-gradient(135deg, #ffb36b 0%, #ff5e62 100%);">
                        <div class="p-5 text-white w-100 d-flex flex-column justify-content-between">
                            <div>
                                <h2 class="mb-3">Create Your Account</h2>
                                <p class="mb-0">Get access to exclusive drops, faster checkout, and order tracking.</p>
                            </div>
                            <div>
                                <p class="small mb-2">Already a member?</p>
                                <a href="{{ route('login') }}" class="btn btn-outline-light btn-sm">Sign in</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="p-4 p-md-5">
                            <h3 class="mb-3">User Register</h3>
                            <p class="text-muted mb-4">It only takes a minute to join.</p>

                            <form method="POST" action="{{ route('register') }}">
                                @csrf

                                <div class="form-group">
                                    <label for="name">Name</label>
                                    <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" required autofocus>
                                    @error('name')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label for="email">Email Address</label>
                                    <input type="email" name="email" id="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}" required autocomplete="username">
                                    @error('email')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label for="password">Password</label>
                                    <input type="password" name="password" id="password" class="form-control @error('password') is-invalid @enderror" required autocomplete="new-password">
                                    @error('password')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label for="password_confirmation">Confirm Password</label>
                                    <input type="password" name="password_confirmation" id="password_confirmation" class="form-control @error('password_confirmation') is-invalid @enderror" required autocomplete="new-password">
                                    @error('password_confirmation')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>

                                <div class="form-group mt-4">
                                    <button type="submit" class="btn btn-primary btn-block">
                                        {{ __('Register') }}
                                    </button>
                                </div>

                                <div class="text-center mt-3 d-md-none">
                                    <p class="mb-0">Already registered? <a href="{{ route('login') }}" class="text-primary">Sign in</a></p>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
