<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Register - Celebration App</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            overflow: hidden;
        }

        /* Love Theme Background */
        .love-bg {
            background: linear-gradient(135deg, #ff6b9d 0%, #c06c84 25%, #6c5b7b 50%, #355c7d 75%, #2a9d8f 100%);
            background-size: 400% 400%;
            animation: gradient 15s ease infinite;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow: hidden;
        }

        @keyframes gradient {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        /* Floating Hearts Animation */
        .hearts-container {
            position: absolute;
            width: 100%;
            height: 100%;
            overflow: hidden;
            z-index: 0;
        }

        .heart {
            position: absolute;
            color: rgba(255, 255, 255, 0.5);
            font-size: 30px;
            animation: float-up 8s infinite ease-in;
            opacity: 0.6;
        }

        @keyframes float-up {
            0% {
                transform: translateY(100vh) rotate(0deg);
                opacity: 0;
            }
            10% {
                opacity: 0.8;
            }
            90% {
                opacity: 0.8;
            }
            100% {
                transform: translateY(-100vh) rotate(360deg);
                opacity: 0;
            }
        }

        .heart:nth-child(1) { left: 10%; animation-delay: 0s; }
        .heart:nth-child(2) { left: 20%; animation-delay: 2s; }
        .heart:nth-child(3) { left: 30%; animation-delay: 4s; }
        .heart:nth-child(4) { left: 40%; animation-delay: 1s; }
        .heart:nth-child(5) { left: 50%; animation-delay: 3s; }
        .heart:nth-child(6) { left: 60%; animation-delay: 5s; }
        .heart:nth-child(7) { left: 70%; animation-delay: 2.5s; }
        .heart:nth-child(8) { left: 80%; animation-delay: 4.5s; }
        .heart:nth-child(9) { left: 90%; animation-delay: 1.5s; }

        /* Register Container */
        .register-container {
            position: relative;
            z-index: 10;
            background: rgba(255, 255, 255, 0.95);
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            backdrop-filter: blur(10px);
            padding: 0;
            width: 100%;
            max-width: 500px;
            overflow: hidden;
            animation: slideIn 0.6s ease-out;
            max-height: 90vh;
            overflow-y: auto;
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Header with Love Theme */
        .register-header {
            background: linear-gradient(135deg, #ff6b9d 0%, #c06c84 100%);
            color: white;
            padding: 2rem;
            text-align: center;
            position: relative;
        }

        .register-header::before {
            content: '💝';
            display: block;
            font-size: 3rem;
            margin-bottom: 0.5rem;
            animation: heartbeat 1.5s infinite;
        }

        @keyframes heartbeat {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.2); }
        }

        .register-header h2 {
            margin: 0;
            font-weight: 700;
            font-size: 1.6rem;
            letter-spacing: 0.5px;
        }

        .register-header p {
            margin: 0.5rem 0 0 0;
            opacity: 0.95;
            font-size: 0.9rem;
            font-weight: 500;
        }

        /* Body */
        .register-body {
            padding: 2rem;
        }

        .form-group {
            margin-bottom: 1.2rem;
        }

        .form-group label {
            display: block;
            margin-bottom: 0.6rem;
            color: #355c7d;
            font-weight: 600;
            font-size: 0.95rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .form-group input {
            width: 100%;
            padding: 0.8rem 1rem;
            border: 2px solid #e8e8e8;
            border-radius: 10px;
            font-size: 0.95rem;
            transition: all 0.3s ease;
            background-color: #f8f9fa;
        }

        .form-group input:focus {
            outline: none;
            border-color: #ff6b9d;
            background-color: #fff;
            box-shadow: 0 0 0 4px rgba(255, 107, 157, 0.1);
        }

        .form-group input::placeholder {
            color: #999;
        }

        .invalid-feedback {
            display: block;
            color: #e74c3c;
            font-size: 0.85rem;
            margin-top: 0.4rem;
            font-weight: 500;
        }

        .btn-register {
            width: 100%;
            padding: 0.9rem 1.5rem;
            background: linear-gradient(135deg, #ff6b9d 0%, #c06c84 100%);
            color: white;
            border: none;
            border-radius: 10px;
            font-weight: 600;
            font-size: 1rem;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 0.8rem;
            box-shadow: 0 4px 15px rgba(255, 107, 157, 0.3);
        }

        .btn-register:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 25px rgba(255, 107, 157, 0.4);
            background: linear-gradient(135deg, #ff5a8d 0%, #b85a73 100%);
        }

        .btn-register:active {
            transform: translateY(0);
        }

        /* Alerts */
        .alert {
            border: none;
            border-radius: 10px;
            border-left: 4px solid;
            margin-bottom: 1.2rem;
        }

        .alert-danger {
            background-color: #ffe5ec;
            color: #c2185b;
            border-left-color: #e91e63;
        }

        .alert-danger div {
            margin-bottom: 0.5rem;
            font-size: 0.9rem;
        }

        /* Footer */
        .register-footer {
            text-align: center;
            padding: 1.2rem 2rem;
            background-color: #f8f9fa;
            border-top: 1px solid #e8e8e8;
        }

        .register-footer p {
            margin: 0;
            color: #666;
            font-size: 0.95rem;
        }

        .register-footer a {
            color: #ff6b9d;
            text-decoration: none;
            font-weight: 600;
            transition: color 0.3s ease;
        }

        .register-footer a:hover {
            color: #c06c84;
            text-decoration: underline;
        }

        /* Responsive */
        @media (max-width: 576px) {
            .register-container {
                max-width: 90%;
                margin: 1rem;
            }

            .register-header {
                padding: 1.5rem;
            }

            .register-header h2 {
                font-size: 1.4rem;
            }

            .register-header::before {
                font-size: 2.5rem;
            }

            .register-body {
                padding: 1.5rem;
            }

            .form-group {
                margin-bottom: 1rem;
            }

            .form-group input {
                padding: 0.75rem 0.9rem;
                font-size: 0.9rem;
            }

            .btn-register {
                padding: 0.8rem 1.2rem;
                font-size: 0.95rem;
            }
        }

        /* Scrollbar styling */
        .register-container::-webkit-scrollbar {
            width: 8px;
        }

        .register-container::-webkit-scrollbar-track {
            background: #f1f1f1;
        }

        .register-container::-webkit-scrollbar-thumb {
            background: linear-gradient(135deg, #ff6b9d 0%, #c06c84 100%);
            border-radius: 10px;
        }

        .register-container::-webkit-scrollbar-thumb:hover {
            background: linear-gradient(135deg, #ff5a8d 0%, #b85a73 100%);
        }
    </style>
</head>
<body>
    <div class="love-bg">
        <!-- Floating Hearts -->
        <div class="hearts-container">
            <div class="heart">💕</div>
            <div class="heart">💕</div>
            <div class="heart">💕</div>
            <div class="heart">💕</div>
            <div class="heart">💕</div>
            <div class="heart">💕</div>
            <div class="heart">💕</div>
            <div class="heart">💕</div>
            <div class="heart">💕</div>
        </div>

        <!-- Register Container -->
        <div class="register-container">
            <!-- Header -->
            <div class="register-header">
                <h2>Create Admin Account</h2>
                <p>Join us to spread love & manage celebrations 💕</p>
            </div>

            <!-- Body -->
            <div class="register-body">
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <strong><i class="bi bi-exclamation-circle"></i> Please fix the following errors:</strong>
                        @foreach ($errors->all() as $error)
                            <div>• {{ $error }}</div>
                        @endforeach
                    </div>
                @endif

                <form method="POST" action="{{ route('admin.register') }}">
                    @csrf

                    <div class="form-group">
                        <label for="name">
                            <i class="bi bi-person-fill" style="color: #ff6b9d;"></i> Full Name
                        </label>
                        <input 
                            type="text" 
                            id="name" 
                            name="name" 
                            value="{{ old('name') }}" 
                            required
                            placeholder="John Doe"
                            class="@error('name') is-invalid @enderror"
                        >
                        @error('name')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="email">
                            <i class="bi bi-envelope-fill" style="color: #c06c84;"></i> Email Address
                        </label>
                        <input 
                            type="email" 
                            id="email" 
                            name="email" 
                            value="{{ old('email') }}" 
                            required
                            placeholder="admin@example.com"
                            class="@error('email') is-invalid @enderror"
                        >
                        @error('email')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="phone">
                            <i class="bi bi-telephone-fill" style="color: #6c5b7b;"></i> Phone (Optional)
                        </label>
                        <input 
                            type="text" 
                            id="phone" 
                            name="phone" 
                            value="{{ old('phone') }}" 
                            placeholder="+1 (123) 456-7890"
                            class="@error('phone') is-invalid @enderror"
                        >
                        @error('phone')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="password">
                            <i class="bi bi-shield-lock-fill" style="color: #355c7d;"></i> Password
                        </label>
                        <input 
                            type="password" 
                            id="password" 
                            name="password" 
                            required
                            placeholder="Minimum 8 characters"
                            class="@error('password') is-invalid @enderror"
                        >
                        @error('password')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="password_confirmation">
                            <i class="bi bi-shield-check-fill" style="color: #2a9d8f;"></i> Confirm Password
                        </label>
                        <input 
                            type="password" 
                            id="password_confirmation" 
                            name="password_confirmation" 
                            required
                            placeholder="Confirm your password"
                            class="@error('password_confirmation') is-invalid @enderror"
                        >
                        @error('password_confirmation')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <button type="submit" class="btn-register">
                        <i class="bi bi-person-plus"></i> Create Account & Spread Love
                    </button>
                </form>
            </div>

            <!-- Footer -->
            <div class="register-footer">
                <p>Already have an account? <a href="{{ route('admin.login') }}">
                    <i class="bi bi-box-arrow-in-right"></i> Login here
                </a></p>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Add focus animation to form inputs
            const inputs = document.querySelectorAll('.form-group input');
            inputs.forEach(input => {
                input.addEventListener('focus', function() {
                    this.parentElement.style.transform = 'scale(1.02)';
                    this.parentElement.style.transition = 'all 0.3s ease';
                });
                
                input.addEventListener('blur', function() {
                    this.parentElement.style.transform = 'scale(1)';
                });
            });

            // Form submission animation
            document.querySelector('form').addEventListener('submit', function(e) {
                const btn = document.querySelector('.btn-register');
                btn.style.opacity = '0.8';
                btn.style.pointerEvents = 'none';
                btn.innerHTML = '<i class="bi bi-heart-fill"></i> Creating account... 💕';
            });
        });
    </script>
</body>
</html>
