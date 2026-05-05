@extends('admin.layout')

@section('title', 'Love Dashboard')
@section('page_title', '💕 Love Dashboard')

@section('content')
<!-- Welcome Hero Section -->
<div class="row mb-5">
    <div class="col-12">
        <div class="card hero-card">
            <div class="hero-icon">💕</div>
            <div class="card-body text-center py-5">
                <h1 class="display-4 fw-bold mb-3 hero-title">
                    Welcome back, {{ $admin->name }}! 💕
                </h1>
                <p class="lead mb-4 hero-subtitle">
                    Your Love-themed Admin Panel is ready to spread some magic ✨
                </p>
                <button class="btn-love btn-lg" onclick="LoveTheme.createConfetti()">
                    <i class="bi bi-stars"></i> Spread Love & Magic
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Statistics Cards Row -->
<div class="row g-4 mb-5">
    <div class="col-md-3">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <p class="stat-label mb-2">
                        <i class="bi bi-people-fill icon-love-pink"></i> Total Admins
                    </p>
                    <h2 class="stat-value mb-0">{{ $adminCount }}</h2>
                    <small class="text-muted">Registered users</small>
                </div>
                <div class="stat-icon-container stat-icon-pink">
                    <i class="bi bi-people-fill stat-icon-large icon-love-pink"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <p class="stat-label mb-2">
                        <i class="bi bi-heart-fill icon-love-rose"></i> Active Admins
                    </p>
                    <h2 class="stat-value mb-0">{{ $activeAdmins }}</h2>
                    <small class="text-muted">Currently active</small>
                </div>
                <div class="stat-icon-container stat-icon-rose">
                    <i class="bi bi-heart-fill stat-icon-large icon-love-rose"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <p class="stat-label mb-2">
                        <i class="bi bi-heartbreak-fill icon-love-purple"></i> Inactive Admins
                    </p>
                    <h2 class="stat-value mb-0">{{ $inactiveAdmins }}</h2>
                    <small class="text-muted">Temporarily away</small>
                </div>
                <div class="stat-icon-container stat-icon-purple">
                    <i class="bi bi-heartbreak-fill stat-icon-large icon-love-purple"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <p class="stat-label mb-2">
                        <i class="bi bi-calendar-heart-fill icon-love-teal"></i> Today's Date
                    </p>
                    <h2 class="stat-value mb-0">{{ now()->format('M d') }}</h2>
                    <small class="text-muted">{{ now()->format('Y') }}</small>
                </div>
                <div class="stat-icon-container stat-icon-blue">
                    <i class="bi bi-calendar-heart-fill stat-icon-large icon-love-teal"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Quick Actions Section -->
<div class="row g-4 mb-5">
    <div class="col-md-6">
        <div class="card h-100">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="bi bi-magic icon-love-pink"></i> Quick Actions
                </h5>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-6">
                        <a href="{{ route('admin.profile') }}" class="btn btn-love w-100" data-bs-toggle="tooltip" title="Update your profile">
                            <i class="bi bi-person-heart"></i><br>
                            <small>My Profile</small>
                        </a>
                    </div>
                    <div class="col-6">
                        <a href="{{ route('admin.list') }}" class="btn btn-love w-100" data-bs-toggle="tooltip" title="Manage all admins">
                            <i class="bi bi-people-fill"></i><br>
                            <small>Manage Admins</small>
                        </a>
                    </div>
                    <div class="col-6">
                        <a href="{{ route('admin.create') }}" class="btn btn-love w-100" data-bs-toggle="tooltip" title="Add new admin">
                            <i class="bi bi-person-plus-fill"></i><br>
                            <small>Add Admin</small>
                        </a>
                    </div>
                    <div class="col-6">
                        <a href="{{ route('home') }}" class="btn btn-love w-100" data-bs-toggle="tooltip" title="Visit home page">
                            <i class="bi bi-house-heart-fill"></i><br>
                            <small>Home Page</small>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card h-100">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="bi bi-info-circle-fill icon-love-blue"></i> System Status
                </h5>
            </div>
            <div class="card-body">
                <div class="alert alert-success glow-effect mb-3">
                    <i class="bi bi-check-circle-fill"></i>
                    <strong>All Systems Operational!</strong><br>
                    Your Love-themed Admin Panel is running perfectly 💕
                </div>

                <div class="row text-center g-3">
                    <div class="col-4">
                        <div class="status-card status-card-database">
                            <i class="bi bi-database-fill"></i>
                            <p class="mb-0 mt-2 small">Database</p>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="status-card status-card-server">
                            <i class="bi bi-server"></i>
                            <p class="mb-0 mt-2 small">Server</p>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="status-card status-card-security">
                            <i class="bi bi-shield-check"></i>
                            <p class="mb-0 mt-2 small">Security</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Recent Activity & Tips -->
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="bi bi-lightbulb-fill icon-love-teal"></i> Love Tips & Features
                </h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <h6 class="text-success mb-3">✨ Premium Features</h6>
                        <ul class="list-unstyled">
                            <li class="mb-2"><i class="bi bi-heart-fill text-danger"></i> Love-themed animations & effects</li>
                            <li class="mb-2"><i class="bi bi-palette-fill text-primary"></i> Dynamic gradient backgrounds</li>
                            <li class="mb-2"><i class="bi bi-stars text-warning"></i> Interactive sparkle effects</li>
                            <li class="mb-2"><i class="bi bi-mouse text-info"></i> Hover animations on all elements</li>
                        </ul>
                    </div>
                    <div class="col-md-6">
                        <h6 class="text-success mb-3">🎯 Quick Tips</h6>
                        <ul class="list-unstyled">
                            <li class="mb-2"><i class="bi bi-upload text-primary"></i> Upload profile pictures in your profile</li>
                            <li class="mb-2"><i class="bi bi-people text-success"></i> Manage admin accounts easily</li>
                            <li class="mb-2"><i class="bi bi-house text-info"></i> Visit the beautiful home page</li>
                            <li class="mb-2"><i class="bi bi-magic text-warning"></i> Click buttons to see love effects!</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Add welcome animation
    setTimeout(() => {
        LoveTheme.showNotification('Welcome to your Love-themed Dashboard! Spread some magic ✨', 'info');
    }, 1500);

    // Add click effects to stat cards
    document.querySelectorAll('.stat-card').forEach(card => {
        card.addEventListener('click', function() {
            LoveTheme.addPulse(this);
        });
    });
});
</script>
@endsection

        <hr>

        <div class="row">
            <div class="col-md-6">
                <h6 class="text-success">Account Information</h6>
                <table class="table table-sm table-borderless">
                    <tr>
                        <td class="text-muted">Name:</td>
                        <td>{{ $admin->name }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted">Email:</td>
                        <td>{{ $admin->email }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted">Phone:</td>
                        <td>{{ $admin->phone ?? 'Not set' }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted">Status:</td>
                        <td>
                            @if ($admin->status)
                                <span class="badge bg-success">Active</span>
                            @else
                                <span class="badge bg-danger">Inactive</span>
                            @endif
                        </td>
                    </tr>
                </table>
            </div>
            <div class="col-md-6">
                <h6 class="text-info">System Information</h6>
                <table class="table table-sm table-borderless">
                    <tr>
                        <td class="text-muted">Member Since:</td>
                        <td>{{ $admin->created_at->format('M d, Y') }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted">Last Updated:</td>
                        <td>{{ $admin->updated_at->format('M d, Y H:i') }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted">Admin ID:</td>
                        <td>#{{ $admin->id }}</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
