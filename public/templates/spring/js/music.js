// Music player for wedding invitation
(function(){
    let audio = null;
    let isPlaying = false;

    function init(){
        const btn = document.getElementById('button-music');
        const musicUrl = document.body.getAttribute('data-audio');
        
        if (!btn || !musicUrl) {
            console.log('[MUSIC] Button or URL not found');
            return;
        }

        // Create audio element with muted=true first to bypass autoplay policy
        audio = new Audio(musicUrl);
        audio.muted = true;  // Muted to allow autoplay
        audio.loop = true;
        audio.volume = 0.5; // 50% volume

        // Update button on audio state change
        audio.addEventListener('play', ()=>{ isPlaying = true; updateButton(); });
        audio.addEventListener('pause', ()=>{ isPlaying = false; updateButton(); });
        audio.addEventListener('ended', ()=>{ isPlaying = false; updateButton(); });

        // Button click to toggle play/pause
        btn.addEventListener('click', (e)=>{
            e.preventDefault();
            if (isPlaying) {
                audio.pause();
            } else {
                audio.muted = false; // Ensure unmuted when user clicks
                audio.play().catch(err => {
                    console.warn('[MUSIC] Play failed:', err);
                });
            }
        });

        // Auto-play music on page load with muted trick
        audio.play()
            .then(() => {
                // Play successful, now unmute so user hears it
                audio.muted = false;
                isPlaying = true;
                updateButton();
                console.log('[MUSIC] Auto-play successful with muted bypass');
            })
            .catch(err => {
                console.warn('[MUSIC] Auto-play failed:', err);
                audio.muted = false; // Still unmute for manual play
                isPlaying = false;
                updateButton();
            });

        console.log('[MUSIC] Player initialized with auto-play (muted bypass)');
    }

    function updateButton(){
        const btn = document.getElementById('button-music');
        if (!btn) return;
        const icon = btn.querySelector('i');
        if (!icon) return;
        
        if (isPlaying) {
            // Music playing - show pause icon
            icon.classList.remove('fa-circle-play');
            icon.classList.add('fa-circle-pause');
        } else {
            // Music paused - show play icon
            icon.classList.remove('fa-circle-pause');
            icon.classList.add('fa-circle-play');
        }
    }

    if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', init);
    else init();

})();
