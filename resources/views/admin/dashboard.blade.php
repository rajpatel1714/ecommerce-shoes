@extends('admin.layouts.admin')

@section('content')
<!-- BOF Breadcrumb -->
<div class="row">
    <div class="col">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><i class="ti-home"></i> Dashboard</li>
        </ol>
    </div>
</div>
<!-- EOF Breadcrumb -->

<!-- BOF MAIN-BODY -->
<div class="row">
    <!-- Products Stats -->
    <div class="col-md-3">
        <a href="{{ route('admin.products.index') }}" class="text-decoration-none">
            <div class="card mb-3 shadow-sm h-100 border-primary">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <div class="text-uppercase text-muted small font-weight-bold">Products</div>
                            <div class="text-2xl font-weight-bold text-white">{{ $stats['products_count'] }}</div>
                        </div>
                        <div class="text-primary"><i class="ti-package fa-3x"></i></div>
                    </div>
                </div>
            </div>
        </a>
    </div>

    <!-- Users Stats -->
    <div class="col-md-3">
        <a href="{{ route('admin.users.index') }}" class="text-decoration-none">
            <div class="card mb-3 shadow-sm h-100 border-success">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <div class="text-uppercase text-muted small font-weight-bold">Users</div>
                            <div class="text-2xl font-weight-bold text-white">{{ $stats['users_count'] }}</div>
                        </div>
                        <div class="text-success"><i class="ti-user fa-3x"></i></div>
                    </div>
                </div>
            </div>
        </a>
    </div>

    <!-- Brands Stats -->
    <div class="col-md-3">
        <a href="{{ route('admin.brands.index') }}" class="text-decoration-none">
            <div class="card mb-3 shadow-sm h-100 border-info">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <div class="text-uppercase text-muted small font-weight-bold">Brands</div>
                            <div class="text-2xl font-weight-bold text-white">{{ $stats['brands_count'] }}</div>
                        </div>
                        <div class="text-info"><i class="ti-tag fa-3x"></i></div>
                    </div>
                </div>
            </div>
        </a>
    </div>

    <!-- Categories Stats -->
    <div class="col-md-3">
        <a href="{{ route('admin.categories.index') }}" class="text-decoration-none">
            <div class="card mb-3 shadow-sm h-100 border-warning">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <div class="text-uppercase text-muted small font-weight-bold">Categories</div>
                            <div class="text-2xl font-weight-bold text-white">{{ $stats['categories_count'] }}</div>
                        </div>
                        <div class="text-warning"><i class="ti-list fa-3x"></i></div>
                    </div>
                </div>
            </div>
        </a>
    </div>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="card mb-3">
            <div class="card-header">
                <div class="caption uppercase">
                    <i class="ti-panel"></i> System Overview
                </div>
            </div>
            <div class="card-body">
                <p>Welcome to the siQtheme admin panel. This dashboard provides a quick overview of your store's performance and inventory status.</p>
                <div class="progress mb-3" style="height: 10px;">
                    <div class="progress-bar bg-primary" role="progressbar" style="width: 75%" aria-valuenow="75" aria-valuemin="0" aria-valuemax="100"></div>
                </div>
                <div class="progress mb-3" style="height: 10px;">
                    <div class="progress-bar bg-success" role="progressbar" style="width: 50%" aria-valuenow="50" aria-valuemin="0" aria-valuemax="100"></div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card mb-3">
            <div class="card-header">
                <div class="caption uppercase">
                    <i class="ti-briefcase"></i> Quick Actions
                </div>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-6">
                        <a href="{{ route('admin.products.create') }}" class="btn btn-block btn-outline-primary mb-2"><i class="ti-plus"></i> New Product</a>
                    </div>
                    <div class="col-6">
                        <a href="{{ route('admin.orders.index') }}" class="btn btn-block btn-outline-success mb-2"><i class="ti-shopping-cart"></i> View Orders</a>
                    </div>
                    <div class="col-6">
                        <a href="{{ route('admin.users.index') }}" class="btn btn-block btn-outline-info mb-2"><i class="ti-user"></i> Manage Users</a>
                    </div>
                    <div class="col-6">
                        <a href="{{ route('admin.profile') }}" class="btn btn-block btn-outline-warning mb-2"><i class="ti-settings"></i> Admin Profile</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- EOF MAIN-BODY -->
@endsection
