<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thank You! - Your Celebration is Ready 💕</title>
    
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
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;
        }

        /* Confetti Animation */
        .confetti {
            position: fixed;
            width: 10px;
            height: 10px;
            pointer-events: none;
        }

        .confetti-piece {
            animation: fall linear forwards;
        }

        @keyframes fall {
            to {
                transform: translateY(100vh) rotate(360deg);
                opacity: 0;
            }
        }

        /* Thank You Container */
        .thank-you-container {
            max-width: 700px;
            width: 100%;
            text-align: center;
            animation: scaleIn 0.6s cubic-bezier(0.34, 1.56, 0.64, 1);
        }

        @keyframes scaleIn {
            from {
                opacity: 0;
                transform: scale(0.8);
            }
            to {
                opacity: 1;
                transform: scale(1);
            }
        }

        /* Main Icon */
        .thank-you-emoji {
            font-size: 6rem;
            margin-bottom: 1.5rem;
            display: inline-block;
            animation: floatBounce 2s ease-in-out infinite;
        }

        @keyframes floatBounce {
            0%, 100% {
                transform: translateY(0) scale(1);
            }
            50% {
                transform: translateY(-30px) scale(1.15);
            }
        }

        /* Main Title */
        .thank-you-title {
            font-size: 3rem;
            font-weight: 900;
            background: linear-gradient(135deg, #ff6b9d 0%, #c06c84 50%, #2a9d8f 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 1rem;
            animation: fadeInDown 0.8s ease-out;
        }

        @keyframes fadeInDown {
            from {
                opacity: 0;
                transform: translateY(-30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Celebration Type */
        .celebration-badge {
            display: inline-block;
            background: linear-gradient(135deg, rgba(255, 107, 157, 0.2), rgba(192, 108, 132, 0.2));
            border: 2px solid rgba(255, 107, 157, 0.5);
            border-radius: 50px;
            padding: 0.75rem 2rem;
            margin-bottom: 1.5rem;
            color: #ff6b9d;
            font-weight: 600;
            font-size: 1.1rem;
            animation: fadeInUp 0.8s ease-out 0.2s both;
        }

        /* Messages */
        .thank-you-message {
            font-size: 1.3rem;
            color: rgba(255, 255, 255, 0.9);
            margin-bottom: 1rem;
            line-height: 1.8;
            animation: fadeInUp 0.8s ease-out 0.3s both;
        }

        .thank-you-description {
            font-size: 1.1rem;
            color: rgba(255, 255, 255, 0.75);
            margin-bottom: 2rem;
            line-height: 1.8;
            animation: fadeInUp 0.8s ease-out 0.4s both;
        }

        /* Order Details Card */
        .order-details {
            background: rgba(255, 255, 255, 0.08);
            border: 1px solid rgba(255, 107, 157, 0.3);
            border-radius: 20px;
            padding: 2rem;
            margin: 2rem 0;
            backdrop-filter: blur(20px);
            animation: fadeInUp 0.8s ease-out 0.5s both;
        }

        .detail-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0.75rem 0;
            border-bottom: 1px solid rgba(255, 107, 157, 0.2);
        }

        .detail-row:last-child {
            border-bottom: none;
        }

        .detail-label {
            color: rgba(255, 255, 255, 0.7);
            font-weight: 500;
        }

        .detail-value {
            color: #ff6b9d;
            font-weight: 600;
        }

        /* Action Buttons */
        .action-buttons {
            display: flex;
            gap: 1rem;
            justify-content: center;
            flex-wrap: wrap;
            margin-top: 2rem;
            animation: fadeInUp 0.8s ease-out 0.6s both;
        }

        .btn-primary-love {
            padding: 0.9rem 2rem;
            font-size: 1rem;
            font-weight: 600;
            border: none;
            border-radius: 50px;
            background: linear-gradient(135deg, #ff6b9d 0%, #c06c84 100%);
            color: white;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            box-shadow: 0 10px 25px rgba(255, 107, 157, 0.3);
        }

        .btn-primary-love:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 35px rgba(255, 107, 157, 0.5);
            color: white;
            text-decoration: none;
        }

        .btn-secondary-love {
            padding: 0.9rem 2rem;
            font-size: 1rem;
            font-weight: 600;
            border: 2px solid rgba(255, 107, 157, 0.5);
            border-radius: 50px;
            background: transparent;
            color: #ff6b9d;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }

        .btn-secondary-love:hover {
            background: rgba(255, 107, 157, 0.15);
            border-color: #ff6b9d;
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(255, 107, 157, 0.2);
            color: #ff6b9d;
            text-decoration: none;
        }

        /* Hearts Background */
        .hearts-bg {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
            z-index: -1;
            opacity: 0.3;
        }

        .heart {
            position: absolute;
            animation: float 6s ease-in-out infinite;
        }

        @keyframes float {
            0%, 100% {
                transform: translateY(0) scale(1);
            }
            50% {
                transform: translateY(-20px) scale(1.1);
            }
        }

        /* Responsive */
        @media (max-width: 768px) {
            .thank-you-title {
                font-size: 2rem;
            }

            .thank-you-emoji {
                font-size: 4rem;
            }

            .action-buttons {
                flex-direction: column;
            }

            .btn-primary-love,
            .btn-secondary-love {
                width: 100%;
                justify-content: center;
            }

            .detail-row {
                flex-direction: column;
                align-items: flex-start;
                gap: 0.5rem;
            }
        }
    </style>
</head>
<body>
    <!-- Hearts Background -->
    <div class="hearts-bg" id="heartsContainer"></div>

    <!-- Thank You Container -->
    <div class="thank-you-container">
        <!-- Celebration Emoji -->
        <div class="thank-you-emoji">{!! explode(' ', $celebrationLabel)[0] !!}</div>

        <!-- Main Title -->
        <h1 class="thank-you-title">Thank You!</h1>

        <!-- Celebration Badge -->
        <div class="celebration-badge">
            {{ $celebrationLabel }}
        </div>

        <!-- Main Message -->
        <div class="thank-you-message">
            🎉 Your celebration has been registered successfully! 🎉
        </div>

        <!-- Description -->
        <div class="thank-you-description">
            We're thrilled to be part of your special moment. Our team will review your request and get back to you shortly with all the exciting details!
        </div>

        <!-- Order Details -->
        <div class="order-details">
            <div class="detail-row">
                <span class="detail-label"><i class="bi bi-hash"></i> Order ID</span>
                <span class="detail-value">#{{ $order->id }}</span>
            </div>
            <div class="detail-row">
                <span class="detail-label"><i class="bi bi-person"></i> Name</span>
                <span class="detail-value">{{ $order->name }}</span>
            </div>
            <div class="detail-row">
                <span class="detail-label"><i class="bi bi-envelope"></i> Email</span>
                <span class="detail-value">{{ $order->email }}</span>
            </div>
            <div class="detail-row">
                <span class="detail-label"><i class="bi bi-calendar-event"></i> Celebration Date</span>
                <span class="detail-value">{{ $order->celebration_date->format('M d, Y') }}</span>
            </div>
            <div class="detail-row">
                <span class="detail-label"><i class="bi bi-credit-card"></i> Budget</span>
                <span class="detail-value">${{ number_format($order->amount, 2) }}</span>
            </div>
            <div class="detail-row">
                <span class="detail-label"><i class="bi bi-hourglass-split"></i> Status</span>
                <span class="detail-value">
                    <span class="badge bg-warning" style="color: white;">
                        <i class="bi bi-hourglass-top"></i> Pending Review
                    </span>
                </span>
            </div>
        </div>

        <!-- Additional Message -->
        <div class="thank-you-description" style="margin-top: 2rem; font-size: 1rem;">
            A confirmation email has been sent to <strong>{{ $order->email }}</strong>. <br>
            Keep an eye on your inbox for updates! 💌
        </div>

        <!-- Action Buttons -->
        <div class="action-buttons">
            <a href="/" class="btn-primary-love">
                <i class="bi bi-house-heart-fill"></i> Back to Home
            </a>
            <a href="mailto:{{ $order->email }}" class="btn-secondary-love">
                <i class="bi bi-envelope-check"></i> Check Email
            </a>
        </div>

        <!-- Additional Info -->
        <div style="margin-top: 3rem; padding: 1.5rem; background: rgba(255, 107, 157, 0.1); border-radius: 15px; border-left: 4px solid #ff6b9d;">
            <p style="color: rgba(255, 255, 255, 0.8); margin: 0;">
                <i class="bi bi-info-circle-fill"></i> <strong>Next Steps:</strong> <br>
                Our team will review your celebration request within 24 hours and send you a personalized package with all the details!
            </p>
        </div>
    </div>

    <script>
        // Generate floating hearts
        function generateHearts() {
            const container = document.getElementById('heartsContainer');
            const hearts = ['💕', '💖', '💗', '💝', '💘', '💞'];
            
            for (let i = 0; i < 20; i++) {
                const heart = document.createElement('div');
                heart.textContent = hearts[Math.floor(Math.random() * hearts.length)];
                heart.className = 'heart';
                heart.style.left = Math.random() * 100 + '%';
                heart.style.top = Math.random() * 100 + '%';
                heart.style.fontSize = (Math.random() * 30 + 10) + 'px';
                heart.style.animationDuration = (Math.random() * 4 + 4) + 's';
                heart.style.animationDelay = Math.random() * 2 + 's';
                container.appendChild(heart);
            }
        }

        // Create confetti
        function createConfetti() {
            const colors = ['#ff6b9d', '#c06c84', '#2a9d8f', '#ff9999', '#ffb3ba'];
            const confettiCount = 50;

            for (let i = 0; i < confettiCount; i++) {
                const confetti = document.createElement('div');
                confetti.className = 'confetti confetti-piece';
                confetti.style.left = Math.random() * 100 + '%';
                confetti.style.top = '-10px';
                confetti.style.backgroundColor = colors[Math.floor(Math.random() * colors.length)];
                confetti.style.animationDuration = (Math.random() * 2 + 2) + 's';
                confetti.style.animationDelay = Math.random() * 0.5 + 's';
                document.body.appendChild(confetti);

                setTimeout(() => confetti.remove(), 5000);
            }
        }

        // Initialize
        document.addEventListener('DOMContentLoaded', function() {
            generateHearts();
            createConfetti();
            // Create more confetti every 2 seconds for 8 seconds
            let count = 0;
            const interval = setInterval(() => {
                createConfetti();
                count++;
                if (count >= 3) clearInterval(interval);
            }, 2000);
        });
    </script>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
