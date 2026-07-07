// Falling confetti effect across the invitation view
// Uses canvas-confetti (cdn) which exposes global `confetti` function
(function(){
    if (typeof window === 'undefined') return;

    let running = false;
    let confettiInstance = null;
    let canvasEl = null;
    let rafId = null;
    let burstTimer = null;

    // Configurable settings for confetti intensity and behavior
    const CONFETTI_CONFIG = {
        desktopRate: 14,        // particles per second on desktop
        mobileRate: 14,         // particles per second on mobile
        smallMinCount: 1,       // min small particles per emission
        smallMaxCount: 2,       // max small particles per emission
        startVelocityMin: 10,
        startVelocityMax: 20,
        spreadMin: 20,
        spreadMax: 50,
        gravityMin: 0.45,
        gravityMax: 0.85,
        burstCount: 10,         // particles in large burst
        burstFollowUp: 40,      // follow-up burst
        burstInterval: 8000,    // ms between bursts on desktop
        burstIntervalMobile: 5000
    };

    function createOverlayCanvas(){
        if (canvasEl) return canvasEl;
        canvasEl = document.createElement('canvas');
        canvasEl.id = 'confetti-overlay-canvas';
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
        } catch (e) {
            console.warn('[CONFETTI] create failed, using global confetti', e);
            confettiInstance = confetti;
        }
        return confettiInstance;
    }

    function fireSmall(x){
        const inst = initConfettiInstance();
        if (!inst) return;
        try {
            const count = Math.floor(CONFETTI_CONFIG.smallMinCount + Math.random() * (CONFETTI_CONFIG.smallMaxCount - CONFETTI_CONFIG.smallMinCount + 1));
            const velocity = CONFETTI_CONFIG.startVelocityMin + Math.random() * (CONFETTI_CONFIG.startVelocityMax - CONFETTI_CONFIG.startVelocityMin);
            const spread = CONFETTI_CONFIG.spreadMin + Math.random() * (CONFETTI_CONFIG.spreadMax - CONFETTI_CONFIG.spreadMin);
            const gravity = CONFETTI_CONFIG.gravityMin + Math.random() * (CONFETTI_CONFIG.gravityMax - CONFETTI_CONFIG.gravityMin);

            inst({
                particleCount: count,
                startVelocity: velocity,
                spread: spread,
                ticks: 300,
                gravity: gravity,
                origin: { x: x, y: Math.random() * 0.02 },
                scalar: 1
            });
        } catch (e) { console.warn('[CONFETTI] fireSmall error', e); }
    }

    function fireBurst(){
        const inst = initConfettiInstance();
        if (!inst) return;
        try {
            inst({ particleCount: CONFETTI_CONFIG.burstCount, spread: Math.max(60, CONFETTI_CONFIG.spreadMax), origin: { x: Math.random(), y: 0.1 }, gravity: (CONFETTI_CONFIG.gravityMin + CONFETTI_CONFIG.gravityMax) / 2 });
            setTimeout(()=> inst({ particleCount: CONFETTI_CONFIG.burstFollowUp, spread: Math.min(120, CONFETTI_CONFIG.spreadMax + 20), origin: { x: Math.random(), y: 0.12 }, gravity: (CONFETTI_CONFIG.gravityMin + CONFETTI_CONFIG.gravityMax) / 2 }), 120);
        } catch (e) { console.warn('[CONFETTI] fireBurst error', e); }
    }

    function isMobile(){ return window.innerWidth <= 768; }

    // animation loop using requestAnimationFrame for smoothness
    let lastTime = 0;
    let accumulator = 0; // particles to emit

    function loop(now){
        if (!running) return;
        if (!lastTime) lastTime = now;
        const dt = Math.min(0.1, (now - lastTime) / 1000);
        lastTime = now;

        const rate = isMobile() ? CONFETTI_CONFIG.mobileRate : CONFETTI_CONFIG.desktopRate; // particles per second
        accumulator += dt * rate;

        while (accumulator >= 1){
            fireSmall(Math.random());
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
        // occasional larger bursts for variety
        burstTimer = setInterval(()=>{ if (running) fireBurst(); }, isMobile() ? CONFETTI_CONFIG.burstIntervalMobile : CONFETTI_CONFIG.burstInterval);
        console.log('%c[CONFETTI] Smooth confetti started', 'background:#663399;color:white;padding:4px');
    }

    function stop(){
        running = false;
        if (rafId) { cancelAnimationFrame(rafId); rafId = null; }
        if (burstTimer) { clearInterval(burstTimer); burstTimer = null; }
        console.log('[CONFETTI] Smooth confetti stopped');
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
