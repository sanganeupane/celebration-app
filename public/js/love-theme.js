// Love Theme JavaScript for Admin Panel
// Premium Dynamic Love Animations and Interactions

document.addEventListener('DOMContentLoaded', function() {
    // Initialize Love Theme
    initLoveTheme();
});

function initLoveTheme() {
    // Create floating hearts background
    createFloatingHearts();

    // Add love animations to buttons
    animateButtons();

    // Add hover effects to cards
    animateCards();

    // Add sparkle effects to special elements
    addSparkles();

    // Initialize premium interactions
    initPremiumInteractions();

    // Add loading animations
    initLoadingAnimations();

    // Add love-themed notifications
    initLoveNotifications();
}

// Create Floating Hearts Background
function createFloatingHearts() {
    const heartsContainer = document.createElement('div');
    heartsContainer.className = 'love-hearts-bg';

    // Create 20 floating hearts
    for (let i = 0; i < 20; i++) {
        const heart = document.createElement('div');
        heart.className = 'love-heart';
        heart.innerHTML = '💕';
        heart.style.left = Math.random() * 100 + '%';
        heart.style.animationDelay = Math.random() * 10 + 's';
        heart.style.fontSize = (Math.random() * 10 + 15) + 'px';
        heartsContainer.appendChild(heart);
    }

    document.body.appendChild(heartsContainer);
}

// Animate Buttons with Love Effects
function animateButtons() {
    const buttons = document.querySelectorAll('.btn, .btn-love, .btn-primary, .btn-success, .btn-danger');

    buttons.forEach(button => {
        // Add love class for styling
        button.classList.add('btn-love');

        // Add click animation
        button.addEventListener('click', function(e) {
            createClickEffect(e, this);
            addLoveParticles(e.clientX, e.clientY);
        });

        // Add hover sound effect (visual)
        button.addEventListener('mouseenter', function() {
            this.style.animation = 'pulse 0.6s ease-in-out';
            setTimeout(() => {
                this.style.animation = '';
            }, 600);
        });
    });
}

// Create Click Effect
function createClickEffect(event, element) {
    const ripple = document.createElement('div');
    const rect = element.getBoundingClientRect();
    const size = Math.max(rect.width, rect.height);
    const x = event.clientX - rect.left - size / 2;
    const y = event.clientY - rect.top - size / 2;

    ripple.style.cssText = `
        position: absolute;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.6);
        transform: scale(0);
        animation: ripple 0.6s linear;
        width: ${size}px;
        height: ${size}px;
        left: ${x}px;
        top: ${y}px;
        pointer-events: none;
        z-index: 10;
    `;

    element.style.position = 'relative';
    element.style.overflow = 'hidden';
    element.appendChild(ripple);

    setTimeout(() => {
        ripple.remove();
    }, 600);
}

// Add Love Particles on Click
function addLoveParticles(x, y) {
    for (let i = 0; i < 5; i++) {
        const particle = document.createElement('div');
        particle.innerHTML = '💖';
        particle.style.cssText = `
            position: fixed;
            left: ${x}px;
            top: ${y}px;
            font-size: ${Math.random() * 20 + 10}px;
            pointer-events: none;
            z-index: 1000;
            animation: loveParticle 1s ease-out forwards;
        `;

        document.body.appendChild(particle);

        // Random direction
        const angle = Math.random() * Math.PI * 2;
        const distance = Math.random() * 100 + 50;
        particle.style.setProperty('--x', Math.cos(angle) * distance + 'px');
        particle.style.setProperty('--y', Math.sin(angle) * distance + 'px');

        setTimeout(() => {
            particle.remove();
        }, 1000);
    }
}

// Add CSS for ripple and particle animations
const style = document.createElement('style');
style.textContent = `
    @keyframes ripple {
        to {
            transform: scale(4);
            opacity: 0;
        }
    }

    @keyframes loveParticle {
        0% {
            transform: translate(0, 0) scale(1);
            opacity: 1;
        }
        100% {
            transform: translate(var(--x), var(--y)) scale(0);
            opacity: 0;
        }
    }
`;
document.head.appendChild(style);

// Animate Cards with Love Effects
function animateCards() {
    const cards = document.querySelectorAll('.card, .stat-card');

    cards.forEach(card => {
        card.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-10px) scale(1.02)';
            this.style.boxShadow = '0 20px 40px rgba(255, 107, 157, 0.3)';

            // Add sparkle effect
            if (!this.querySelector('.sparkle')) {
                const sparkle = document.createElement('div');
                sparkle.className = 'sparkle';
                sparkle.innerHTML = '✨';
                sparkle.style.cssText = `
                    position: absolute;
                    top: 10px;
                    right: 10px;
                    font-size: 1.5rem;
                    animation: sparkle 1.5s infinite;
                    z-index: 10;
                `;
                this.style.position = 'relative';
                this.appendChild(sparkle);
            }
        });

        card.addEventListener('mouseleave', function() {
            this.style.transform = '';
            this.style.boxShadow = '';

            // Remove sparkle
            const sparkle = this.querySelector('.sparkle');
            if (sparkle) {
                sparkle.remove();
            }
        });
    });
}

// Add Sparkles to Special Elements
function addSparkles() {
    const specialElements = document.querySelectorAll('.stat-value, .sidebar-header h5, .user-profile');

    specialElements.forEach(element => {
        element.classList.add('sparkle');
    });
}

