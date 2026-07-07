// YouTube video player (for multiple players on page)
(function(){
    
    function initPlayer(player) {
        if (!player) return;

        const youtubeUrl = player.getAttribute('data-url');
        console.log('[YOUTUBE] URL from data-url:', youtubeUrl);
        
        if (!youtubeUrl || youtubeUrl.trim() === '') {
            console.warn('[YOUTUBE] YouTube URL not provided or empty for', player.id);
            return;
        }

        // Extract video ID from YouTube URL
        const videoId = extractVideoId(youtubeUrl);
        if (!videoId) {
            console.error('[YOUTUBE] Invalid YouTube URL format:', youtubeUrl);
            return;
        }

        // Create embed URL
        const embedUrl = `https://www.youtube.com/embed/${videoId}`;
        player.src = embedUrl;
        console.log('[YOUTUBE] Player ' + player.id + ' initialized with video ID:', videoId, 'Embed URL:', embedUrl);
        
        // Add click handler to reveal video (remove blur)
        player.addEventListener('click', function(){
            if (!this.classList.contains('revealed')) {
                this.classList.add('revealed');
                console.log('[YOUTUBE] Video blur removed for:', this.id);
            }
        });
    }

    function init(){
        // Find all YouTube player iframes
        const players = document.querySelectorAll('iframe[data-url]');
        console.log('[YOUTUBE] Found ' + players.length + ' player(s) with data-url');
        
        players.forEach(player => {
            initPlayer(player);
        });
    }

    function extractVideoId(url){
        // Handle various YouTube URL formats
        let videoId = null;

        // Format: https://www.youtube.com/watch?v=VIDEO_ID
        let match = url.match(/(?:youtube\.com\/watch\?v=|youtu\.be\/)([^&\n?#]+)/);
        if (match && match[1]) {
            return match[1];
        }

        // Format: https://www.youtube.com/embed/VIDEO_ID
        match = url.match(/youtube\.com\/embed\/([^&\n?#]+)/);
        if (match && match[1]) {
            return match[1];
        }

        // Format: youtu.be/VIDEO_ID
        match = url.match(/youtu\.be\/([^&\n?#]+)/);
        if (match && match[1]) {
            return match[1];
        }

        return null;
    }

    // Run with slight delay to ensure DOM is ready
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', function(){
            setTimeout(init, 100);
        });
    } else {
        setTimeout(init, 100);
    }

})();
