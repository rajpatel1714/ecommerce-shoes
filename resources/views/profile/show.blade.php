@extends('layouts.app')

@section('content')
<div class="breadcrumbs">
    <div class="container">
        <div class="row">
            <div class="col">
                <p class="bread"><span><a href="{{ route('home') }}">Home</a></span> / <span>Profile</span></p>
            </div>
        </div>
    </div>
</div>

<div class="colorlib-product">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-4">
                        @auth
                            @php
                                $profileUser = auth()->user();
                            @endphp
                            <h3 class="mb-3">My Profile</h3>
                            <div class="mb-3">
                                <div class="text-muted">Name</div>
                                <div class="font-weight-bold">{{ $profileUser->name }}</div>
                            </div>
                            <div class="mb-3">
                                <div class="text-muted">Email</div>
                                <div class="font-weight-bold">{{ $profileUser->email }}</div>
                            </div>
                            <div class="d-flex flex-wrap gap-2 mt-4">
                                <a href="{{ route('profile.edit') }}" class="btn btn-primary">Edit Profile</a>
                                <form method="POST" action="{{ route('logout') }}" class="ml-2">
                                    @csrf
                                    <button type="submit" class="btn btn-outline-danger">Logout</button>
                                </form>
                            </div>
                        @else
                            <h3 class="mb-2">Welcome</h3>
                            <p class="text-muted mb-4">Please log in or create an account to see your profile.</p>
                            <div class="d-flex flex-wrap gap-2">
                                <a href="{{ route('login') }}" class="btn btn-primary">Login</a>
                                <a href="{{ route('register') }}" class="btn btn-outline-secondary ml-2">Register</a>
                            </div>
                        @endauth
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
