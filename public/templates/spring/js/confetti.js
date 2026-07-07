// Sakura Petals Animation Manager
class ConfettiManager {
    constructor() {
        this.confettiLoaded = false;
        this.petalShape = null;
        this.loadConfetti();
    }
    
    createPetalShape() {
        if (typeof window.confetti !== 'function') return null;
        try {
            // SVG path for sharp pointed sakura petal leaf shape
            const petalPath = 'M50,-25 Q90,15 90,45 Q50,95 10,45 Q10,15 50,-25';
            return window.confetti.shapeFromPath({
                path: petalPath,
                matrix: [0.15, 0, 0, 0.15, 0, 0]
            });
        } catch (e) {
            console.warn('Failed to create petal shape:', e);
            return null;
        }
    }
    
    async loadConfetti() {
        if (typeof window.confetti !== 'undefined') {
            this.confettiLoaded = true;
            this.petalShape = this.createPetalShape();
            return;
        }
        
        try {
            await this.loadScript('https://cdn.jsdelivr.net/npm/canvas-confetti@1.9.3/dist/confetti.browser.js');
            this.confettiLoaded = true;
            this.petalShape = this.createPetalShape();
            this.triggerOpenAnimation();
        } catch (error) {
            console.warn('Sakura petals library failed to load:', error);
        }
    }
    
    loadScript(src) {
        return new Promise((resolve, reject) => {
            const script = document.createElement('script');
            script.src = src;
            script.onload = resolve;
            script.onerror = reject;
            document.head.appendChild(script);
        });
    }
    
    triggerOpenAnimation() {
        if (!this.confettiLoaded || !window.confetti) return;
        
        // Smooth sakura petals fall effect on load - no burst
        window.confetti({
            particleCount: 10,
            spread: 60,
            startVelocity: 5,
            gravity: 0.45,
            origin: { y: 0.2 },
            colors: ['#FF1493', '#FF69B4', '#FF6B9D', '#FF93C5'],
            scalar: 1.2,
            ticks: 600,
            shapes: this.petalShape ? [this.petalShape] : ['circle']
        });
    }
    
    triggerTapAnimation(element) {
        if (!this.confettiLoaded || !window.confetti || !element) return;
        
        const rect = element.getBoundingClientRect();
        const x = (rect.left + rect.width / 2) / window.innerWidth;
        const y = (rect.top + rect.height / 2) / window.innerHeight;
        
        // Gentle sakura petal burst from click point
        window.confetti({
            particleCount: 15,
            angle: 90,
            spread: 40,
            startVelocity: 10,
            gravity: 0.6,
            origin: { x, y },
            colors: ['#FF1493', '#FF69B4', '#FF6B9D', '#FF93C5'],
            scalar: 1.2,
            ticks: 350,
            shapes: this.petalShape ? [this.petalShape] : ['circle']
        });
    }
}

// Initialize confetti manager
document.addEventListener('DOMContentLoaded', () => {
    window.confettiManager = new ConfettiManager();
    
    // Add tap animation to story button if exists
    const storyBtn = document.querySelector('[onclick*="showStory"]');
    if (storyBtn) {
        storyBtn.addEventListener('click', function() {
            window.confettiManager?.triggerTapAnimation(this);
        });
    }
});