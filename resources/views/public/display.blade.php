<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.5, user-scalable=yes">
    <title>Your Special Celebration ✨</title>
    <link href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@400;700&family=Quicksand:wght@300;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <script src="https://cdn.jsdelivr.net/npm/canvas-confetti@1"></script>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --primary-color: #ff6b9d;
            --secondary-color: #c44569;
            --accent-color: #ffd700;
        }

        body {
            font-family: 'Quicksand', sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
        }

        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: radial-gradient(circle at 20% 50%, rgba(255, 255, 255, 0.1), transparent 50%),
                        radial-gradient(circle at 80% 80%, rgba(255, 255, 255, 0.1), transparent 50%);
            pointer-events: none;
            z-index: 1;
            animation: gradientShift 15s ease infinite;
        }

        @keyframes gradientShift {
            0% { background-position: 0% 0%; }
            50% { background-position: 100% 100%; }
            100% { background-position: 0% 0%; }
        }

        .container {
            position: relative;
            z-index: 10;
            max-width: 600px;
            width: 90%;
            margin: auto;
        }

        /* Loading State */
        .loading-screen {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            text-align: center;
            opacity: 1;
            transition: opacity 0.8s ease-out;
        }

        .loading-screen.hidden {
            opacity: 0;
            pointer-events: none;
        }

        .emoji-animator {
            font-size: 80px;
            margin-bottom: 30px;
            animation: bounce 1s ease-in-out infinite;
        }

        @keyframes bounce {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-30px); }
        }

        .spinner {
            position: relative;
            width: 80px;
            height: 80px;
            margin: 0 auto 30px;
        }

        .spinner::before {
            content: '';
            position: absolute;
            top: 10%;
            left: 10%;
            width: 80%;
            height: 80%;
            border: 4px solid rgba(255, 255, 255, 0.3);
            border-top: 4px solid white;
            border-radius: 50%;
            animation: spin 2s linear infinite;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }

        .loading-text {
            color: white;
            font-size: 24px;
            font-weight: 700;
            text-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
            animation: pulse 2s ease-in-out infinite;
        }

        @keyframes pulse {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.7; }
        }

        /* Content Display */
        .content-screen {
            opacity: 0;
            transition: opacity 0.8s ease-out;
            pointer-events: none;
        }

        .content-screen.visible {
            opacity: 1;
            pointer-events: all;
        }

        .card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 30px;
            padding: 50px 30px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            text-align: center;
        }

        .user-greeting {
            font-size: 18px;
            color: var(--primary-color);
            font-weight: 600;
            margin-bottom: 20px;
            letter-spacing: 1px;
        }

        .love-message {
            font-size: 32px;
            font-weight: 700;
            color: #333;
            line-height: 1.4;
            margin: 30px 0;
            font-family: 'Dancing Script', cursive;
            color: var(--primary-color);
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            animation: fadeInScale 0.8s ease-out;
        }

        @keyframes fadeInScale {
            from {
                opacity: 0;
                transform: scale(0.95);
            }
            to {
                opacity: 1;
                transform: scale(1);
            }
        }

        .button-group {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            justify-content: center;
            margin-top: 40px;
        }

        .btn {
            padding: 12px 24px;
            border: none;
            border-radius: 50px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
            letter-spacing: 0.5px;
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: white;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
        }

        .btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.3);
            color: white;
        }

        .btn-emoji {
            background: white;
            border: 2px solid var(--primary-color);
            font-size: 24px;
            padding: 10px 16px;
            min-width: 50px;
            min-height: 50px;
            border-radius: 15px;
        }

        .btn-emoji:hover {
            transform: scale(1.2) rotate(10deg);
            background: var(--accent-color);
        }

        /* Particle Animation */
        .particles {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
            z-index: 5;
        }

        .particle {
            position: absolute;
            pointer-events: none;
        }

        .particle-heart {
            font-size: 24px;
            animation: float-up 3s ease-out forwards;
            opacity: 0.8;
        }

        @keyframes float-up {
            0% {
                transform: translateY(0) translateX(0) scale(1);
                opacity: 1;
            }
            100% {
                transform: translateY(-100vh) translateX(var(--tx)) scale(0);
                opacity: 0;
            }
        }

        /* Toast Notification */
        .toast {
            position: fixed;
            bottom: 30px;
            right: 30px;
            background: white;
            padding: 20px 30px;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
            font-weight: 600;
            color: var(--primary-color);
            animation: slideIn 0.3s ease-out, slideOut 0.3s ease-out 2.7s forwards;
            z-index: 100;
            max-width: 300px;
            text-align: center;
        }

        @keyframes slideIn {
            from {
                transform: translateX(400px);
                opacity: 0;
            }
            to {
                transform: translateX(0);
                opacity: 1;
            }
        }

        @keyframes slideOut {
            from {
                transform: translateX(0);
                opacity: 1;
            }
            to {
                transform: translateX(400px);
                opacity: 0;
            }
        }

        /* Responsive */
        @media (max-width: 768px) {
            .card {
                padding: 30px 20px;
            }

            .love-message {
                font-size: 24px;
            }

            .button-group {
                margin-top: 30px;
            }

            .toast {
                bottom: 20px;
                right: 20px;
                left: 20px;
                max-width: none;
            }
        }

        @media (max-width: 480px) {
            .emoji-animator {
                font-size: 60px;
            }

            .loading-text {
                font-size: 18px;
            }

            .love-message {
                font-size: 20px;
            }

            .btn {
                padding: 10px 20px;
                font-size: 14px;
            }

            .container {
                width: 95%;
            }
        }

        /* Message transition */
        .message-transition {
            animation: messageSwap 0.6s ease-in-out;
        }

        @keyframes messageSwap {
            0% {
                opacity: 1;
                transform: scale(1);
            }
            50% {
                opacity: 0;
                transform: scale(0.95);
            }
            100% {
                opacity: 1;
                transform: scale(1);
            }
        }

        .confetti-canvas {
            position: fixed;
            top: 0;
            left: 0;
            z-index: 8;
        }
    </style>
