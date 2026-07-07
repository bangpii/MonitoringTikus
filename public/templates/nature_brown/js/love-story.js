// Love Story video loader and story viewer
(function(){
    
    // Video loader
    function loadVideo(videoContainer){
        const videoSrc = videoContainer.getAttribute('data-src');
        const vidClass = videoContainer.getAttribute('data-vid-class') || 'w-100';
        const loadingOverlay = document.getElementById('video-love-stroy-loading');
        const progressBar = document.getElementById('progress-bar-video-love-stroy');
        const progressInfo = document.getElementById('progress-info-video-love-stroy');

        if (!videoSrc) {
            console.warn('[LOVE-STORY] Video source not found');
            if (loadingOverlay) loadingOverlay.style.display = 'none';
            return;
        }

        // Create video element
        const video = document.createElement('video');
        video.className = vidClass;
        video.controls = false;
        video.preload = 'auto';
        video.crossOrigin = 'anonymous';

        // Track loading progress
        const xhr = new XMLHttpRequest();
        xhr.open('GET', videoSrc, true);
        xhr.responseType = 'blob';

        xhr.addEventListener('progress', (e) => {
            if (e.lengthComputable) {
                const percentComplete = (e.loaded / e.total) * 100;
                progressBar.style.width = percentComplete + '%';
                progressInfo.textContent = Math.round(percentComplete) + '%';
            }
        });

        xhr.addEventListener('load', () => {
            const blob = xhr.response;
            const objectUrl = URL.createObjectURL(blob);
            video.src = objectUrl;
            
            // Hide loading overlay when ready to play
            video.addEventListener('canplay', () => {
                if (loadingOverlay) {
                    loadingOverlay.style.display = 'none';
                }
                console.log('[LOVE-STORY] Video loaded successfully');
            }, { once: true });

            // Insert video into container
            videoContainer.appendChild(video);
        });

        xhr.addEventListener('error', () => {
            console.error('[LOVE-STORY] Failed to load video');
            if (loadingOverlay) {
                loadingOverlay.innerHTML = '<small class="text-danger">Video gagal dimuat</small>';
            }
        });

        xhr.send();
    }

    // Toggle story expanded view
    function toggleStory(){
        const storySection = document.getElementById('love-story');
        const storyContainer = document.getElementById('story-container');
        const overlay = document.getElementById('video-love-stroy-overlay');
        const button = document.getElementById('button-show-story');
        const loveStoryPlayer = document.getElementById('love-story-player');
        
        if (!storySection || !storyContainer) {
            console.warn('[LOVE-STORY] Story section not found');
            return;
        }

        const isExpanded = storyContainer.classList.contains('expanded');

        if (!isExpanded) {
            // Expand: hide overlay, show full story, remove blur from video
            storyContainer.classList.add('expanded');
            if (overlay) overlay.style.display = 'none';
            if (button) button.innerHTML = '<i class="fa-solid fa-circle-chevron-up me-2"></i>Tutup Story';
            if (loveStoryPlayer) {
                loveStoryPlayer.classList.add('revealed');
                console.log('[LOVE-STORY] Love Story video blur removed');
            }
            console.log('[LOVE-STORY] Story expanded');
        } else {
            // Collapse: show overlay, hide full story, re-blur video
            storyContainer.classList.remove('expanded');
            if (overlay) overlay.style.display = 'flex';
            if (button) button.innerHTML = '<i class="fa-solid fa-heart fa-bounce me-2"></i>Lihat Story';
            if (loveStoryPlayer) {
                loveStoryPlayer.classList.remove('revealed');
                console.log('[LOVE-STORY] Love Story video blur re-applied');
            }
            console.log('[LOVE-STORY] Story collapsed');
        }
    }

    // Expose toggleStory to window for onclick
    window.undangan = window.undangan || {};
    window.undangan.guest = window.undangan.guest || {};
    window.undangan.guest.showStory = toggleStory;

    // Initialize on DOM ready
    function init(){
        const videoContainer = document.getElementById('video-love-stroy');
        const button = document.getElementById('button-show-story');
        
        if (videoContainer) {
            loadVideo(videoContainer);
        }

        if (button) {
            button.addEventListener('click', toggleStory);
        }

        console.log('[LOVE-STORY] Love story module initialized');
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }

})();
