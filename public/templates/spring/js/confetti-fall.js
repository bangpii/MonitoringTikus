// Falling sakura petals effect across the invitation view
// Uses canvas-confetti (cdn) which exposes global `confetti` function
(function(){
    if (typeof window === 'undefined') return;

    let running = false;
    let confettiInstance = null;
    let canvasEl = null;
    let rafId = null;
    let petalShape = null;

    // Sakura petal configuration
    const SAKURA_CONFIG = {
        desktopRate: 3,         // petals per second on desktop
        mobileRate: 2,          // petals per second on mobile
        smallMinCount: 1,       // min petals per emission
        smallMaxCount: 1,       // max petals per emission
        startVelocityMin: 2,    // very gentle fall
        startVelocityMax: 5,    // slow falling
        spreadMin: 10,          // narrow spread
        spreadMax: 35,          // wider but natural spread
        gravityMin: 0.2,        // light gravity - gentle floating
        gravityMax: 0.45,       // moderate gravity

        // Sakura petal colors (soft pink, light pink, white, lavender)
        colors: ['#FF1493', '#FF69B4', '#FF6B9D', '#FF93C5', '#FF49A3', '#FF77B5']
    };

    function createOverlayCanvas(){
        if (canvasEl) return canvasEl;
        canvasEl = document.createElement('canvas');
        canvasEl.id = 'sakura-overlay-canvas';
        Object.assign(canvasEl.style, {
            position: 'fixed',
            top: '0',
            left: '0',
            width: '100%',
            height: '100%',
            pointerEvents: 'none',
            zIndex: 2147483646
        });
        document.body.appendChild(canvasEl);
        return canvasEl;
    }

    function initConfettiInstance(){
        if (confettiInstance) return confettiInstance;
        if (typeof confetti !== 'function') return null;
        const canvas = createOverlayCanvas();
        try {
            confettiInstance = confetti.create(canvas, { resize: true, useWorker: true });
            createPetalShape();
        } catch (e) {
            console.warn('[SAKURA] create failed, using global confetti', e);
            confettiInstance = confetti;
            createPetalShape();
        }
        return confettiInstance;
    }

    function createPetalShape() {
        if (petalShape || typeof confetti !== 'function') return;
        try {
            // SVG path for sharp pointed sakura petal leaf shape
            const petalPath = 'M50,-25 Q90,15 90,45 Q50,95 10,45 Q10,15 50,-25';
            petalShape = confetti.shapeFromPath({
                path: petalPath,
                matrix: [0.15, 0, 0, 0.15, 0, 0]
            });
        } catch (e) {
            console.warn('[SAKURA] createPetalShape error', e);
        }
    }

    function fireSmallPetal(x){
        const inst = initConfettiInstance();
        if (!inst) return;
        try {
            const count = Math.floor(SAKURA_CONFIG.smallMinCount + Math.random() * (SAKURA_CONFIG.smallMaxCount - SAKURA_CONFIG.smallMinCount + 1));
            const velocity = SAKURA_CONFIG.startVelocityMin + Math.random() * (SAKURA_CONFIG.startVelocityMax - SAKURA_CONFIG.startVelocityMin);
            const spread = SAKURA_CONFIG.spreadMin + Math.random() * (SAKURA_CONFIG.spreadMax - SAKURA_CONFIG.spreadMin);
            const gravity = SAKURA_CONFIG.gravityMin + Math.random() * (SAKURA_CONFIG.gravityMax - SAKURA_CONFIG.gravityMin);

            inst({
                particleCount: count,
                startVelocity: velocity,
                spread: spread,
                ticks: 500,  // longer ticks for slower fall
                gravity: gravity,
                origin: { x: x, y: Math.random() * 0.02 },
                colors: SAKURA_CONFIG.colors,
                scalar: 1.2,
                shapes: petalShape ? [petalShape] : ['circle']
            });
        } catch (e) { console.warn('[SAKURA] fireSmallPetal error', e); }
    }

    function isMobile(){ return window.innerWidth <= 768; }

    // animation loop using requestAnimationFrame for smoothness
    let lastTime = 0;
    let accumulator = 0; // petals to emit

    function loop(now){
        if (!running) return;
        if (!lastTime) lastTime = now;
        const dt = Math.min(0.1, (now - lastTime) / 1000);
        lastTime = now;

        const rate = isMobile() ? SAKURA_CONFIG.mobileRate : SAKURA_CONFIG.desktopRate; // petals per second
        accumulator += dt * rate;

        while (accumulator >= 1){
            fireSmallPetal(Math.random());
            accumulator -= 1;
        }

        rafId = requestAnimationFrame(loop);
    }

    function start(){
        if (running) return;
        if (!initConfettiInstance()) return; // library not ready
        running = true;
        lastTime = 0;
        accumulator = 0;
        rafId = requestAnimationFrame(loop);
        console.log('%c[SAKURA] Elegant sakura petals started 🌸', 'background:#FF1493;color:#fff;padding:4px;border-radius:4px');
    }

    function stop(){
        running = false;
        if (rafId) { cancelAnimationFrame(rafId); rafId = null; }
        console.log('[SAKURA] Sakura petals stopped');
    }

    // Expose controls
    window.startFallingConfetti = start;
    window.stopFallingConfetti = stop;

    // Auto-start when DOM ready and confetti lib available (polling)
    function tryStart(){
        if (typeof confetti === 'function') start();
        else {
            let tries = 0;
            const poll = setInterval(()=>{
                tries++;
                if (typeof confetti === 'function'){
                    clearInterval(poll);
                    start();
                } else if (tries > 16) {
                    clearInterval(poll);
                }
            }, 200);
        }
    }

    if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', tryStart);
    else tryStart();

})();
