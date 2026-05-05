@extends('admin.layout')

@php
    use Illuminate\Support\Facades\Storage;
@endphp

@section('title', 'My Love Profile')
@section('page_title', '💕 My Love Profile')

@section('content')
<div class="row">
    <div class="col-md-8 offset-md-2">
        <!-- Profile Header Card -->
        <div class="card mb-4 hero-card">
            <div class="card-body text-center py-4">
                <h2 class="mb-3 hero-title">
                    Welcome to Your Love Profile 💕
                </h2>
                <p class="text-muted mb-0">Update your information and spread some love ✨</p>
            </div>
        </div>

        <!-- Profile Information Card -->
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="bi bi-person-heart-fill icon-love-pink"></i> Profile Information
                </h5>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('admin.profile.update') }}" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <!-- Profile Picture Section -->
                    <div class="text-center mb-4">
                        @if ($admin->image && Storage::disk('public')->exists($admin->image))
                            <div class="d-inline-block position-relative">
                                <img src="{{ asset('storage/' . $admin->image) }}" alt="{{ $admin->name }}" class="profile-avatar">
                                <div class="avatar-upload-btn" onclick="document.getElementById('image').click();">
                                    <i class="bi bi-camera-fill"></i>
                                </div>
                            </div>
                        @else
                            <div class="profile-avatar-placeholder">
                                {{ strtoupper(substr($admin->name, 0, 1)) }}
                                <div class="avatar-upload-btn" onclick="document.getElementById('image').click();">
                                    <i class="bi bi-camera-fill"></i>
                                </div>
                            </div>
                        @endif
                        <p class="text-muted mt-2 small">Click the camera icon to update your profile picture 💕</p>
                    </div>

                    <!-- Hidden file input -->
                    <input type="file" id="image" name="image" accept="image/*" class="hidden-file-input" onchange="this.form.submit();">

                    <!-- Form Fields -->
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="name" class="form-label">
                                <i class="bi bi-person-fill icon-love-pink"></i> Full Name
                            </label>
                            <input
                                type="text"
                                id="name"
                                name="name"
                                class="form-control form-control-love @error('name') is-invalid @enderror"
                                value="{{ old('name', $admin->name) }}"
                                placeholder="Enter your full name"
                                required
                            >
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="email" class="form-label">
                                <i class="bi bi-envelope-fill icon-love-purple"></i> Email Address
                            </label>
                            <input
                                type="email"
                                id="email"
                                name="email"
                                class="form-control form-control-love @error('email') is-invalid @enderror"
                                value="{{ old('email', $admin->email) }}"
                                placeholder="your.email@example.com"
                                required
                            >
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="phone" class="form-label">
                            <i class="bi bi-telephone-fill icon-love-blue"></i> Phone Number (Optional)
                        </label>
                        <input
                            type="text"
                            id="phone"
                            name="phone"
                            class="form-control form-control-love @error('phone') is-invalid @enderror"
                            value="{{ old('phone', $admin->phone) }}"
                            placeholder="+1 (123) 456-7890"
                        >
                        @error('phone')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-love btn-lg w-100">
                        <i class="bi bi-heart-fill"></i> Update My Love Profile
                    </button>
                </form>

                <hr class="my-4 hr-love-pink">

                <!-- Account Security Section -->
                <div class="p-3 rounded section-bg-pink-light">
                    <h6 class="text-secondary mb-3">
                        <i class="bi bi-shield-lock-fill icon-love-teal"></i> Account Security
                    </h6>
                    <p class="text-muted small mb-3">To change your password, please contact a system administrator or use the admin management section.</p>
                    <a href="{{ route('admin.list') }}" class="btn btn-love btn-sm">
                        <i class="bi bi-gear-fill"></i> Manage Love Admins
                    </a>
                </div>

                <hr class="my-4 hr-love-pink">

                <!-- Account Details Section -->
                <div class="p-3 rounded section-bg-purple-light">
                    <h6 class="text-secondary mb-3">
                        <i class="bi bi-calendar-heart-fill icon-love-purple"></i> Account Details
                    </h6>
                    <table class="table table-sm table-borderless mb-0">
                        <tr>
                            <td class="text-muted table-cell-width-40">
                                <i class="bi bi-hash icon-love-pink"></i> Admin ID:
                            </td>
                            <td><strong class="text-love-pink">#{{ $admin->id }}</strong></td>
                        </tr>
                        <tr>
                            <td class="text-muted">
                                <i class="bi bi-heart-fill icon-love-rose"></i> Status:
                            </td>
                            <td>
                                @if ($admin->status)
                                    <span class="badge bg-success">
                                        <i class="bi bi-heart-fill"></i> Active & Loving
                                    </span>
                                @else
                                    <span class="badge bg-danger">
                                        <i class="bi bi-heartbreak-fill"></i> Temporarily Away
                                    </span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <td class="text-muted">
                                <i class="bi bi-calendar-plus icon-love-blue"></i> Created:
                            </td>
                            <td class="table-cell-color-blue">{{ $admin->created_at->format('M d, Y H:i A') }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted">
                                <i class="bi bi-calendar-check icon-love-teal"></i> Last Updated:
                            </td>
                            <td class="table-cell-color-teal">{{ $admin->updated_at->format('M d, Y H:i A') }}</td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Add sparkle effect to the profile picture on hover
    const profileAvatar = document.querySelector('.profile-avatar, .profile-avatar-placeholder');
    if (profileAvatar) {
        profileAvatar.addEventListener('mouseenter', function() {
            LoveTheme.addSparkle(this);
        });
    }

    // Add love particles when form is submitted
    const form = document.querySelector('form');
    form.addEventListener('submit', function() {
        LoveTheme.showNotification('Updating your love profile... 💕', 'info');
    });

    // Add focus effects to form inputs
    document.querySelectorAll('.form-control-love').forEach(input => {
        input.addEventListener('focus', function() {
            this.style.boxShadow = '0 0 0 3px rgba(255, 107, 157, 0.1)';
            this.style.borderColor = 'var(--love-pink)';
        });

        input.addEventListener('blur', function() {
            this.style.boxShadow = '';
            this.style.borderColor = '';
        });
    });
});
</script>
@endsection
