<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1" />
    <meta content='width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0' name='viewport' />
    <meta name="viewport" content="width=device-width" />

    <title>Admin Dashboard - siQtheme</title>

    <link href="{{ asset('admin_assets/css/siqtheme.css') }}" rel="stylesheet">
    <link rel="apple-touch-icon" sizes="76x76" href="{{ asset('admin_assets/img/apple-icon.png') }}">
    <link rel="icon" type="image/png" sizes="96x96" href="{{ asset('admin_assets/img/favicon.png') }}">

    <style>
        /* Design Fixes */
        html, body {
            height: 100%;
            overflow: hidden;
        }
        .grid-wrapper {
            height: 100%;
        }
        .main {
            height: calc(100vh - 60px);
            overflow-y: auto;
            display: flex;
            flex-direction: column;
        }
        .main-content {
            flex: 1;
            padding: 20px;
        }
        .footer {
            background: rgba(0,0,0,0.2);
            padding: 15px 0;
            border-top: 1px solid rgba(255,255,255,0.05);
        }
        .breadcrumb {
            background: transparent;
            padding-left: 0;
        }
        .admin-table-wrap {
            min-height: 420px;
        }
        .admin-action-group {
            display: inline-flex;
            align-items: center;
            gap: 10px;
        }
        .admin-action-btn {
            width: 38px;
            height: 38px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
            border-radius: 8px;
        }
        .notifications-dropdown {
            min-width: 280px;
            max-width: 360px;
        }
        .notifications-dropdown .dropdown-item {
            white-space: normal;
        }
        .notifications-dropdown .notification-title {
            font-weight: 600;
        }
        .notifications-dropdown .notification-meta {
            font-size: 12px;
        }
    </style>
</head>

