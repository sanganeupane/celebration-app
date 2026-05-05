@php
    use Illuminate\Support\Facades\Auth;
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - Love Admin Panel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">

    <!-- Love Theme CSS -->
    <link rel="stylesheet" href="{{ asset('css/love-theme.css') }}">

    @yield('styles')
</head>
<body>
    @auth('admin')
    <div class="admin-layout">
        <!-- Sidebar -->
        <nav class="sidebar">
            <div class="sidebar-header">
                <h5><i class="bi bi-heart-fill"></i> Love Admin</h5>
            </div>
            <ul class="nav flex-column mt-3">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}" data-bs-toggle="tooltip" data-bs-placement="right" title="Dashboard">
                        <i class="bi bi-house-heart-fill"></i> Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('admin.profile') ? 'active' : '' }}" href="{{ route('admin.profile') }}" data-bs-toggle="tooltip" data-bs-placement="right" title="My Profile">
                        <i class="bi bi-person-heart"></i> Profile
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('admin.list', 'admin.create', 'admin.edit') ? 'active' : '' }}" href="{{ route('admin.list') }}" data-bs-toggle="tooltip" data-bs-placement="right" title="Manage Admins">
                        <i class="bi bi-people-fill"></i> Manage Admins
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('order.*') ? 'active' : '' }}" href="{{ route('order.index') }}" data-bs-toggle="tooltip" data-bs-placement="right" title="Celebration Orders">
                        <i class="bi bi-cart-check-fill"></i> Orders
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('celebration.*') ? 'active' : '' }}" href="{{ route('celebration.index') }}" data-bs-toggle="tooltip" data-bs-placement="right" title="Manage Celebrations">
                        <i class="bi bi-heart-pulse-fill"></i> Celebrations
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('home') }}" data-bs-toggle="tooltip" data-bs-placement="right" title="Home Page">
                        <i class="bi bi-house-fill"></i> Home
                    </a>
                </li>
                <li class="nav-item mt-3">
                    <form method="POST" action="{{ route('admin.logout') }}" class="form-inline-display">
                        @csrf
                        <button type="submit" class="nav-link w-100 text-start border-0 bg-transparent" data-bs-toggle="tooltip" data-bs-placement="right" title="Logout">
                            <i class="bi bi-box-arrow-right"></i> Logout
                        </button>
                    </form>
                </li>
            </ul>
        </nav>

        <!-- Main Content -->
        <div class="main-content">
            <!-- Topbar -->
            <div class="topbar">
                <div class="topbar-content">
                    <div>
                        <h5 class="mb-0 sparkle">@yield('page_title', 'Dashboard')</h5>
                        <small class="text-muted">Welcome to your Love-themed Admin Panel 💕</small>
                    </div>
                    <div class="user-profile" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Click to view profile">
                        @php
                            $admin = Auth::guard('admin')->user();
                        @endphp
                        @if ($admin->image && Storage::disk('public')->exists($admin->image))
                            <img src="{{ asset('storage/' . $admin->image) }}" alt="{{ $admin->name }}" class="user-avatar">
                        @else
                            <div class="user-avatar">
                                {{ strtoupper(substr($admin->name, 0, 1)) }}
                            </div>
                        @endif
                        <div>
                            <div class="fw-bold">{{ $admin->name }}</div>
                            <small class="text-muted">{{ $admin->email }}</small>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Page Content -->
            <div class="container-fluid p-4">
                @if ($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show glow-effect" role="alert">
                        <strong><i class="bi bi-heartbreak-fill"></i> Oops!</strong> Please fix the following errors:
                        <ul class="mb-0 mt-2">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show glow-effect" role="alert">
                        <i class="bi bi-heart-fill"></i> {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @if (session('error'))
                    <div class="alert alert-danger alert-dismissible fade show glow-effect" role="alert">
                        <i class="bi bi-exclamation-triangle-fill"></i> {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @yield('content')
            </div>
        </div>
    </div>
    @else
        @yield('content')
    @endauth

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Love Theme JS -->
    <script src="{{ asset('js/love-theme.js') }}"></script>

    @yield('scripts')
</body>
</html>
