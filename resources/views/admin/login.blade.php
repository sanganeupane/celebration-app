<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - Celebration App</title>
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

        /* Login Container */
        .login-container {
            position: relative;
            z-index: 10;
            background: rgba(255, 255, 255, 0.95);
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            backdrop-filter: blur(10px);
            padding: 0;
            width: 100%;
            max-width: 450px;
            overflow: hidden;
            animation: slideIn 0.6s ease-out;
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
        .login-header {
            background: linear-gradient(135deg, #ff6b9d 0%, #c06c84 100%);
            color: white;
            padding: 2.5rem;
            text-align: center;
            position: relative;
        }

        .login-header::before {
            content: '💕';
            display: block;
            font-size: 3.5rem;
            margin-bottom: 1rem;
            animation: heartbeat 1.5s infinite;
        }

        @keyframes heartbeat {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.2); }
        }

        .login-header h2 {
            margin: 0;
            font-weight: 700;
            font-size: 1.8rem;
            letter-spacing: 0.5px;
        }

        .login-header p {
            margin: 0.5rem 0 0 0;
            opacity: 0.95;
            font-size: 0.95rem;
            font-weight: 500;
        }

        /* Body */
        .login-body {
            padding: 2.5rem;
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-group label {
            display: block;
            margin-bottom: 0.75rem;
            color: #355c7d;
            font-weight: 600;
            font-size: 0.95rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .form-group input {
            width: 100%;
            padding: 0.85rem 1.2rem;
            border: 2px solid #e8e8e8;
            border-radius: 10px;
            font-size: 1rem;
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
            margin-top: 0.5rem;
            font-weight: 500;
        }

        .btn-login {
            width: 100%;
            padding: 0.95rem 1.5rem;
            background: linear-gradient(135deg, #ff6b9d 0%, #c06c84 100%);
            color: white;
            border: none;
            border-radius: 10px;
            font-weight: 600;
            font-size: 1rem;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 1rem;
            box-shadow: 0 4px 15px rgba(255, 107, 157, 0.3);
        }

        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 25px rgba(255, 107, 157, 0.4);
            background: linear-gradient(135deg, #ff5a8d 0%, #b85a73 100%);
        }

        .btn-login:active {
            transform: translateY(0);
        }

        /* Alerts */
        .alert {
            border: none;
            border-radius: 10px;
            border-left: 4px solid;
            margin-bottom: 1.5rem;
        }

        .alert-danger {
            background-color: #ffe5ec;
            color: #c2185b;
            border-left-color: #e91e63;
        }

        .alert-danger .alert-heading {
            color: #c2185b;
        }

        /* Footer */
        .login-footer {
            text-align: center;
            padding: 1.5rem 2.5rem;
            background-color: #f8f9fa;
            border-top: 1px solid #e8e8e8;
        }

        .login-footer p {
            margin: 0;
            color: #666;
            font-size: 0.95rem;
        }

        .login-footer a {
            color: #ff6b9d;
            text-decoration: none;
            font-weight: 600;
            transition: color 0.3s ease;
        }

        .login-footer a:hover {
            color: #c06c84;
            text-decoration: underline;
        }

        /* Remember me */
        .form-check {
            margin: 1.5rem 0;
        }

        .form-check-input {
            width: 1.25rem;
            height: 1.25rem;
            border: 2px solid #e8e8e8;
            border-radius: 0.35em;
            cursor: pointer;
        }

        .form-check-input:checked {
            background-color: #ff6b9d;
            border-color: #ff6b9d;
        }

        .form-check-label {
            color: #666;
            font-weight: 500;
            cursor: pointer;
            margin-left: 0.5rem;
        }

        /* Responsive */
        @media (max-width: 576px) {
            .login-container {
                max-width: 90%;
                margin: 1rem;
            }

            .login-header {
                padding: 2rem;
            }

            .login-header h2 {
                font-size: 1.5rem;
            }

            .login-body {
                padding: 2rem;
            }

            .heart {
                font-size: 20px;
            }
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

        <!-- Login Card -->
        <div class="login-container">
            <!-- Header -->
            <div class="login-header">
                <h2>Welcome Back</h2>
                <p>Admin Login Portal</p>
            </div>

            <!-- Body -->
            <div class="login-body">
                @if ($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <strong><i class="bi bi-exclamation-circle"></i> Oops!</strong>
                        @foreach ($errors->all() as $error)
                            <div>{{ $error }}</div>
                        @endforeach
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                <form method="POST" action="{{ route('admin.login') }}" id="loginForm">
                    @csrf

                    <div class="form-group">
                        <label for="email">
                            <i class="bi bi-envelope-heart"></i> Email Address
                        </label>
                        <input 
                            type="email" 
                            id="email" 
                            name="email" 
                            value="{{ old('email') }}" 
                            placeholder="you@example.com"
                            required
                            class="@error('email') is-invalid @enderror"
                            autofocus
                        >
                        @error('email')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="password">
                            <i class="bi bi-lock-heart"></i> Password
                        </label>
                        <input 
                            type="password" 
                            id="password" 
                            name="password" 
                            placeholder="Enter your password"
                            required
                            class="@error('password') is-invalid @enderror"
                        >
                        @error('password')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <button type="submit" class="btn-login">
                        <i class="bi bi-box-arrow-in-right"></i> Login
                    </button>
                </form>
            </div>

            <!-- Footer -->
            <div class="login-footer">
                <p>
                    Don't have an account? 
                    <a href="{{ route('admin.register') }}">Create one now</a>
                </p>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
