<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>💕 Celebration App - Spread Love & Joy</title>
    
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
            position: relative;
        }

        /* Animated Background */
        .animated-bg {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: 
                radial-gradient(ellipse at 20% 50%, rgba(255, 107, 157, 0.1) 0%, transparent 50%),
                radial-gradient(ellipse at 80% 80%, rgba(192, 108, 132, 0.1) 0%, transparent 50%),
                radial-gradient(ellipse at 50% 0%, rgba(42, 157, 143, 0.05) 0%, transparent 50%);
            pointer-events: none;
            z-index: 0;
            animation: bgShift 15s ease-in-out infinite;
        }

        @keyframes bgShift {
            0%, 100% { transform: translate(0, 0); }
            50% { transform: translate(20px, 20px); }
        }

        /* Main Content */
        .welcome-container {
            position: relative;
            z-index: 1;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            padding: 2rem;
        }

        /* Navigation Bar */
        .welcome-nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 3rem;
            padding: 1rem 2rem;
            background: rgba(255, 255, 255, 0.05);
            border-radius: 20px;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 107, 157, 0.2);
            animation: slideDown 0.8s ease-out;
        }

        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .welcome-logo {
            font-size: 2rem;
            font-weight: bold;
            background: linear-gradient(135deg, #ff6b9d 0%, #c06c84 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .welcome-nav-links {
            display: flex;
            gap: 2rem;
            align-items: center;
        }

        .nav-link-item {
            color: rgba(255, 255, 255, 0.8);
            text-decoration: none;
            font-weight: 500;
            transition: all 0.3s ease;
            position: relative;
        }

        .nav-link-item::after {
            content: '';
            position: absolute;
            bottom: -5px;
            left: 0;
            width: 0;
            height: 2px;
            background: linear-gradient(135deg, #ff6b9d, #c06c84);
            transition: width 0.3s ease;
        }

        .nav-link-item:hover {
            color: #ff6b9d;
        }

        .nav-link-item:hover::after {
            width: 100%;
        }

        /* Hero Section */
        .hero-section {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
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

        .hero-content {
            max-width: 800px;
            width: 100%;
        }

        .hero-emoji {
            font-size: 5rem;
            margin-bottom: 1rem;
            animation: bounce 2s ease-in-out infinite;
        }

        @keyframes bounce {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-20px); }
        }

        .hero-title {
            font-size: clamp(2.5rem, 5vw, 4.5rem);
            font-weight: 900;
            margin-bottom: 1rem;
            background: linear-gradient(135deg, #ff6b9d 0%, #c06c84 50%, #2a9d8f 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            animation: titleGlow 3s ease-in-out infinite;
        }

        @keyframes titleGlow {
            0%, 100% { filter: drop-shadow(0 0 5px rgba(255, 107, 157, 0.3)); }
            50% { filter: drop-shadow(0 0 20px rgba(255, 107, 157, 0.6)); }
        }

        .hero-subtitle {
            font-size: 1.3rem;
            color: rgba(255, 255, 255, 0.85);
            margin-bottom: 2rem;
            line-height: 1.8;
        }

        .hero-description {
            font-size: 1.05rem;
            color: rgba(255, 255, 255, 0.75);
            margin-bottom: 3rem;
            line-height: 1.8;
        }

        /* CTA Buttons */
        .cta-buttons {
            display: flex;
            gap: 1.5rem;
            justify-content: center;
            flex-wrap: wrap;
            margin-bottom: 3rem;
        }

        .btn-primary-love {
            padding: 1rem 2.5rem;
            font-size: 1.1rem;
            font-weight: 600;
            border: none;
            border-radius: 50px;
            background: linear-gradient(135deg, #ff6b9d 0%, #c06c84 100%);
            color: white;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
            position: relative;
            overflow: hidden;
            box-shadow: 0 10px 25px rgba(255, 107, 157, 0.3);
        }

        .btn-primary-love::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 0;
            height: 0;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.3);
            transform: translate(-50%, -50%);
            transition: width 0.6s, height 0.6s;
        }

        .btn-primary-love:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 35px rgba(255, 107, 157, 0.5);
        }

        .btn-primary-love:active::before {
            width: 300px;
            height: 300px;
        }

        .btn-secondary-love {
            padding: 1rem 2.5rem;
            font-size: 1.1rem;
            font-weight: 600;
            border: 2px solid rgba(255, 107, 157, 0.5);
            border-radius: 50px;
            background: transparent;
            color: #ff6b9d;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
        }

        .btn-secondary-love:hover {
            background: rgba(255, 107, 157, 0.1);
            border-color: #ff6b9d;
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(255, 107, 157, 0.2);
        }

        /* Features Grid */
        .features-section {
            margin-top: 4rem;
            padding: 3rem 2rem;
            background: rgba(255, 255, 255, 0.03);
            border-radius: 30px;
            border: 1px solid rgba(255, 107, 157, 0.2);
            backdrop-filter: blur(20px);
            animation: fadeInUp 1.2s ease-out;
        }

        .features-title {
            text-align: center;
            font-size: 2rem;
            font-weight: 700;
            color: white;
            margin-bottom: 3rem;
        }

        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 2rem;
        }

        .feature-card {
            padding: 2rem;
            border-radius: 20px;
            background: linear-gradient(135deg, rgba(255, 107, 157, 0.1) 0%, rgba(192, 108, 132, 0.1) 100%);
            border: 1px solid rgba(255, 107, 157, 0.3);
            transition: all 0.3s ease;
            cursor: pointer;
            text-align: center;
        }

        .feature-card:hover {
            transform: translateY(-10px);
            background: linear-gradient(135deg, rgba(255, 107, 157, 0.15) 0%, rgba(192, 108, 132, 0.15) 100%);
            border-color: rgba(255, 107, 157, 0.6);
            box-shadow: 0 20px 40px rgba(255, 107, 157, 0.2);
        }

        .feature-icon {
            font-size: 3rem;
            margin-bottom: 1rem;
            animation: floatIcon 3s ease-in-out infinite;
        }

        @keyframes floatIcon {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-10px); }
        }

        .feature-title {
            font-size: 1.3rem;
            font-weight: 700;
            color: white;
            margin-bottom: 0.5rem;
        }

        .feature-description {
            color: rgba(255, 255, 255, 0.8);
            line-height: 1.6;
        }

        /* Celebration Types */
        .celebration-types {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
            margin-top: 2rem;
        }

        .celebration-type {
            padding: 1.5rem;
            border-radius: 15px;
            background: rgba(255, 255, 255, 0.08);
            border: 1px solid rgba(255, 107, 157, 0.3);
            cursor: pointer;
            transition: all 0.3s ease;
            text-align: center;
            text-decoration: none;
            display: block;
            color: inherit;
        }

        .celebration-type:hover {
            background: rgba(255, 107, 157, 0.15);
            transform: scale(1.05);
        }

        .celebration-emoji {
            font-size: 2.5rem;
            margin-bottom: 0.5rem;
        }

        .celebration-name {
            font-size: 1.1rem;
            font-weight: 600;
            color: white;
        }

        /* Footer */
        .welcome-footer {
            text-align: center;
            padding: 2rem;
            color: rgba(255, 255, 255, 0.6);
            border-top: 1px solid rgba(255, 107, 157, 0.2);
            margin-top: 4rem;
            animation: fadeInUp 1.5s ease-out;
        }

        .footer-text {
            margin-bottom: 1rem;
        }

        .social-links {
            display: flex;
            justify-content: center;
            gap: 1rem;
            margin-top: 1rem;
        }

        .social-icon {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: rgba(255, 107, 157, 0.2);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #ff6b9d;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
        }

        .social-icon:hover {
            background: linear-gradient(135deg, #ff6b9d 0%, #c06c84 100%);
            color: white;
            transform: translateY(-5px);
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .welcome-nav {
                flex-direction: column;
                gap: 1rem;
            }

            .welcome-nav-links {
                flex-direction: column;
                gap: 0.5rem;
            }

            .hero-emoji {
                font-size: 3.5rem;
            }

            .cta-buttons {
                flex-direction: column;
                width: 100%;
            }

            .btn-primary-love,
            .btn-secondary-love {
                width: 100%;
            }

            .features-grid {
                grid-template-columns: 1fr;
            }

            .celebration-types {
                grid-template-columns: repeat(2, 1fr);
            }
        }
    </style>
</head>
<body>
    <!-- Animated Background -->
    <div class="animated-bg"></div>
    
    <!-- Floating Hearts Background -->
    <div class="love-hearts-bg"></div>

    <!-- Main Container -->
    <div class="welcome-container">
        <!-- Navigation -->
        <nav class="welcome-nav">
            <div class="welcome-logo">
                <i class="bi bi-heart-fill"></i> CelebrationHub
            </div>
            <div class="welcome-nav-links">
                <a href="#features" class="nav-link-item">Features</a>
                <a href="#celebrations" class="nav-link-item">Celebrations</a>
                @if(auth('admin')->check())
                    <a href="{{ route('admin.dashboard') }}" class="nav-link-item">Dashboard</a>
                @else
                    <a href="{{ route('admin.login') }}" class="nav-link-item">Admin Login</a>
                @endif
            </div>
        </nav>

        <!-- Hero Section -->
        <div class="hero-section">
            <div class="hero-content">
                <div class="hero-emoji">💕</div>
                <h1 class="hero-title">Celebrate Love & Joy</h1>
                <p class="hero-subtitle">Create beautiful, memorable celebrations for every special moment</p>
                <p class="hero-description">
                    Whether it's a birthday, anniversary, Valentine's Day, or any special occasion, 
                    make it unforgettable with our premium celebration platform.
                </p>

                <!-- CTA Buttons -->
                <div class="cta-buttons">
                    @if(auth('admin')->check())
                        <a href="{{ route('admin.dashboard') }}" class="btn-primary-love">
                            <i class="bi bi-speedometer2"></i> Go to Dashboard
                        </a>
                    @else
                        <a href="{{ route('admin.login') }}" class="btn-primary-love">
                            <i class="bi bi-box-arrow-in-right"></i> Get Started
                        </a>
                        <a href="{{ route('admin.login') }}" class="btn-secondary-love">
                            <i class="bi bi-question-circle"></i> Learn More
                        </a>
                    @endif
                </div>

                <!-- Features Section -->
                <div class="features-section" id="features">
                    <h2 class="features-title">✨ Why Choose Us?</h2>
                    
                    <div class="features-grid">
                        <div class="feature-card">
                            <div class="feature-icon">🎨</div>
                            <h3 class="feature-title">Beautiful Design</h3>
                            <p class="feature-description">Premium, love-themed interfaces with smooth animations and delightful interactions</p>
                        </div>
                        <div class="feature-card">
                            <div class="feature-icon">💾</div>
                            <h3 class="feature-title">Easy Management</h3>
                            <p class="feature-description">Simple admin panel to create, edit, and manage all your celebrations</p>
                        </div>
                        <div class="feature-card">
                            <div class="feature-icon">📱</div>
                            <h3 class="feature-title">Fully Responsive</h3>
                            <p class="feature-description">Works perfectly on all devices - desktop, tablet, and mobile</p>
                        </div>
                        <div class="feature-card">
                            <div class="feature-icon">🔐</div>
                            <h3 class="feature-title">Secure & Reliable</h3>
                            <p class="feature-description">Your celebrations are safe with our secure authentication system</p>
                        </div>
                        <div class="feature-card">
                            <div class="feature-icon">💝</div>
                            <h3 class="feature-title">Personalized Touch</h3>
                            <p class="feature-description">Customize every detail to match your unique celebration style</p>
                        </div>
                        <div class="feature-card">
                            <div class="feature-icon">✨</div>
                            <h3 class="feature-title">Premium Animations</h3>
                            <p class="feature-description">Smooth, delightful animations that bring your celebrations to life</p>
                        </div>
                    </div>
                </div>

                <!-- Celebration Types -->
                <div style="margin-top: 4rem;">
                    <h2 class="features-title" id="celebrations">🎉 Celebrate Any Occasion</h2>
                    <div class="celebration-types">
                        <a href="{{ route('celebrate.create', 'birthday') }}" class="celebration-type">
                            <div class="celebration-emoji">🎂</div>
                            <div class="celebration-name">Birthday</div>
                        </a>
                        <a href="{{ route('celebrate.create', 'anniversary') }}" class="celebration-type">
                            <div class="celebration-emoji">�</div>
                            <div class="celebration-name">Anniversary</div>
                        </a>
                        <a href="{{ route('celebrate.create', 'valentine') }}" class="celebration-type">
                            <div class="celebration-emoji">💕</div>
                            <div class="celebration-name">Valentine's Day</div>
                        </a>
                        <a href="{{ route('celebrate.create', 'wedding') }}" class="celebration-type">
                            <div class="celebration-emoji">💍</div>
                            <div class="celebration-name">Wedding</div>
                        </a>
                        <a href="{{ route('celebrate.create', 'engagement') }}" class="celebration-type">
                            <div class="celebration-emoji">💎</div>
                            <div class="celebration-name">Engagement</div>
                        </a>
                        <a href="{{ route('celebrate.create', 'graduation') }}" class="celebration-type">
                            <div class="celebration-emoji">🎓</div>
                            <div class="celebration-name">Graduation</div>
                        </a>
                        <a href="{{ route('celebrate.create', 'promotion') }}" class="celebration-type">
                            <div class="celebration-emoji">🚀</div>
                            <div class="celebration-name">Promotion</div>
                        </a>
                        <a href="{{ route('celebrate.create', 'baby_shower') }}" class="celebration-type">
                            <div class="celebration-emoji">👶</div>
                            <div class="celebration-name">Baby Shower</div>
                        </a>
                        <a href="{{ route('celebrate.create', 'retirement') }}" class="celebration-type">
                            <div class="celebration-emoji">🏖️</div>
                            <div class="celebration-name">Retirement</div>
                        </a>
                        <a href="{{ route('celebrate.create', 'mother_day') }}" class="celebration-type">
                            <div class="celebration-emoji">👩</div>
                            <div class="celebration-name">Mother's Day</div>
                        </a>
                        <a href="{{ route('celebrate.create', 'father_day') }}" class="celebration-type">
                            <div class="celebration-emoji">👨</div>
                            <div class="celebration-name">Father's Day</div>
                        </a>
                        <a href="{{ route('celebrate.create', 'christmas') }}" class="celebration-type">
                            <div class="celebration-emoji">🎄</div>
                            <div class="celebration-name">Christmas</div>
                        </a>
                        <a href="{{ route('celebrate.create', 'new_year') }}" class="celebration-type">
                            <div class="celebration-emoji">🎆</div>
                            <div class="celebration-name">New Year</div>
                        </a>
                        <a href="{{ route('celebrate.create', 'other') }}" class="celebration-type">
                            <div class="celebration-emoji">🎊</div>
                            <div class="celebration-name">Any Occasion</div>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Footer -->
        <footer class="welcome-footer">
            <div class="footer-text">
                <p>Made with <i class="bi bi-heart-fill" style="color: #ff6b9d;"></i> for your special moments</p>
            </div>
            <div class="social-links">
                <a href="#" class="social-icon" title="Facebook">
                    <i class="bi bi-facebook"></i>
                </a>
                <a href="#" class="social-icon" title="Instagram">
                    <i class="bi bi-instagram"></i>
                </a>
                <a href="#" class="social-icon" title="Twitter">
                    <i class="bi bi-twitter"></i>
                </a>
                <a href="#" class="social-icon" title="LinkedIn">
                    <i class="bi bi-linkedin"></i>
                </a>
            </div>
            <div class="footer-text" style="margin-top: 2rem; font-size: 0.9rem;">
                <p>&copy; 2026 CelebrationHub. All rights reserved. Spreading love around the world 💕</p>
            </div>
        </footer>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Love Theme JS -->
    <script src="{{ asset('js/love-theme.js') }}"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Initialize floating hearts
            if (window.LoveTheme) {
                LoveTheme.createFloatingHearts();
            }

            // Add hover effects to feature cards
            document.querySelectorAll('.feature-card').forEach(card => {
                card.addEventListener('click', function() {
                    if (window.LoveTheme) {
                        LoveTheme.addPulse(this);
                    }
                });
            });

            // Add hover effects to celebration types
            document.querySelectorAll('.celebration-type').forEach(card => {
                card.addEventListener('mouseenter', function() {
                    if (window.LoveTheme) {
                        LoveTheme.addSparkle(this);
                    }
                });
            });

            // Smooth scroll for navigation links
            document.querySelectorAll('a[href^="#"]').forEach(anchor => {
                anchor.addEventListener('click', function(e) {
                    const href = this.getAttribute('href');
                    if (href !== '#') {
                        e.preventDefault();
                        const target = document.querySelector(href);
                        if (target) {
                            target.scrollIntoView({ behavior: 'smooth' });
                        }
                    }
                });
            });

            // Add ripple effect to buttons
            document.querySelectorAll('.btn-primary-love, .btn-secondary-love').forEach(btn => {
                btn.addEventListener('click', function(e) {
                    const ripple = document.createElement('span');
                    const rect = this.getBoundingClientRect();
                    const size = Math.max(rect.width, rect.height);
                    const x = e.clientX - rect.left - size / 2;
                    const y = e.clientY - rect.top - size / 2;
                    
                    ripple.style.cssText = `
                        position: absolute;
                        width: ${size}px;
                        height: ${size}px;
                        background: rgba(255, 255, 255, 0.5);
                        border-radius: 50%;
                        left: ${x}px;
                        top: ${y}px;
                        pointer-events: none;
                        animation: ripple 0.6s ease-out;
                    `;
                    
                    this.style.position = 'relative';
                    this.style.overflow = 'hidden';
                    this.appendChild(ripple);
                    
                    setTimeout(() => ripple.remove(), 600);
                });
            });
        });

        // Ripple animation
        const style = document.createElement('style');
        style.textContent = `
            @keyframes ripple {
                to {
                    transform: scale(4);
                    opacity: 0;
                }
            }
        `;
        document.head.appendChild(style);
    </script>
</body>
</html>
