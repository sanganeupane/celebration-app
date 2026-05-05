<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $celebrationLabel }} - Register Your Celebration</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <!-- Love Theme CSS -->
    <link rel="stylesheet" href="{{ asset('css/love-theme.css') }}">
    
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html, body {
            width: 100%;
            height: 100%;
            overflow-x: hidden;
        }

        body {
            background: linear-gradient(135deg, #2d1b69 0%, #1a1a3a 50%, #2d1b69 100%);
            background-attachment: fixed;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            min-height: 100vh;
            padding: 2rem;
        }

        .registration-container {
            max-width: 900px;
            margin: 0 auto;
        }

        /* Header Section */
        .celebration-header {
            background: linear-gradient(135deg, rgba(255, 107, 157, 0.2) 0%, rgba(192, 108, 132, 0.2) 100%);
            border-radius: 30px;
            padding: 3rem 2rem;
            text-align: center;
            margin-bottom: 3rem;
            border: 1px solid rgba(255, 107, 157, 0.3);
            backdrop-filter: blur(10px);
            animation: slideDown 0.8s ease-out;
        }

        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .celebration-emoji {
            font-size: 4rem;
            margin-bottom: 1rem;
            display: inline-block;
            animation: bounce 2s ease-in-out infinite;
        }

        @keyframes bounce {
            0%, 100% { transform: translateY(0) scale(1); }
            50% { transform: translateY(-15px) scale(1.1); }
        }

        .celebration-title {
            font-size: 2.5rem;
            font-weight: 700;
            background: linear-gradient(135deg, #ff6b9d 0%, #c06c84 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 0.5rem;
        }

        .celebration-subtitle {
            font-size: 1.2rem;
            color: rgba(255, 255, 255, 0.8);
        }

        /* Form Card */
        .form-card {
            background: rgba(255, 255, 255, 0.08);
            border: 1px solid rgba(255, 107, 157, 0.3);
            border-radius: 25px;
            padding: 3rem;
            backdrop-filter: blur(20px);
            animation: fadeInUp 1s ease-out;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .section-title {
            font-size: 1.3rem;
            font-weight: 700;
            color: white;
            margin-bottom: 1.5rem;
            padding-bottom: 1rem;
            border-bottom: 2px solid rgba(255, 107, 157, 0.5);
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .section-title i {
            color: #ff6b9d;
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-label {
            color: rgba(255, 255, 255, 0.9);
            font-weight: 500;
            margin-bottom: 0.5rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .form-control, .form-select {
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 107, 157, 0.3);
            color: white;
            padding: 0.75rem 1rem;
            border-radius: 12px;
            transition: all 0.3s ease;
            font-size: 1rem;
        }

        .form-control:focus, .form-select:focus {
            background: rgba(255, 255, 255, 0.15);
            border-color: #ff6b9d;
            box-shadow: 0 0 0 0.2rem rgba(255, 107, 157, 0.25);
            color: white;
        }

        .form-control::placeholder {
            color: rgba(255, 255, 255, 0.5);
        }

        .form-control:-webkit-autofill,
        .form-control:-webkit-autofill:hover,
        .form-control:-webkit-autofill:focus {
            -webkit-box-shadow: 0 0 0 1000px rgba(255, 255, 255, 0.1) inset !important;
            -webkit-text-fill-color: white !important;
        }

        /* Image Upload */
        .image-upload-box {
            border: 2px dashed rgba(255, 107, 157, 0.5);
            border-radius: 12px;
            padding: 2rem;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s ease;
            background: rgba(255, 107, 157, 0.05);
        }

        .image-upload-box:hover {
            border-color: #ff6b9d;
            background: rgba(255, 107, 157, 0.1);
            transform: scale(1.02);
        }

        .upload-icon {
            font-size: 2rem;
            color: #ff6b9d;
            margin-bottom: 0.5rem;
        }

        .upload-text {
            color: rgba(255, 255, 255, 0.8);
            font-size: 0.9rem;
        }

        .image-preview {
            margin-top: 1rem;
            border-radius: 12px;
            max-height: 200px;
            display: none;
        }

        .image-preview.show {
            display: block;
            animation: fadeInUp 0.5s ease-out;
        }

        /* Submit Button */
        .submit-btn {
            background: linear-gradient(135deg, #ff6b9d 0%, #c06c84 100%);
            border: none;
            border-radius: 50px;
            padding: 1rem 3rem;
            font-size: 1.1rem;
            font-weight: 600;
            color: white;
            cursor: pointer;
            transition: all 0.3s ease;
            width: 100%;
            box-shadow: 0 10px 25px rgba(255, 107, 157, 0.3);
            position: relative;
            overflow: hidden;
        }

        .submit-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 35px rgba(255, 107, 157, 0.5);
        }

        .submit-btn:active {
            transform: translateY(-1px);
        }

        .submit-btn:disabled {
            opacity: 0.6;
            cursor: not-allowed;
        }

        /* Back Button */
        .back-btn {
            text-align: center;
            margin-top: 1.5rem;
        }

        .back-btn a {
            color: rgba(255, 255, 255, 0.7);
            text-decoration: none;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }

        .back-btn a:hover {
            color: #ff6b9d;
        }

        /* Errors */
        .invalid-feedback {
            color: #ff6b9d;
            font-size: 0.85rem;
            margin-top: 0.25rem;
            display: block;
        }

        .form-control.is-invalid, .form-select.is-invalid {
            border-color: #ff6b9d;
            background-image: none;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .form-card {
                padding: 1.5rem;
            }

            .celebration-emoji {
                font-size: 3rem;
            }

            .celebration-title {
                font-size: 2rem;
            }

            .celebration-header {
                padding: 2rem 1.5rem;
            }
        }
    </style>
</head>
<body>
    <!-- Animated Background -->
    <div class="animated-bg"></div>

    <div class="registration-container">
        <!-- Header -->
        <div class="celebration-header">
            <div class="celebration-emoji">{!! explode(' ', $celebrationLabel)[0] !!}</div>
            <h1 class="celebration-title">{{ $celebrationLabel }}</h1>
            <p class="celebration-subtitle">Share Your Joy & Create Beautiful Memories</p>
        </div>

        <!-- Form Card -->
        <div class="form-card">
            <form method="POST" action="{{ route('celebrate.store', $type) }}" enctype="multipart/form-data">
                @csrf

                <!-- Contact Information Section -->
                <div class="mb-4">
                    <h4 class="section-title">
                        <i class="bi bi-person-heart"></i> Your Information
                    </h4>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="name" class="form-label">
                                    <i class="bi bi-person-fill"></i> Full Name
                                </label>
                                <input 
                                    type="text" 
                                    class="form-control @error('name') is-invalid @enderror" 
                                    id="name" 
                                    name="name" 
                                    value="{{ old('name') }}"
                                    placeholder="Enter your full name"
                                    required
                                >
                                @error('name')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="email" class="form-label">
                                    <i class="bi bi-envelope-fill"></i> Email Address
                                </label>
                                <input 
                                    type="email" 
                                    class="form-control @error('email') is-invalid @enderror" 
                                    id="email" 
                                    name="email" 
                                    value="{{ old('email') }}"
                                    placeholder="your.email@example.com"
                                    required
                                >
                                @error('email')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="phone" class="form-label">
                            <i class="bi bi-telephone-fill"></i> Phone Number (Optional)
                        </label>
                        <input 
                            type="text" 
                            class="form-control @error('phone') is-invalid @enderror" 
                            id="phone" 
                            name="phone" 
                            value="{{ old('phone') }}"
                            placeholder="+1 (555) 000-0000"
                        >
                        @error('phone')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <hr style="border-color: rgba(255, 107, 157, 0.2); margin: 2rem 0;">

                <!-- Celebration Details Section -->
                <div class="mb-4">
                    <h4 class="section-title">
                        <i class="bi bi-calendar-heart"></i> Celebration Details
                    </h4>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="celebration_date" class="form-label">
                                    <i class="bi bi-calendar-event"></i> Celebration Date
                                </label>
                                <input 
                                    type="date" 
                                    class="form-control @error('celebration_date') is-invalid @enderror" 
                                    id="celebration_date" 
                                    name="celebration_date" 
                                    value="{{ old('celebration_date') }}"
                                    min="{{ date('Y-m-d') }}"
                                    required
                                >
                                @error('celebration_date')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="amount" class="form-label">
                                    <i class="bi bi-currency-dollar"></i> Budget Amount
                                </label>
                                <input 
                                    type="number" 
                                    class="form-control @error('amount') is-invalid @enderror" 
                                    id="amount" 
                                    name="amount" 
                                    value="{{ old('amount') }}"
                                    placeholder="0.00"
                                    step="0.01"
                                    min="0.01"
                                    required
                                >
                                @error('amount')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="celebration_description" class="form-label">
                            <i class="bi bi-chat-heart"></i> Description (Optional)
                        </label>
                        <textarea 
                            class="form-control @error('celebration_description') is-invalid @enderror" 
                            id="celebration_description" 
                            name="celebration_description" 
                            rows="3"
                            placeholder="Tell us more about your celebration..."
                        >{{ old('celebration_description') }}</textarea>
                        @error('celebration_description')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <hr style="border-color: rgba(255, 107, 157, 0.2); margin: 2rem 0;">

                <!-- Payment Section -->
                <div class="mb-4">
                    <h4 class="section-title">
                        <i class="bi bi-credit-card-2-front"></i> Payment Information
                    </h4>

                    <div class="form-group">
                        <label for="payment_type" class="form-label">
                            <i class="bi bi-wallet2"></i> Payment Method
                        </label>
                        <select 
                            class="form-select @error('payment_type') is-invalid @enderror" 
                            id="payment_type" 
                            name="payment_type"
                            required
                        >
                            <option value="">-- Select Payment Method --</option>
                            <option value="credit_card" {{ old('payment_type') == 'credit_card' ? 'selected' : '' }}>💳 Credit Card</option>
                            <option value="debit_card" {{ old('payment_type') == 'debit_card' ? 'selected' : '' }}>🏧 Debit Card</option>
                            <option value="upi" {{ old('payment_type') == 'upi' ? 'selected' : '' }}>📱 UPI</option>
                            <option value="netbanking" {{ old('payment_type') == 'netbanking' ? 'selected' : '' }}>🏦 Net Banking</option>
                            <option value="wallet" {{ old('payment_type') == 'wallet' ? 'selected' : '' }}>👜 Digital Wallet</option>
                            <option value="bank_transfer" {{ old('payment_type') == 'bank_transfer' ? 'selected' : '' }}>💰 Bank Transfer</option>
                        </select>
                        @error('payment_type')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <hr style="border-color: rgba(255, 107, 157, 0.2); margin: 2rem 0;">

                <!-- Images Section -->
                <div class="mb-4">
                    <h4 class="section-title">
                        <i class="bi bi-image"></i> Payment Images
                    </h4>

                    <div class="row">
                        <div class="col-md-6">
                            <label class="form-label">
                                <i class="bi bi-qr-code"></i> QR Code Image
                            </label>
                            <div class="image-upload-box" onclick="document.getElementById('qr_image').click()">
                                <div class="upload-icon"><i class="bi bi-cloud-arrow-up"></i></div>
                                <div class="upload-text">Click to upload QR code</div>
                                <div class="upload-text" style="font-size: 0.75rem; margin-top: 0.5rem;">PNG, JPG up to 2MB</div>
                            </div>
                            <input 
                                type="file" 
                                id="qr_image" 
                                name="qr_image" 
                                accept="image/*"
                                style="display: none;"
                                class="@error('qr_image') is-invalid @enderror"
                                onchange="previewImage(this, 'qrPreview')"
                            >
                            <img id="qrPreview" class="image-preview" alt="QR Code Preview">
                            @error('qr_image')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">
                                <i class="bi bi-camera"></i> Payment Screenshot
                            </label>
                            <div class="image-upload-box" onclick="document.getElementById('payment_screenshot').click()">
                                <div class="upload-icon"><i class="bi bi-cloud-arrow-up"></i></div>
                                <div class="upload-text">Click to upload screenshot</div>
                                <div class="upload-text" style="font-size: 0.75rem; margin-top: 0.5rem;">PNG, JPG up to 2MB</div>
                            </div>
                            <input 
                                type="file" 
                                id="payment_screenshot" 
                                name="payment_screenshot" 
                                accept="image/*"
                                style="display: none;"
                                class="@error('payment_screenshot') is-invalid @enderror"
                                onchange="previewImage(this, 'paymentPreview')"
                            >
                            <img id="paymentPreview" class="image-preview" alt="Payment Screenshot Preview">
                            @error('payment_screenshot')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Submit Button -->
                <button type="submit" class="submit-btn mt-4">
                    <i class="bi bi-heart-fill"></i> Register Your Celebration
                </button>

                <!-- Back Button -->
                <div class="back-btn">
                    <a href="{{ route('celebrate.create', $type) }}">
                        <i class="bi bi-arrow-left"></i> Back
                    </a>
                </div>
            </form>
        </div>
    </div>

    <script>
        function previewImage(input, previewId) {
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    const preview = document.getElementById(previewId);
                    preview.src = e.target.result;
                    preview.classList.add('show');
                };
                reader.readAsDataURL(input.files[0]);
            }
        }
    </script>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