<body class="theme-dark">
    <div class="grid-wrapper sidebar-bg bg1">

        <!-- BOF HEADER -->
        <div class="header">
            <div class="header-bar">
                <div class="brand">
                    <a href="{{ route('admin.dashboard') }}" class="logo"><span class="text-carolina">SHOES</span>ADMIN</a>
                    <a href="{{ route('admin.dashboard') }}" class="logo-sm text-carolina" style="display: none;">SA</a>
                </div>
                <div class="btn-toggle">
                    <a href="javascript:;" class="slide-sidebar-btn"><i class="ti-menu"></i></a>
                </div>
                <div class="navigation d-flex">

                    <!-- BOF Header Search -->
                    <div class="navbar-search" role="search">
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <div class="input-group-text"><i class="ti-search"></i></div>
                            </div>
                            <input type="text" placeholder="Search for keywords" class="form-control" name="top-search" id="top-search">
                        </div>
                    </div>
                    <!-- EOF Header Search -->

                    <!-- BOF Header Nav -->
                    <div class="navbar-menu d-flex ml-auto">
                        @php
                            $adminNotifications = [];
                            if (auth('admin')->check()) {
                                $adminNotifications = auth('admin')->user()
                                    ->unreadNotifications()
                                    ->latest()
                                    ->take(10)
                                    ->get();
                            }
                            $adminNotificationCount = is_countable($adminNotifications) ? count($adminNotifications) : 0;
                        @endphp
                        <div class="menu-item">
                            <a href="#"
                               class="btn"
                               id="adminNotificationBell"
                               data-read-url="{{ route('admin.notifications.read-all') }}"
                               data-toggle="dropdown"
                               aria-haspopup="true"
                               aria-expanded="false">
                                <i class="ti-bell"></i>
                                @if($adminNotificationCount > 0)
                                    <span id="adminNotificationBadge" class="badge badge-pill badge-danger">{{ $adminNotificationCount }}</span>
                                @endif
                            </a>
                            <div class="dropdown-menu dropdown-menu-right notifications-dropdown">
                                <h6 class="dropdown-header">Notifications</h6>
                                @forelse($adminNotifications as $notification)
                                    @php
                                        $item = is_object($notification) && isset($notification->data)
                                            ? (array) $notification->data
                                            : (is_array($notification) ? $notification : ['title' => (string) $notification]);
                                        $title = $item['title'] ?? 'Notification';
                                        $meta = $item['message'] ?? ($item['time'] ?? null);
                                        $url = $item['url'] ?? null;
                                    @endphp
                                    @if($url)
                                        <a class="dropdown-item" href="{{ $url }}">
                                            <div class="notification-title">{{ $title }}</div>
                                            @if($meta)
                                                <div class="notification-meta text-muted">{{ $meta }}</div>
                                            @endif
                                        </a>
                                    @else
                                        <div class="dropdown-item">
                                            <div class="notification-title">{{ $title }}</div>
                                            @if($meta)
                                                <div class="notification-meta text-muted">{{ $meta }}</div>
                                            @endif
                                        </div>
                                    @endif
                                @empty
                                    <div class="dropdown-item text-muted">No new notifications.</div>
                                @endforelse
                                <div class="dropdown-divider"></div>
                                <a class="dropdown-item text-carolina" href="{{ route('admin.orders.index') }}">View orders</a>
                            </div>
                        </div>
                        <div class="menu-item">
                            <a href="#" class="btn right-sidebar-toggle"><i class="ti-user"></i></a>
                        </div>
                    </div>
                    <!-- EOF Header Nav -->

                </div>
            </div>
        </div>
        <!-- EOF HEADER -->

        <!-- BOF ASIDE-LEFT -->
        <div id="sidebar" class="sidebar">
            <div class="sidebar-content">
                <!-- sidebar-menu  -->
                <div class="sidebar-menu">
                    <ul>
                        <li class="header-menu">
                            <span>General</span>
                        </li>
                        <li class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                            <a href="{{ route('admin.dashboard') }}">
                                <i class="ti-dashboard"></i>
                                <span class="menu-text">Dashboard</span>
                            </a>
                        </li>
                        <li class="header-menu">
                            <span>Management</span>
                        </li>
                        <li class="{{ request()->routeIs('admin.products.index') ? 'active' : '' }}">
                            <a href="{{ route('admin.products.index') }}">
                                <i class="ti-package"></i>
                                <span class="menu-text">Products</span>
                            </a>
                        </li>
                        <li class="{{ request()->routeIs('admin.calendar.*') ? 'active' : '' }}">
                            <a href="{{ route('admin.calendar.index') }}">
                                <i class="ti-calendar"></i>
                                <span class="menu-text">Calendar</span>
                            </a>
                        </li>
                        <li class="{{ request()->routeIs('admin.categories.index') ? 'active' : '' }}">
                            <a href="{{ route('admin.categories.index') }}">
                                <i class="ti-list"></i>
                                <span class="menu-text">Categories</span>
                            </a>
                        </li>
                        <li class="{{ request()->routeIs('admin.brands.index') ? 'active' : '' }}">
                            <a href="{{ route('admin.brands.index') }}">
                                <i class="ti-tag"></i>
                                <span class="menu-text">Brands</span>
                            </a>
                        </li>
                        <li class="{{ request()->routeIs('admin.orders.index') ? 'active' : '' }}">
                            <a href="{{ route('admin.orders.index') }}">
                                <i class="ti-shopping-cart"></i>
                                <span class="menu-text">Orders</span>
                            </a>
                        </li>
                        <li class="{{ request()->routeIs('admin.payment-status.index') ? 'active' : '' }}">
                            <a href="{{ route('admin.payment-status.index') }}">
                                <i class="ti-credit-card"></i>
                                <span class="menu-text">Payment Status</span>
                            </a>
                        </li>
                        <li class="{{ request()->routeIs('admin.users.index') ? 'active' : '' }}">
                            <a href="{{ route('admin.users.index') }}">
                                <i class="ti-user"></i>
                                <span class="menu-text">Users</span>
                            </a>
                        </li>
                        <li class="{{ request()->routeIs('admin.profile') ? 'active' : '' }}">
                            <a href="{{ route('admin.profile') }}">
                                <i class="ti-id-badge"></i>
                                <span class="menu-text">Profile</span>
                            </a>
                        </li>
                        <li class="{{ request()->routeIs('admin.chats.index') ? 'active' : '' }}">
                            <a href="{{ route('admin.chats.index') }}">
                                <i class="ti-comments"></i>
                                <span class="menu-text">Chat with Users</span>
                            </a>
                        </li>

                        <li class="header-menu">
                            <span>Settings</span>
                        </li>
                        <li>
                            <a href="{{ route('home') }}">
                                <i class="ti-home"></i>
                                <span class="menu-text">Back to Shop</span>
                            </a>
                        </li>
                    </ul>
                </div>
                <!-- sidebar-menu  -->
            </div>
        </div>
        <!-- EOF ASIDE-LEFT -->

        <!-- BOF MAIN -->
        <div class="main">
            <div class="main-content">
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                @endif

                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        {{ session('error') }}
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                @endif

                @if($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <ul class="mb-0">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                @endif

                @yield('content')
            </div>

            <!-- BOF FOOTER -->
            <div class="footer">
                <p class="text-center mb-0">Copyright © {{ date('Y') }} <span class="text-carolina">SHOES</span>ADMIN. All rights reserved.</p>
            </div>
            <!-- EOF FOOTER -->
        </div>
        <!-- EOF MAIN -->

        <!-- BOF ASIDE-RIGHT -->
        <div id="sidebar-right">
            <div class="sidebar-right-container">

                <!-- BOF TABS -->
                <ul class="nav nav-tabs">
                    <li class="nav-item">
                        <a href="#tab-1" data-toggle="tab" class="nav-link active">Profile</a>
                    </li>
                </ul>
                <!-- EOF TABS -->
                
                <!-- BOF TAB PANES -->
                <div class="tab-content">
                    <!-- BOF TAB-PANE #1 -->
                    <div id="tab-1" class="tab-pane show active">
                        <div class="pane-header">
                            <h3><i class="ti-user"></i> Admin Panel</h3>
                            <i class="fa fa-circle text-success"></i> 
                            <span class="profile-user">
                                {{ auth('admin')->user()?->name }}

                            </span>

                            <span class="float-right">
                                <a href="{{ route('admin.profile') }}" class="btn btn-link p-0 text-carolina">Profile</a>
                                <!-- <form method="POST" action="{{ route('admin.logout') }}" style="display:inline; margin-left: 10px;">
                                    @csrf
                                    <button type="submit" class="btn btn-link p-0 text-danger">Log-Out</button>
                                </form> -->
                            </span>
                        </div>
                        <div class="pane-body">
                            <p class="text-muted">
                                Logged in as: {{ auth('admin')->user()?->email }}

                            </p>
                        </div>
                    </div>
                </div>
                <!-- EOF TAB PANES -->

            </div>
        </div>
        <!-- EOF ASIDE-RIGHT -->

        <div id="overlay"></div>

    </div>
    <!-- EOF WRAPPER -->

    <script src="{{ asset('admin_assets/js/siqtheme.js') }}"></script>
    <script>
    document.addEventListener('DOMContentLoaded', function () {
        const bell = document.getElementById('adminNotificationBell');
        if (!bell) return;

        bell.addEventListener('click', function () {
            const badge = document.getElementById('adminNotificationBadge');
            if (!badge) return;

            fetch(bell.dataset.readUrl, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                }
            }).then(function () {
                badge.remove();
            }).catch(function () {
                // Keep current UI state if request fails.
            });
        });
    });
    </script>
    @stack('scripts')
</body>

</html>
