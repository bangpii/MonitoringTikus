// Main Guest JavaScript - Simplified
class GuestApp {
    constructor() {
        this.init();
    }
    
    init() {
        // Initialize all modules
        this.initAnimations();
        this.initImageModals();
        this.initCopyButtons();
        this.initFormValidation();
        this.initCountdown();
        this.initScrollSpy();
    }
    
    initAnimations() {
        // Animate SVG elements with data-class
        document.querySelectorAll('svg[data-class]').forEach(svg => {
            const time = parseInt(svg.getAttribute('data-time') || '0');
            const className = svg.getAttribute('data-class');
            
            if (className && time > 0) {
                setTimeout(() => {
                    svg.classList.add(className);
                }, time);
            }
        });
        
        // Initialize AOS (Animate On Scroll) if available
        if (typeof AOS !== 'undefined') {
            AOS.init({
                duration: 1000,
                once: true,
                offset: 0,  // Reduced offset - trigger saat elemen dekat viewport
                disable: false
            });
        } else {
            // Load AOS dynamically
            this.loadAOS();
        }
    }
    
    loadAOS() {
        const link = document.createElement('link');
        link.rel = 'stylesheet';
        link.href = 'https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css';
        document.head.appendChild(link);
        
        const script = document.createElement('script');
        script.src = 'https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js';
        script.onload = () => {
            if (typeof AOS !== 'undefined') {
                AOS.init({
                    duration: 1000,
                    once: true,
                    offset: 0,  // Reduced offset - trigger saat elemen dekat viewport
                    disable: false
                });
            }
        };
        document.head.appendChild(script);
    }
    
    initImageModals() {
        // This is handled in the Blade template inline script
        // Just ensure function exists
        if (typeof openImageModal === 'undefined') {
            window.openImageModal = function(src) {
                const modal = document.getElementById('modal-image');
                const img = document.getElementById('show-modal-image');
                const downloadBtn = document.getElementById('button-modal-download');
                const clickBtn = document.getElementById('button-modal-click');
                
                img.src = src;
                clickBtn.href = src;
                downloadBtn.setAttribute('data-src', src);
                
                const modalInstance = new bootstrap.Modal(modal);
                modalInstance.show();
            };
        }
    }
    
    initCopyButtons() {
        // This is handled in the Blade template inline script
        // Just ensure functionality exists
        if (!document.querySelector('.copy-btn')) return;
        
        document.querySelectorAll('.copy-btn').forEach(btn => {
            btn.addEventListener('click', async function() {
                const text = this.getAttribute('data-text');
                
                try {
                    await navigator.clipboard.writeText(text);
                    
                    const originalHTML = this.innerHTML;
                    this.innerHTML = '<i class="fa-solid fa-check"></i>';
                    this.classList.remove('btn-outline-auto');
                    this.classList.add('btn-success');
                    
                    setTimeout(() => {
                        this.innerHTML = originalHTML;
                        this.classList.remove('btn-success');
                        this.classList.add('btn-outline-auto');
                    }, 2000);
                } catch (err) {
                    alert('Gagal menyalin teks');
                }
            });
        });
    }
    
    initFormValidation() {
        const form = document.getElementById('confirmation-form');
        if (!form) return;
        
        form.addEventListener('submit', async function(e) {
            e.preventDefault();
            
            const submitBtn = this.querySelector('#submit-btn');
            const kehadiran = document.getElementById('kehadiran');
            
            // Validate required fields
            if (!kehadiran.value) {
                alert('Silakan pilih konfirmasi kehadiran');
                kehadiran.focus();
                return;
            }
            
            // Submit logic is handled in Blade inline script
            // This is just backup validation
        });
    }
    
    initCountdown() {
        // Countdown logic is handled in Blade inline script
        // This is just backup
        function updateCountdown() {
            const countdownDate = new Date(document.body.getAttribute('data-time')).getTime();
            const now = new Date().getTime();
            const distance = countdownDate - now;
            
            if (distance < 0) {
                ['day', 'hour', 'minute', 'second'].forEach(id => {
                    const el = document.getElementById(id);
                    if (el) el.textContent = '00';
                });
                return;
            }
            
            const days = Math.floor(distance / (1000 * 60 * 60 * 24));
            const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
            const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
            const seconds = Math.floor((distance % (1000 * 60)) / 1000);
            
            const dayEl = document.getElementById('day');
            const hourEl = document.getElementById('hour');
            const minuteEl = document.getElementById('minute');
            const secondEl = document.getElementById('second');
            
            if (dayEl) dayEl.textContent = days.toString().padStart(2, '0');
            if (hourEl) hourEl.textContent = hours.toString().padStart(2, '0');
            if (minuteEl) minuteEl.textContent = minutes.toString().padStart(2, '0');
            if (secondEl) secondEl.textContent = seconds.toString().padStart(2, '0');
        }
        
        // Update every second
        setInterval(updateCountdown, 1000);
        updateCountdown();
    }
    
