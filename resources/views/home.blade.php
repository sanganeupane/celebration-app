@extends('admin.layout')

@section('title', 'Home')

@section('content')
<div class="container-fluid py-4">
    <!-- Welcome Hero Section -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="hero-section" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border-radius: 15px; padding: 3rem; color: white; position: relative; overflow: hidden;">
                <div style="position: absolute; top: 20px; right: 30px; font-size: 4rem; opacity: 0.1;">🎉</div>
                <h1 class="display-4 fw-bold mb-3">Welcome to Celebration App</h1>
                <p class="lead mb-0">Your personal celebration management platform</p>
            </div>
        </div>
    </div>

    <!-- Quick Stats Row -->
    <div class="row g-4 mb-4">
        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100" style="border-left: 4px solid #667eea;">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="text-muted mb-1">Total Admins</p>
                            <h3 class="fw-bold mb-0">{{ $adminCount ?? 0 }}</h3>
                        </div>
                        <div style="background: #e7f5ff; padding: 12px; border-radius: 10px;">
                            <i class="bi bi-people-fill" style="font-size: 1.5rem; color: #667eea;"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100" style="border-left: 4px solid #764ba2;">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="text-muted mb-1">Active Users</p>
                            <h3 class="fw-bold mb-0">{{ $activeAdmins ?? 0 }}</h3>
                        </div>
                        <div style="background: #f3e8ff; padding: 12px; border-radius: 10px;">
                            <i class="bi bi-person-check-fill" style="font-size: 1.5rem; color: #764ba2;"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100" style="border-left: 4px solid #f093fb;">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="text-muted mb-1">Inactive Users</p>
                            <h3 class="fw-bold mb-0">{{ $inactiveAdmins ?? 0 }}</h3>
                        </div>
                        <div style="background: #fde8ff; padding: 12px; border-radius: 10px;">
                            <i class="bi bi-person-x-fill" style="font-size: 1.5rem; color: #f093fb;"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100" style="border-left: 4px solid #4facfe;">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="text-muted mb-1">System Status</p>
                            <h3 class="fw-bold mb-0" style="color: #4facfe;">
                                <i class="bi bi-check-circle-fill"></i> Active
                            </h3>
                        </div>
                        <div style="background: #e0f2ff; padding: 12px; border-radius: 10px;">
                            <i class="bi bi-gear-fill" style="font-size: 1.5rem; color: #4facfe;"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Features Section -->
    <div class="row g-4 mb-4">
        <div class="col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white border-0 pt-4 pb-0 px-4">
                    <h5 class="mb-0 fw-bold">
                        <i class="bi bi-people-fill" style="color: #667eea;"></i> Admin Management
                    </h5>
                </div>
                <div class="card-body">
                    <p class="text-muted mb-3">Manage all administrators in the system. Create, edit, and manage admin accounts with ease.</p>
                    <a href="{{ route('admin.list') }}" class="btn btn-primary btn-sm" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border: none;">
                        <i class="bi bi-arrow-right"></i> View All Admins
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white border-0 pt-4 pb-0 px-4">
                    <h5 class="mb-0 fw-bold">
                        <i class="bi bi-person-plus-fill" style="color: #f093fb;"></i> Create New Admin
                    </h5>
                </div>
                <div class="card-body">
                    <p class="text-muted mb-3">Add new administrators to your celebration app. They can manage events, registrations, and more.</p>
                    <a href="{{ route('admin.create') }}" class="btn btn-success btn-sm" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); border: none;">
                        <i class="bi bi-plus-circle"></i> Create Admin
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Activity Section -->
    <div class="row">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0 pt-4 pb-0 px-4">
                    <h5 class="mb-0 fw-bold">
                        <i class="bi bi-clock-history" style="color: #4facfe;"></i> Quick Links
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-3">
                            <div class="quick-link-card" style="background: #e7f5ff; padding: 1.5rem; border-radius: 10px; text-align: center; cursor: pointer; transition: all 0.3s ease;" onmouseover="this.style.transform='translateY(-5px)'" onmouseout="this.style.transform='translateY(0)'">
                                <i class="bi bi-list-check" style="font-size: 2rem; color: #667eea;"></i>
                                <h6 class="mt-2 mb-0">Manage Admins</h6>
                                <small class="text-muted">View & edit all admins</small>
                                <a href="{{ route('admin.list') }}" class="stretched-link"></a>
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="quick-link-card" style="background: #f3e8ff; padding: 1.5rem; border-radius: 10px; text-align: center; cursor: pointer; transition: all 0.3s ease;" onmouseover="this.style.transform='translateY(-5px)'" onmouseout="this.style.transform='translateY(0)'">
                                <i class="bi bi-person-circle" style="font-size: 2rem; color: #764ba2;"></i>
                                <h6 class="mt-2 mb-0">My Profile</h6>
                                <small class="text-muted">Update your information</small>
                                <a href="{{ route('admin.profile') }}" class="stretched-link"></a>
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="quick-link-card" style="background: #fde8ff; padding: 1.5rem; border-radius: 10px; text-align: center; cursor: pointer; transition: all 0.3s ease;" onmouseover="this.style.transform='translateY(-5px)'" onmouseout="this.style.transform='translateY(0)'">
                                <i class="bi bi-person-plus" style="font-size: 2rem; color: #f093fb;"></i>
                                <h6 class="mt-2 mb-0">Create Admin</h6>
                                <small class="text-muted">Add new administrator</small>
                                <a href="{{ route('admin.create') }}" class="stretched-link"></a>
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="quick-link-card" style="background: #e0f2ff; padding: 1.5rem; border-radius: 10px; text-align: center; cursor: pointer; transition: all 0.3s ease;" onmouseover="this.style.transform='translateY(-5px)'" onmouseout="this.style.transform='translateY(0)'">
                                <i class="bi bi-box-arrow-right" style="font-size: 2rem; color: #4facfe;"></i>
                                <h6 class="mt-2 mb-0">Logout</h6>
                                <small class="text-muted">End your session</small>
                                <a href="{{ route('admin.logout') }}" class="stretched-link"></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Info Section -->
    <div class="row mt-4">
        <div class="col-12">
            <div style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border-radius: 15px; padding: 2rem; color: white;">
                <div class="row align-items-center">
                    <div class="col-md-8">
                        <h5 class="mb-2">✨ Celebration App Admin Panel</h5>
                        <p class="mb-0">Welcome to the administrative dashboard. Here you can manage all aspects of the celebration application. All actions are logged and monitored for security.</p>
                    </div>
                    <div class="col-md-4 text-end">
                        <p class="mb-1"><strong>Version:</strong> 1.0</p>
                        <p class="mb-0"><strong>Status:</strong> Active</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .hero-section {
        box-shadow: 0 10px 30px rgba(102, 126, 234, 0.2);
    }

    .quick-link-card {
        position: relative;
        overflow: hidden;
    }

    .quick-link-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
        transition: left 0.5s;
    }

    .quick-link-card:hover::before {
        left: 100%;
    }
</style>
@endsection