</head>
<body>
    <canvas class="confetti-canvas"></canvas>
    <div class="particles"></div>

    <div class="container">
        <!-- Loading Screen -->
        <div class="loading-screen" id="loadingScreen">
            <div class="spinner"></div>
            <div class="emoji-animator" id="emojiAnimator">🎉</div>
            <div class="loading-text">Creating Your Special Moment...</div>
        </div>

        <!-- Content Screen -->
        <div class="content-screen" id="contentScreen">
            <div class="card">
                <div class="user-greeting" id="userGreeting"></div>
                <div class="love-message" id="loveMessage"></div>
                
                <div class="button-group">
                    <button class="btn btn-primary" onclick="sendMoreLove()">
                        💌 Send More Love
                    </button>
                </div>

                <div class="button-group" style="margin-top: 30px;">
                    <button class="btn btn-emoji" onclick="showReaction('❤️', 'Love')">❤️</button>
                    <button class="btn btn-emoji" onclick="showReaction('😍', 'Amaze')">😍</button>
                    <button class="btn btn-emoji" onclick="showReaction('🥰', 'Care')">🥰</button>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Configuration
        const config = {
            loadingDuration: 3000,
            emojis: ['🎉', '🥳', '✨', '💖', '⭐', '🎈'],
            primaryColor: '#ff6b9d',
            secondaryColor: '#c44569',
            accentColor: '#ffd700'
        };

        const loveMessages = [
            "You are the reason my heart smiles every single day 💕",
            "You make my world brighter every day ❤️",
            "You are my dream come true 💫",
            "Every moment with you is pure magic ✨",
            "You are the love of my life 💕",
            "Your smile lights up my entire world 😊",
            "I love you more with every passing day 💖",
            "You make ordinary moments feel extraordinary 🌟",
            "My heart belongs completely to you ❤️",
            "You are my forever and always 💑"
        ];

        // Get URL parameters
        function getUrlParameter(name) {
            const params = new URLSearchParams(window.location.search);
            return params.get(name) ? decodeURIComponent(params.get(name)) : null;
        }

        // Initialize
        function init() {
            // Handle color parameter
            const colorParam = getUrlParameter('color');
            if (colorParam) {
                applyTheme(colorParam);
            }

            // Start loading animation
            startLoadingAnimation();

            // Auto transition after loading duration
            setTimeout(() => {
                transitionToContent();
            }, config.loadingDuration);
        }

        // Apply theme color
        function applyTheme(color) {
            const colorMap = {
                'pink': { primary: '#ff6b9d', secondary: '#c44569', accent: '#ffd700' },
                'purple': { primary: '#9c27b0', secondary: '#6a1b9a', accent: '#ffd700' },
                'red': { primary: '#f44336', secondary: '#d32f2f', accent: '#ffd700' },
                'blue': { primary: '#2196f3', secondary: '#1565c0', accent: '#ffd700' },
                'green': { primary: '#4caf50', secondary: '#2e7d32', accent: '#ffd700' },
            };

            const theme = colorMap[color] || colorMap['pink'];
            document.documentElement.style.setProperty('--primary-color', theme.primary);
            document.documentElement.style.setProperty('--secondary-color', theme.secondary);
            document.documentElement.style.setProperty('--accent-color', theme.accent);

            // Update body gradient
            document.body.style.background = `linear-gradient(135deg, ${theme.primary}, ${theme.secondary})`;
        }

        // Emoji animation during loading
        let emojiIndex = 0;
        function startLoadingAnimation() {
            const emojiEl = document.getElementById('emojiAnimator');
            setInterval(() => {
                emojiIndex = (emojiIndex + 1) % config.emojis.length;
                emojiEl.textContent = config.emojis[emojiIndex];
            }, 300);
        }

        // Transition from loading to content
        function transitionToContent() {
            const loadingScreen = document.getElementById('loadingScreen');
            const contentScreen = document.getElementById('contentScreen');

            loadingScreen.classList.add('hidden');
            contentScreen.classList.add('visible');

            // Display messages
            displayMessages();

            // Trigger confetti
            triggerConfetti();

            // Start particle animation
            startParticleAnimation();
        }

        // Display user greeting and love message
        function displayMessages() {
            const userName = getUrlParameter('user') || null;
            const customMessage = getUrlParameter('love') || null;

            const userGreetingEl = document.getElementById('userGreeting');
            const loveMessageEl = document.getElementById('loveMessage');

            if (userName) {
                userGreetingEl.textContent = `For ${userName} 💕`;
            }

            const message = customMessage || loveMessages[0];
            loveMessageEl.textContent = message;
        }

        // Send more love - random message
        function sendMoreLove() {
            const loveMessageEl = document.getElementById('loveMessage');
            loveMessageEl.classList.remove('message-transition');

            // Trigger reflow to restart animation
            void loveMessageEl.offsetWidth;

            const randomMessage = loveMessages[Math.floor(Math.random() * loveMessages.length)];
            loveMessageEl.classList.add('message-transition');
            loveMessageEl.textContent = randomMessage;

            // Trigger confetti
            triggerConfetti();

            // Create particles
            createHeartParticles(5);
        }

        // Show emoji reaction
        function showReaction(emoji, label) {
            // Create toast
            const toast = document.createElement('div');
            toast.className = 'toast';
            toast.textContent = `${emoji} ${label}!`;
            document.body.appendChild(toast);

            setTimeout(() => {
                toast.remove();
            }, 3000);

            // Create particles
            createHeartParticles(3);

            // Mini confetti
            triggerConfetti(100);
        }

        // Confetti animation
        function triggerConfetti(count = 200) {
            confetti({
                particleCount: count,
                spread: 70,
                origin: { y: 0.6 },
                colors: [
                    document.documentElement.style.getPropertyValue('--primary-color') || '#ff6b9d',
                    document.documentElement.style.getPropertyValue('--secondary-color') || '#c44569',
                    '#fff',
                    '#ffd700',
                    '#ff1493',
                    '#00ced1'
                ]
            });
        }

        // Create floating heart particles
        function createHeartParticles(count = 10) {
            const particlesContainer = document.querySelector('.particles');

            for (let i = 0; i < count; i++) {
                const particle = document.createElement('div');
                particle.className = 'particle particle-heart';
                particle.textContent = '❤️';

                const startX = Math.random() * window.innerWidth;
                const startY = window.innerHeight / 2;

                particle.style.left = startX + 'px';
                particle.style.top = startY + 'px';

                const tx = (Math.random() - 0.5) * 200;
                particle.style.setProperty('--tx', tx + 'px');

                particlesContainer.appendChild(particle);

                setTimeout(() => {
                    particle.remove();
                }, 3000);
            }
        }

        // Start continuous particle animation
        function startParticleAnimation() {
            setInterval(() => {
                if (Math.random() < 0.3) {
                    createHeartParticles(1);
                }
            }, 800);
        }

        // Initialize on load
        window.addEventListener('DOMContentLoaded', init);

        // Handle browser back button gracefully
        window.addEventListener('beforeunload', () => {
            confetti.reset();
        });
    </script>
</body>
</html>