    initScrollSpy() {
        // Bootstrap scrollspy is already initialized via data attributes
        // Just ensure smooth scrolling
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function(e) {
                const href = this.getAttribute('href');
                if (href === '#') return;
                
                const target = document.querySelector(href);
                if (target) {
                    e.preventDefault();
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });
    }
}

// ============================================
// CONFETTI FUNCTIONS
// ============================================

// Function to trigger confetti animation
window.triggerConfetti = function(options = {}) {
    if (typeof confetti === 'undefined') {
        console.warn('Confetti library not loaded');
        return;
    }
    
    const defaults = {
        particleCount: 100,
        spread: 70,
        origin: { y: 0.6 },
        duration: 3000,
        ...options
    };
    
    // Trigger multiple confetti bursts for better effect
    confetti({
        ...defaults,
        angle: 60,
        spread: defaults.spread
    });
    
    confetti({
        ...defaults,
        angle: 120,
        spread: defaults.spread
    });
};

// Function for celebration confetti
window.celebrationConfetti = function() {
    if (typeof confetti === 'undefined') {
        console.warn('Confetti library not loaded');
        return;
    }
    
    // First burst
    confetti({
        particleCount: 100,
        spread: 70,
        origin: { y: 0.6 }
    });
    
    // Second burst with delay
    setTimeout(() => {
        confetti({
            particleCount: 50,
            spread: 100,
            origin: { y: 0.6 }
        });
    }, 200);
    
    // Third burst
    setTimeout(() => {
        confetti({
            particleCount: 25,
            spread: 90,
            origin: { y: 0.6 }
        });
    }, 400);
};

// Function for shower confetti (from top)
window.showerConfetti = function(duration = 3000) {
    if (typeof confetti === 'undefined') {
        console.warn('Confetti library not loaded');
        return;
    }
    
    const end = Date.now() + duration;
    
    (function frame() {
        confetti({
            particleCount: 2,
            angle: 60,
            spread: 55,
            origin: { x: Math.random(), y: Math.random() - 0.2 }
        });
        
        confetti({
            particleCount: 2,
            angle: 120,
            spread: 55,
            origin: { x: Math.random(), y: Math.random() - 0.2 }
        });
        
        if (Date.now() < end) {
            requestAnimationFrame(frame);
        }
    }());
};

// Function for cannon confetti
window.cannonConfetti = function() {
    if (typeof confetti === 'undefined') {
        console.warn('Confetti library not loaded');
        return;
    }
    
    confetti({
        particleCount: 200,
        spread: 100,
        startVelocity: 50,
        origin: { y: 0.8 }
    });
};

// Ensure AOS calculations are refreshed after all resources load (images/fonts/layout)
window.addEventListener('load', () => {
    if (typeof AOS !== 'undefined') {
        // run a hard refresh after a short delay so layout settles
        setTimeout(() => {
            AOS.refreshHard();
        }, 50);
    }
});

// Also refresh AOS on resize to handle layout changes
window.addEventListener('resize', () => {
    if (typeof AOS !== 'undefined') {
        AOS.refresh();
    }
});

// Initialize the app when DOM is loaded
document.addEventListener('DOMContentLoaded', () => {
    window.guestApp = new GuestApp();
});

// === FLOWER ANIMATION OBSERVER ===
function setupFlowerIntersectionAnimations() {
    const flowers = [
        ...document.querySelectorAll('.home-bunga-3, .home-bunga-4, .home-bunga-5, .bride-bunga-left, .bride-bunga-right, .wedding-date-bunga, .love-gift-bunga')
    ];
    if (!flowers.length) return;

    // Staggered delays per group
    const delayMap = {
        'home-bunga-3': 0,
        'home-bunga-4': 150,
        'home-bunga-5': 300,
        'bride-bunga-left': 0,
        'bride-bunga-right': 150,
        'wedding-date-bunga': 0,
        'love-gift-bunga': 150
    };

    const observer = new IntersectionObserver((entries, obs) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const el = entry.target;
                // Find the first matching class for delay
                let delay = 0;
                for (const key in delayMap) {
                    if (el.classList.contains(key)) {
                        delay = delayMap[key];
                        break;
                    }
                }
                setTimeout(() => {
                    el.classList.add('animate-in');
                }, delay);
                obs.unobserve(el);
            }
        });
    }, { threshold: 0.2 });

    flowers.forEach(flower => observer.observe(flower));
}

// After DOMContentLoaded and GuestApp init
setupFlowerIntersectionAnimations();