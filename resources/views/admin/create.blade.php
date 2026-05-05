@extends('admin.layout')

@section('title', 'Create Love Admin')
@section('page_title', '💕 Create New Love Admin')

@section('content')
<div class="row">
    <div class="col-md-8 offset-md-2">
        <!-- Header Card -->
        <div class="card mb-4 hero-card">
            <div class="card-body text-center py-4">
                <h2 class="mb-3 hero-title">
                    Create a New Love Admin 💕
                </h2>
                <p class="text-muted mb-0">Add someone special to spread love in your admin panel ✨</p>
            </div>
        </div>

        <!-- Create Form Card -->
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="bi bi-person-plus-fill icon-love-pink"></i> Add New Love Admin Account
                </h5>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('admin.store') }}" enctype="multipart/form-data">
                    @csrf

                    <!-- Profile Image Upload -->
                    <div class="text-center mb-4">
                        <div class="profile-upload-container" id="imagePreviewContainer" onclick="document.getElementById('image').click();">
                            <span id="imagePreviewText">
                                <i class="bi bi-cloud-upload-fill upload-icon-large icon-love-pink"></i><br>
                                <span class="text-upload-purple">Click to upload profile picture</span><br>
                                <small class="text-upload-blue">PNG, JPG up to 2MB</small>
                            </span>
                            <img id="imagePreview" src="" alt="Profile" class="image-preview">
                        </div>
                        <p class="text-muted mt-2 small">💕 Choose a beautiful profile picture for your new love admin</p>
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
                                value="{{ old('name') }}"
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
                                value="{{ old('email') }}"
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
                            value="{{ old('phone') }}"
                            placeholder="+1 (123) 456-7890"
                        >
                        @error('phone')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="password" class="form-label">
                                <i class="bi bi-shield-lock-fill icon-love-teal"></i> Password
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
                                <i class="bi bi-shield-check-fill icon-love-rose"></i> Confirm Password
                            </label>
                            <input
                                type="password"
                                id="password_confirmation"
                                name="password_confirmation"
                                class="form-control form-control-love @error('password_confirmation') is-invalid @enderror"
                                placeholder="Confirm the password"
                                required
                            >
                            @error('password_confirmation')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-4">
                        <div class="form-check">
                            <input
                                type="checkbox"
                                id="status"
                                name="status"
                                class="form-check-input"
                                value="1"
                                checked
                            >
                            <label class="form-check-label form-check-label-love" for="status">
                                <i class="bi bi-heart-fill"></i> Active (Allow this love admin to login and spread love)
                            </label>
                        </div>
                    </div>

                    <div class="d-flex gap-3">
                        <button type="submit" class="btn btn-love btn-lg flex-fill">
                            <i class="bi bi-heart-fill"></i> Create Love Admin
                        </button>
                        <a href="{{ route('admin.list') }}" class="btn btn-secondary btn-lg">
                            <i class="bi bi-arrow-left"></i> Cancel
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Image preview functionality
    const imageInput = document.getElementById('image');
    const imagePreview = document.getElementById('imagePreview');
    const imagePreviewText = document.getElementById('imagePreviewText');
    const imagePreviewContainer = document.getElementById('imagePreviewContainer');

    imageInput.addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                imagePreview.src = e.target.result;
                imagePreview.style.display = 'block';
                imagePreviewText.style.display = 'none';
                imagePreviewContainer.style.borderColor = 'var(--love-pink)';
                LoveTheme.showNotification('Beautiful profile picture selected! 💕', 'success');
            };
            reader.readAsDataURL(file);
        }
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

    // Add love particles when form is submitted
    const form = document.querySelector('form');
    form.addEventListener('submit', function() {
        LoveTheme.showNotification('Creating your new love admin... 💕', 'info');
    });

    // Password strength indicator
    const passwordInput = document.getElementById('password');
    passwordInput.addEventListener('input', function() {
        const strength = this.value.length;
        if (strength >= 8) {
            this.style.borderColor = 'var(--love-pink)';
        } else {
            this.style.borderColor = '#dc3545';
        }
    });
});
</script>
@endsection
