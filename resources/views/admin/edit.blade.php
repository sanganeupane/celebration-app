@extends('admin.layout')

@php
    use Illuminate\Support\Facades\Storage;
@endphp

@section('title', 'Edit Love Admin')
@section('page_title', '💕 Edit Love Admin - ' . $admin->name)

@section('content')
<div class="row">
    <div class="col-md-8 offset-md-2">
        <!-- Header Card -->
        <div class="card mb-4 hero-card">
            <div class="card-body text-center py-4">
                <h2 class="mb-3 hero-title">
                    Edit Love Admin 💕
                </h2>
                <p class="text-muted mb-0">Update {{ $admin->name }}'s information and keep the love flowing ✨</p>
            </div>
        </div>

        <!-- Edit Information Card -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="bi bi-person-heart-fill icon-love-pink"></i> Edit Admin Information
                </h5>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('admin.update', $admin->id) }}" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <!-- Profile Image -->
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
                        <p class="text-muted mt-2 small">💕 Click the camera icon to update their profile picture</p>
                    </div>

                    <!-- Hidden file input -->
                    <input type="file" id="image" name="image" accept="image/*" class="hidden-file-input">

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
                                placeholder="Enter their full name"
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
                                placeholder="their.email@example.com"
                                required
                            >
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-3">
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

                    <div class="mb-4">
                        <div class="form-check">
                            <input
                                type="checkbox"
                                id="status"
                                name="status"
                                class="form-check-input"
                                value="1"
                                {{ $admin->status ? 'checked' : '' }}
                            >
                            <label class="form-check-label form-check-label-love" for="status">
                                <i class="bi bi-heart-fill"></i> Active (Allow this love admin to login and spread love)
                            </label>
                        </div>
                    </div>

                    <div class="d-flex gap-3">
                        <button type="submit" class="btn btn-love btn-lg flex-fill">
                            <i class="bi bi-heart-fill"></i> Update Love Admin
                        </button>
                        <a href="{{ route('admin.list') }}" class="btn btn-secondary btn-lg">
                            <i class="bi bi-arrow-left"></i> Cancel
                        </a>
                    </div>
                </form>

                <script>
                    document.getElementById('image').addEventListener('change', function() {
                        if (this.files && this.files[0]) {
                            // Auto-submit form when image is selected
                            LoveTheme.showNotification('Updating profile picture... 💕', 'info');
                            this.form.submit();
                        }
                    });
                </script>
            </div>
        </div>

        <!-- Change Password Card -->
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="bi bi-shield-lock-fill icon-love-teal"></i> Change Password
                </h5>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('admin.update.password', $admin->id) }}">
                    @csrf
                    @method('PUT')

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="password" class="form-label">
                                <i class="bi bi-key-fill icon-love-rose"></i> New Password
                            </label>
                            <input
                                type="password"
                                id="password"
                                name="password"
                                class="form-control form-control-love @error('password') is-invalid @enderror"
                                placeholder="Create a strong password"
                                required
                            >
                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="text-muted">Must be at least 8 characters long 💪</small>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="password_confirmation" class="form-label">
                                <i class="bi bi-shield-check-fill icon-love-purple"></i> Confirm Password
                            </label>
                            <input
                                type="password"
                                id="password_confirmation"
                                name="password_confirmation"
                                class="form-control form-control-love @error('password_confirmation') is-invalid @enderror"
                                placeholder="Confirm the new password"
                                required
                            >
                            @error('password_confirmation')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary btn-lg">
                        <i class="bi bi-lock-fill"></i> Update Password
                    </button>
                </form>
            </div>
        </div>

        <!-- Account Details Card -->
        <div class="card mt-4">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="bi bi-calendar-heart-fill icon-love-blue"></i> Account Details
                </h5>
            </div>
            <div class="card-body">
                <div class="row text-center">
                    <div class="col-md-4">
                        <div class="account-detail-card account-detail-card-id">
                            <i class="bi bi-hash detail-icon icon-love-pink"></i>
                            <h5 class="detail-heading detail-heading-pink">#{{ $admin->id }}</h5>
                            <small class="text-muted">Admin ID</small>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="account-detail-card account-detail-card-created">
                            <i class="bi bi-calendar-plus detail-icon icon-love-purple"></i>
                            <h6 class="detail-heading detail-heading-purple">{{ $admin->created_at->format('M d, Y') }}</h6>
                            <small class="text-muted">Created</small>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="account-detail-card account-detail-card-updated">
                            <i class="bi bi-calendar-check detail-icon icon-love-teal"></i>
                            <h6 class="detail-heading detail-heading-teal">{{ $admin->updated_at->format('M d, Y') }}</h6>
                            <small class="text-muted">Last Updated</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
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

    // Add love particles when forms are submitted
    document.querySelectorAll('form').forEach(form => {
        form.addEventListener('submit', function() {
            LoveTheme.showNotification('Updating love admin information... 💕', 'info');
        });
    });

    // Password strength indicator
    const passwordInput = document.getElementById('password');
    if (passwordInput) {
        passwordInput.addEventListener('input', function() {
            const strength = this.value.length;
            if (strength >= 8) {
                this.style.borderColor = 'var(--love-pink)';
            } else {
                this.style.borderColor = '#dc3545';
            }
        });
    }
});
</script>
@endsection