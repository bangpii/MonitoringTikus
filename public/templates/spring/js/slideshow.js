// Simplified Slideshow for Desktop
class Slideshow {
    constructor() {
        this.slides = document.querySelectorAll('.slide-desktop');
        this.currentIndex = 0;
        this.interval = null;
        this.intervalTime = 6000;
        
        if (this.slides.length > 1) {
            this.init();
        }
    }
    
    init() {
        // Check if desktop mode is visible
        const desktopEl = document.querySelector('.d-sm-block');
        if (!desktopEl || window.getComputedStyle(desktopEl).display === 'none') {
            return;
        }
        
        // Show first slide
        if (this.slides.length > 0) {
            this.showSlide(0);
        }
        
        // Start slideshow
        this.start();
        
        // Restart on window resize
        window.addEventListener('resize', () => {
            this.stop();
            setTimeout(() => this.init(), 100);
        });
    }
    
    showSlide(index) {
        // Hide all slides
        this.slides.forEach((slide, i) => {
            slide.style.opacity = '0';
            slide.classList.remove('slide-desktop-active');
        });
        
        // Show current slide
        this.slides[index].style.opacity = '1';
        this.slides[index].classList.add('slide-desktop-active');
        this.currentIndex = index;
    }
    
    nextSlide() {
        let nextIndex = this.currentIndex + 1;
        if (nextIndex >= this.slides.length) {
            nextIndex = 0;
        }
        this.showSlide(nextIndex);
    }
    
    start() {
        if (this.slides.length <= 1) return;
        
        this.interval = setInterval(() => {
            this.nextSlide();
        }, this.intervalTime);
    }
    
    stop() {
        if (this.interval) {
            clearInterval(this.interval);
            this.interval = null;
        }
    }
}

// Initialize slideshow
document.addEventListener('DOMContentLoaded', () => {
    window.slideshow = new Slideshow();
});