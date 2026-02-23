@extends('layouts.app')

@section('content')
<div class="breadcrumbs">
    <div class="container">
        <div class="row">
            <div class="col">
                <p class="bread"><span><a href="{{ route('home') }}">Home</a></span> / <span>Forgot Password</span></p>
            </div>
        </div>
    </div>
</div>

<div class="colorlib-product auth-page">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-7 col-lg-6">
                <div class="auth-card">
                    <div class="auth-card-header">
                        <h3>Reset Your Password</h3>
                        <p>Enter your email and we'll send you a reset link.</p>
                    </div>

                    @if (session('status') && request()->routeIs('password.request'))
                        <div class="alert alert-success">
                            {{ session('status') }}
                        </div>
                    @endif

                    <form method="POST" action="{{ route('password.email') }}">
                        @csrf

                        <div class="form-group mb-3">
                            <label for="email" class="text-muted">Email Address</label>
                            <input id="email" class="form-control auth-input" type="email" name="email" value="{{ old('email') }}" required autofocus>
                            @error('email')
                                <div class="text-danger small mt-2">{{ $message }}</div>
                            @enderror
                        </div>

                        <button type="submit" class="btn btn-primary btn-block auth-btn">Email Password Reset Link</button>
                    </form>

                    <div class="text-center mt-3">
                        <a href="{{ route('login') }}" class="auth-link">Back to Login</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    .auth-page {
        padding: 30px 0 60px;
    }
    .auth-card {
        background: #ffffff;
        border-radius: 16px;
        padding: 28px;
        box-shadow: 0 18px 40px rgba(15, 23, 42, 0.08);
        border: 1px solid #eef2f7;
    }
    .auth-card-header h3 {
        font-weight: 700;
        margin-bottom: 6px;
    }
    .auth-card-header p {
        color: #6b7280;
        margin-bottom: 20px;
    }
    .auth-input {
        height: 46px;
        border-radius: 10px;
        border: 1px solid #e5e7eb;
        padding: 10px 14px;
    }
    .auth-btn {
        height: 46px;
        border-radius: 999px;
        font-weight: 600;
    }
    .auth-link {
        color: #111827;
        font-weight: 600;
    }
</style>
@endpush