// Initialize Premium Interactions
function initPremiumInteractions() {
    // Add tooltip initialization
    const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl, {
            template: '<div class="tooltip" role="tooltip"><div class="tooltip-arrow"></div><div class="tooltip-inner"></div></div>'
        });
    });

    // Add smooth scrolling
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });

    // Add form enhancement
    const forms = document.querySelectorAll('form');
    forms.forEach(form => {
        form.addEventListener('submit', function() {
            const submitBtn = this.querySelector('button[type="submit"]');
            if (submitBtn) {
                submitBtn.innerHTML = '<i class="bi bi-heart-fill"></i> Processing...';
                submitBtn.disabled = true;
            }
        });
    });
}

// Initialize Loading Animations
function initLoadingAnimations() {
    // Add loading overlay for AJAX requests
    let loadingOverlay = null;

    // Override fetch for loading indicators
    const originalFetch = window.fetch;
    window.fetch = function(...args) {
        if (!loadingOverlay) {
            loadingOverlay = document.createElement('div');
            loadingOverlay.className = 'loading-overlay';
            loadingOverlay.innerHTML = '<div class="loading-heart">💕</div>';
            document.body.appendChild(loadingOverlay);
        }

        return originalFetch.apply(this, args).finally(() => {
            if (loadingOverlay) {
                loadingOverlay.remove();
                loadingOverlay = null;
            }
        });
    };
}

// Initialize Love Notifications
function initLoveNotifications() {
    // Enhance existing alerts with love theme
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(alert => {
        alert.classList.add('glow-effect');

        // Add love icon based on alert type
        if (alert.classList.contains('alert-success')) {
            alert.innerHTML = '<i class="bi bi-heart-fill"></i> ' + alert.innerHTML;
        } else if (alert.classList.contains('alert-danger')) {
            alert.innerHTML = '<i class="bi bi-exclamation-triangle-fill"></i> ' + alert.innerHTML;
        } else if (alert.classList.contains('alert-info')) {
            alert.innerHTML = '<i class="bi bi-info-circle-fill"></i> ' + alert.innerHTML;
        }
    });
}

// Love Theme Utility Functions
window.LoveTheme = {
    // Show love notification
    showNotification: function(message, type = 'success') {
        const notification = document.createElement('div');
        notification.className = `alert alert-${type} love-notification`;
        notification.style.cssText = `
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 10000;
            max-width: 400px;
            animation: slideInRight 0.5s ease-out;
            box-shadow: 0 10px 30px rgba(255, 107, 157, 0.3);
        `;

        notification.innerHTML = `
            <i class="bi bi-heart-fill"></i> ${message}
            <button type="button" class="btn-close" onclick="this.parentElement.remove()"></button>
        `;

        document.body.appendChild(notification);

        // Auto remove after 5 seconds
        setTimeout(() => {
            notification.style.animation = 'slideOutRight 0.5s ease-in';
            setTimeout(() => notification.remove(), 500);
        }, 5000);
    },

    // Add love pulse effect
    addPulse: function(element) {
        element.classList.add('pulse-animation');
        setTimeout(() => {
            element.classList.remove('pulse-animation');
        }, 2000);
    },

    // Create love confetti effect
    createConfetti: function() {
        for (let i = 0; i < 50; i++) {
            const confetti = document.createElement('div');
            confetti.innerHTML = Math.random() > 0.5 ? '💕' : '✨';
            confetti.style.cssText = `
                position: fixed;
                left: ${Math.random() * 100}vw;
                top: -10px;
                font-size: ${Math.random() * 20 + 10}px;
                animation: confetti ${Math.random() * 3 + 2}s linear forwards;
                z-index: 1000;
                pointer-events: none;
            `;

            document.body.appendChild(confetti);

            setTimeout(() => {
                confetti.remove();
            }, 5000);
        }
    }
};

// Add confetti animation CSS
const confettiStyle = document.createElement('style');
confettiStyle.textContent = `
    @keyframes confetti {
        0% {
            transform: translateY(-10px) rotate(0deg);
            opacity: 1;
        }
        100% {
            transform: translateY(100vh) rotate(720deg);
            opacity: 0;
        }
    }

    @keyframes slideInRight {
        from {
            transform: translateX(100%);
            opacity: 0;
        }
        to {
            transform: translateX(0);
            opacity: 0;
        }
    }

    @keyframes slideOutRight {
        from {
            transform: translateX(0);
            opacity: 1;
        }
        to {
            transform: translateX(100%);
            opacity: 0;
        }
    }

    .love-notification {
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 107, 157, 0.2);
        border-radius: 15px;
    }
`;
document.head.appendChild(confettiStyle);

// Auto-initialize on page load
document.addEventListener('DOMContentLoaded', function() {
    // Add tooltips to all buttons
    document.querySelectorAll('button, .btn').forEach(btn => {
        if (!btn.hasAttribute('data-bs-toggle')) {
            btn.setAttribute('data-bs-toggle', 'tooltip');
            btn.setAttribute('data-bs-placement', 'top');
            btn.setAttribute('title', btn.textContent.trim() || 'Click me!');
        }
    });

    // Add welcome message
    setTimeout(() => {
        LoveTheme.showNotification('Welcome to your Love-themed Admin Panel! 💕', 'info');
    }, 1000);
});

// Export for global use
window.LoveTheme = LoveTheme;