@extends('admin.layouts.admin')

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow-lg border-0">
                <div class="card-header bg-carolina text-white py-3">
                    <h4 class="card-title mb-0"><i class="ti-user mr-2"></i>Admin Profile</h4>
                </div>
                <div class="card-body p-4">
                    <div class="text-center mb-4">
                        <div class="avatar-circle mb-3 mx-auto">
                            <span class="initials">{{ strtoupper(substr($user->name ?? 'A', 0, 1)) }}</span>
                        </div>
                        <h3 class="mb-1 text-white">{{ $user->name ?? 'Admin' }}</h3>
                        <p class="text-muted small">Administrator Account</p>
                    </div>

                    <div class="profile-info mt-4">
                        <div class="info-item mb-3 p-3 rounded bg-dark-light">
                            <label class="text-muted small text-uppercase mb-1 d-block">Full Name</label>
                            <div class="font-weight-bold">{{ $user->name ?? 'Not Set' }}</div>
                        </div>

                        <div class="info-item mb-3 p-3 rounded bg-dark-light">
                            <label class="text-muted small text-uppercase mb-1 d-block">Email Address</label>
                            <div class="font-weight-bold">{{ $user->email ?? 'Not Set' }}</div>
                        </div>

                        <div class="info-item mb-4 p-3 rounded bg-dark-light">
                            <label class="text-muted small text-uppercase mb-1 d-block">Account Role</label>
                            <div class="font-weight-bold">
                                <span class="badge badge-success">Administrator</span>
                            </div>
                        </div>
                    </div>

                    <div class="actions mt-4 text-center">
                        <form method="POST" action="{{ route('admin.logout') }}">
                            @csrf
                            <button type="submit" class="btn btn-danger btn-block py-2">
                                <i class="ti-power-off mr-2"></i>Logout Account
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .bg-carolina {
        background-color: #007bff;
    }
    .bg-dark-light {
        background-color: rgba(255, 255, 255, 0.05);
    }
    .avatar-circle {
        width: 80px;
        height: 80px;
        background-color: #007bff;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .avatar-circle .initials {
        font-size: 32px;
        font-weight: bold;
        color: white;
    }
    .card {
        background-color: #2b2b2b;
        color: #fff;
    }
    .text-muted {
        color: #adb5bd !important;
    }
</style>
@endsection