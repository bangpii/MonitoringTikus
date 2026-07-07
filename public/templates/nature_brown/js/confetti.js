// Simplified Confetti Animation
class ConfettiManager {
    constructor() {
        this.confettiLoaded = false;
        this.loadConfetti();
    }
    
    async loadConfetti() {
        if (typeof window.confetti !== 'undefined') {
            this.confettiLoaded = true;
            return;
        }
        
        try {
            await this.loadScript('https://cdn.jsdelivr.net/npm/canvas-confetti@1.9.3/dist/confetti.browser.js');
            this.confettiLoaded = true;
            this.triggerOpenAnimation();
        } catch (error) {
            console.warn('Confetti library failed to load:', error);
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
        
        // Basic confetti
        window.confetti({
            particleCount: 100,
            spread: 70,
            origin: { y: 0.6 }
        });
        
        // Heart-shaped confetti after delay
        setTimeout(() => {
            if (!window.confetti) return;
            
            const heartPath = 'M167 72c19,-38 37,-56 75,-56 42,0 76,33 76,75 0,76 -76,151 -151,227 -76,-76 -151,-151 -151,-227 0,-42 33,-75 75,-75 38,0 57,18 76,56z';
            const heartShape = window.confetti.shapeFromPath({
                path: heartPath,
                matrix: [0.033, 0, 0, 0.033, -5.566, -5.533]
            });
            
            window.confetti({
                particleCount: 50,
                spread: 60,
                origin: { y: 0.6 },
                shapes: [heartShape],
                colors: ['#FFC0CB', '#FF1493', '#C71585']
            });
        }, 500);
    }
    
    triggerTapAnimation(element) {
        if (!this.confettiLoaded || !window.confetti || !element) return;
        
        const rect = element.getBoundingClientRect();
        const x = (rect.left + rect.width / 2) / window.innerWidth;
        const y = (rect.top + rect.height / 2) / window.innerHeight;
        
        window.confetti({
            particleCount: 30,
            angle: 90,
            spread: 45,
            origin: { x, y },
            colors: ['#FF69B4', '#FF1493']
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