@extends('layouts.app')

@section('content')
<div class="breadcrumbs">
    <div class="container">
        <div class="row">
            <div class="col">
                <p class="bread"><span><a href="{{ route('home') }}">Home</a></span> / <span>Login</span></p>
            </div>
        </div>
    </div>
</div>

<section class="colorlib-product">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-9">
                <div class="row no-gutters bg-white shadow-lg rounded overflow-hidden">
                    <div class="col-md-5 d-none d-md-flex align-items-stretch" style="background: linear-gradient(135deg, #88c8ff 0%, #5b6bff 100%);">
                        <div class="p-5 text-white w-100 d-flex flex-column justify-content-between">
                            <div>
                                <h2 class="mb-3">Welcome Back</h2>
                                <p class="mb-0">Sign in to manage your orders, wishlist, and profile.</p>
                            </div>
                            <div>
                                <p class="small mb-2">New here?</p>
                                <a href="{{ route('register') }}" class="btn btn-outline-light btn-sm">Create an account</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-7">
                        <div class="p-4 p-md-5">
                            <h3 class="mb-3">User Login</h3>
                            <p class="text-muted mb-4">Use your email and password to continue.</p>

                            @if (session('status'))
                                <div class="alert alert-success mb-4" role="alert">
                                    {{ session('status') }}
                                </div>
                            @endif

                            <form method="POST" action="{{ route('login') }}">
                                @csrf

                                <div class="form-group">
                                    <label for="email">Email Address</label>
                                    <input type="email" name="email" id="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}" required autofocus>
                                    @error('email')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label for="password">Password</label>
                                    <input type="password" name="password" id="password" class="form-control @error('password') is-invalid @enderror" required autocomplete="current-password">
                                    @error('password')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>

                                <div class="form-group d-flex justify-content-between align-items-center">
                                    @if (Route::has('password.request'))
                                        <a href="{{ route('password.request') }}" class="text-primary small">Forgot Password?</a>
                                    @endif
                                </div>

                                <div class="form-group mt-4">
                                    <button type="submit" class="btn btn-primary btn-block">
                                        {{ __('Log in') }}
                                    </button>
                                </div>

                                {{-- OR Divider --}}
                                <div class="text-center my-3">
                                    <span class="text-muted">OR</span>
                                </div>

                                {{-- Google Login Button --}}
                                <div class="form-group">
                                <a href="{{ route('google.login') }}" class="btn btn-outline-danger btn-block">
                                    Continue with Google
                                </a>
                                </div>

                                <div class="text-center mt-3 d-md-none">
                                    <p class="mb-0">Don't have an account? <a href="{{ route('register') }}" class="text-primary">Register Here</a></p>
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
