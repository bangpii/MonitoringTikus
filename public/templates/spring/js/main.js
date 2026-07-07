// Load all JavaScript modules
document.addEventListener('DOMContentLoaded', function() {
    // Load theme manager
    const themeScript = document.createElement('script');
    themeScript.src = "{{ asset('templates/classic/js/theme.js') }}";
    document.head.appendChild(themeScript);
    
    // Load audio player
    const audioScript = document.createElement('script');
    audioScript.src = "{{ asset('templates/classic/js/audio.js') }}";
    document.head.appendChild(audioScript);
    
    // Load confetti manager
    const confettiScript = document.createElement('script');
    confettiScript.src = "{{ asset('templates/classic/js/confetti.js') }}";
    document.head.appendChild(confettiScript);
    
    // Load slideshow
    const slideshowScript = document.createElement('script');
    slideshowScript.src = "{{ asset('templates/classic/js/slideshow.js') }}";
    document.head.appendChild(slideshowScript);
    
    // Load main guest app
    const guestScript = document.createElement('script');
    guestScript.src = "{{ asset('templates/classic/js/guest.js') }}";
    document.head.appendChild(guestScript);
});