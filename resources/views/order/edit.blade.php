@extends('admin.layout')

@section('title', 'Edit Order - ' . $order->name)
@section('page_title', '✏️ Edit Celebration Order')

@section('content')
<div class="row">
    <div class="col-md-10 offset-md-1">
        <!-- Header Card -->
        <div class="card mb-4 hero-card">
            <div class="card-body text-center py-4">
                <h2 class="mb-3 hero-title">
                    Edit Celebration Order 💕
                </h2>
                <p class="text-muted mb-0">Update the order details for {{ $order->name }} ✨</p>
            </div>
        </div>

        <!-- Edit Form Card -->
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="bi bi-pencil-square icon-love-pink"></i> Order #{{ $order->id }} - {{ $order->name }}
                </h5>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('order.update', $order->id) }}" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <!-- Contact Information Section -->
                    <div class="mb-4">
                        <h6 class="text-uppercase fw-bold mb-3"><i class="bi bi-person-fill icon-love-pink"></i> Contact Details</h6>
                        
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
                                    value="{{ old('name', $order->name) }}"
                                    placeholder="Enter full name"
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
                                    value="{{ old('email', $order->email) }}"
                                    placeholder="email@example.com"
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
                                value="{{ old('phone', $order->phone) }}"
                                placeholder="+1 (123) 456-7890"
                            >
                            @error('phone')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <hr class="my-4">

                    <!-- Celebration Details Section -->
                    <div class="mb-4">
                        <h6 class="text-uppercase fw-bold mb-3"><i class="bi bi-party-popper icon-love-pink"></i> Celebration Details</h6>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="celebration_type" class="form-label">
                                    <i class="bi bi-gift-fill icon-love-purple"></i> Celebration Type
                                </label>
                                <select
                                    id="celebration_type"
                                    name="celebration_type"
                                    class="form-control form-control-love @error('celebration_type') is-invalid @enderror"
                                    required
                                >
                                    <option value="">Select celebration type...</option>
                                    <option value="birthday" {{ old('celebration_type', $order->celebration_type) == 'birthday' ? 'selected' : '' }}>🎂 Birthday</option>
                                    <option value="anniversary" {{ old('celebration_type', $order->celebration_type) == 'anniversary' ? 'selected' : '' }}>💑 Anniversary</option>
                                    <option value="wedding" {{ old('celebration_type', $order->celebration_type) == 'wedding' ? 'selected' : '' }}>💍 Wedding</option>
                                    <option value="engagement" {{ old('celebration_type', $order->celebration_type) == 'engagement' ? 'selected' : '' }}>💎 Engagement</option>
                                    <option value="graduation" {{ old('celebration_type', $order->celebration_type) == 'graduation' ? 'selected' : '' }}>🎓 Graduation</option>
                                    <option value="promotion" {{ old('celebration_type', $order->celebration_type) == 'promotion' ? 'selected' : '' }}>🚀 Promotion</option>
                                    <option value="baby_shower" {{ old('celebration_type', $order->celebration_type) == 'baby_shower' ? 'selected' : '' }}>👶 Baby Shower</option>
                                    <option value="retirement" {{ old('celebration_type', $order->celebration_type) == 'retirement' ? 'selected' : '' }}>🏖️ Retirement</option>
                                    <option value="other" {{ old('celebration_type', $order->celebration_type) == 'other' ? 'selected' : '' }}>✨ Other</option>
                                </select>
                                @error('celebration_type')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="celebration_date" class="form-label">
                                    <i class="bi bi-calendar-event-fill icon-love-blue"></i> Celebration Date
                                </label>
                                <input
                                    type="date"
                                    id="celebration_date"
                                    name="celebration_date"
                                    class="form-control form-control-love @error('celebration_date') is-invalid @enderror"
                                    value="{{ old('celebration_date', $order->celebration_date->format('Y-m-d')) }}"
                                    required
                                >
                                @error('celebration_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="celebration_description" class="form-label">
                                <i class="bi bi-file-text-fill icon-love-pink"></i> Celebration Description (Optional)
                            </label>
                            <textarea
                                id="celebration_description"
                                name="celebration_description"
                                class="form-control form-control-love @error('celebration_description') is-invalid @enderror"
                                rows="3"
                                placeholder="Tell us about your celebration..."
                            >{{ old('celebration_description', $order->celebration_description) }}</textarea>
                            @error('celebration_description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <hr class="my-4">

                    <!-- Payment Section -->
                    <div class="mb-4">
                        <h6 class="text-uppercase fw-bold mb-3"><i class="bi bi-credit-card-fill icon-love-purple"></i> Payment Information</h6>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="payment_type" class="form-label">
                                    <i class="bi bi-wallet2 icon-love-pink"></i> Payment Method
                                </label>
                                <select
                                    id="payment_type"
                                    name="payment_type"
                                    class="form-control form-control-love @error('payment_type') is-invalid @enderror"
                                    required
                                >
                                    <option value="">Select payment method...</option>
                                    <option value="credit_card" {{ old('payment_type', $order->payment_type) == 'credit_card' ? 'selected' : '' }}>💳 Credit Card</option>
                                    <option value="debit_card" {{ old('payment_type', $order->payment_type) == 'debit_card' ? 'selected' : '' }}>🏧 Debit Card</option>
                                    <option value="upi" {{ old('payment_type', $order->payment_type) == 'upi' ? 'selected' : '' }}>📱 UPI</option>
                                    <option value="netbanking" {{ old('payment_type', $order->payment_type) == 'netbanking' ? 'selected' : '' }}>🏦 Net Banking</option>
                                    <option value="wallet" {{ old('payment_type', $order->payment_type) == 'wallet' ? 'selected' : '' }}>👜 Digital Wallet</option>
                                    <option value="bank_transfer" {{ old('payment_type', $order->payment_type) == 'bank_transfer' ? 'selected' : '' }}>💰 Bank Transfer</option>
                                </select>
                                @error('payment_type')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="amount" class="form-label">
                                    <i class="bi bi-currency-dollar icon-love-blue"></i> Amount
                                </label>
                                <input
                                    type="number"
                                    id="amount"
                                    name="amount"
                                    class="form-control form-control-love @error('amount') is-invalid @enderror"
                                    value="{{ old('amount', $order->amount) }}"
                                    placeholder="0.00"
                                    step="0.01"
                                    min="0"
                                    required
                                >
                                @error('amount')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="status" class="form-label">
                                    <i class="bi bi-toggle2-on icon-love-pink"></i> Order Status
                                </label>
                                <select
                                    id="status"
                                    name="status"
                                    class="form-control form-control-love @error('status') is-invalid @enderror"
                                    required
                                >
                                    <option value="pending" {{ old('status', $order->status) == 'pending' ? 'selected' : '' }}>⏳ Pending</option>
                                    <option value="confirmed" {{ old('status', $order->status) == 'confirmed' ? 'selected' : '' }}>✓ Confirmed</option>
                                    <option value="completed" {{ old('status', $order->status) == 'completed' ? 'selected' : '' }}>✓✓ Completed</option>
                                    <option value="cancelled" {{ old('status', $order->status) == 'cancelled' ? 'selected' : '' }}>✗ Cancelled</option>
                                </select>
                                @error('status')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <hr class="my-4">

                    <!-- Image Uploads Section -->
                    <div class="mb-4">
                        <h6 class="text-uppercase fw-bold mb-3"><i class="bi bi-image-fill icon-love-pink"></i> Payment & QR Images</h6>
                        
                        <div class="row">
                            <!-- QR Code Upload -->
                            <div class="col-md-6 mb-4">
                                <label class="form-label d-block">
                                    <i class="bi bi-qr-code icon-love-blue"></i> QR Code Image
                                </label>
                                @if($order->qr_image)
                                    <div class="mb-3">
                                        <img src="{{ asset('storage/' . $order->qr_image) }}" alt="Current QR Code" class="img-thumbnail" style="max-width: 150px;">
                                        <p class="small text-muted mt-2">Current QR Code</p>
                                    </div>
                                @endif
                                <div class="image-upload-container" id="qrPreviewContainer" onclick="document.getElementById('qr_image').click();" style="cursor: pointer; border: 2px dashed #ff6b9d; border-radius: 8px; padding: 30px; text-align: center; background-color: #fff5f8;">
                                    <span id="qrPreviewText">
                                        <i class="bi bi-cloud-upload-fill upload-icon-large icon-love-pink"></i><br>
                                        <span class="text-upload-purple">Click to upload new QR code</span><br>
                                        <small class="text-upload-blue">PNG, JPG up to 2MB</small>
                                    </span>
                                    <img id="qrPreview" src="" alt="QR Code" class="image-preview" style="max-width: 100%; max-height: 200px; display: none;">
                                </div>
                                <input type="file" id="qr_image" name="qr_image" accept="image/*" class="hidden-file-input" style="display: none;">
                                @error('qr_image')
                                    <div class="text-danger small mt-2">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Payment Method Screenshot Upload -->
                            <div class="col-md-6 mb-4">
                                <label class="form-label d-block">
                                    <i class="bi bi-camera-fill icon-love-purple"></i> Payment Method Screenshot
                                </label>
                                @if($order->payment_screenshot)
                                    <div class="mb-3">
                                        <img src="{{ asset('storage/' . $order->payment_screenshot) }}" alt="Current Screenshot" class="img-thumbnail" style="max-width: 150px;">
                                        <p class="small text-muted mt-2">Current Screenshot</p>
                                    </div>
                                @endif
                                <div class="image-upload-container" id="paymentScreenPreviewContainer" onclick="document.getElementById('payment_screenshot').click();" style="cursor: pointer; border: 2px dashed #b368db; border-radius: 8px; padding: 30px; text-align: center; background-color: #f8f5ff;">
                                    <span id="paymentScreenPreviewText">
                                        <i class="bi bi-cloud-upload-fill upload-icon-large icon-love-purple"></i><br>
                                        <span class="text-upload-purple">Click to upload new screenshot</span><br>
                                        <small class="text-upload-blue">PNG, JPG up to 2MB</small>
                                    </span>
                                    <img id="paymentScreenPreview" src="" alt="Payment Method" class="image-preview" style="max-width: 100%; max-height: 200px; display: none;">
                                </div>
                                <input type="file" id="payment_screenshot" name="payment_screenshot" accept="image/*" class="hidden-file-input" style="display: none;">
                                @error('payment_screenshot')
                                    <div class="text-danger small mt-2">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Form Actions -->
                    <div class="d-flex gap-3 mt-5">
                        <button type="submit" class="btn btn-love btn-lg flex-fill">
                            <i class="bi bi-check-circle"></i> Update Order
                        </button>
                        <a href="{{ route('order.show', $order->id) }}" class="btn btn-secondary btn-lg">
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
    // QR Code Image preview functionality
    const qrInput = document.getElementById('qr_image');
    const qrPreview = document.getElementById('qrPreview');
    const qrPreviewText = document.getElementById('qrPreviewText');
    const qrPreviewContainer = document.getElementById('qrPreviewContainer');

    if (qrInput) {
        qrInput.addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    qrPreview.src = e.target.result;
                    qrPreview.style.display = 'block';
                    qrPreviewText.style.display = 'none';
                    qrPreviewContainer.style.borderColor = '#3b82f6';
                    LoveTheme.showNotification('QR code updated! 💎', 'success');
                };
                reader.readAsDataURL(file);
            }
        });
    }

    // Payment Screenshot Image preview functionality
    const paymentInput = document.getElementById('payment_screenshot');
    const paymentPreview = document.getElementById('paymentScreenPreview');
    const paymentPreviewText = document.getElementById('paymentScreenPreviewText');
    const paymentPreviewContainer = document.getElementById('paymentScreenPreviewContainer');

    if (paymentInput) {
        paymentInput.addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    paymentPreview.src = e.target.result;
                    paymentPreview.style.display = 'block';
                    paymentPreviewText.style.display = 'none';
                    paymentPreviewContainer.style.borderColor = '#b368db';
                    LoveTheme.showNotification('Payment screenshot updated! 📸', 'success');
                };
                reader.readAsDataURL(file);
            }
        });
    }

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
    if (form) {
        form.addEventListener('submit', function() {
            LoveTheme.showNotification('Updating your celebration order... 💕', 'info');
        });
    }
});
</script>
@endsection
