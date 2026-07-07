// Theme toggle: default to dark mode and persist choice in localStorage
(function(){
    const STORAGE_KEY = 'site-theme'; // values: 'dark' or 'light'
    const BUTTON_ID = 'button-theme';
    const ICON_CLASSES = { dark: 'fa-moon', light: 'fa-sun' };

    function applyTheme(theme){
        if (!theme) return;
        try { document.documentElement.setAttribute('data-bs-theme', theme); } catch(e){}
        updateButtonIcon(theme);
    }

    function updateButtonIcon(theme){
        const btn = document.getElementById(BUTTON_ID);
        if (!btn) return;
        const icon = btn.querySelector('i');
        if (!icon) return;
        icon.classList.remove(...Object.values(ICON_CLASSES));
        icon.classList.add(ICON_CLASSES[theme] || ICON_CLASSES.dark);
    }

    function readStored(){
        try { return localStorage.getItem(STORAGE_KEY); } catch(e) { return null; }
    }

    function store(theme){
        try { localStorage.setItem(STORAGE_KEY, theme); } catch(e){}
    }

    function toggleTheme(){
        const current = readStored() || document.documentElement.getAttribute('data-bs-theme') || 'dark';
        const next = current === 'dark' ? 'light' : 'dark';
        applyTheme(next);
        store(next);
    }

    function init(){
        // Default priority: stored value -> default dark
        let theme = readStored();
        if (!theme) theme = 'dark';
        applyTheme(theme);

        const btn = document.getElementById(BUTTON_ID);
        if (btn) {
            btn.addEventListener('click', function(e){
                e.preventDefault();
                toggleTheme();
            });
        }
    }

    if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', init);
    else init();

})();
// Simplified Theme Toggle
class ThemeManager {
    constructor() {
        this.themeColors = {
            '#000000': '#ffffff',
            '#ffffff': '#000000',
            '#212529': '#f8f9fa',
            '#f8f9fa': '#212529'
        };
        this.themeLight = ['#ffffff', '#f8f9fa'];
        this.themeDark = ['#000000', '#212529'];
        this.isAuto = false;
        this.metaTheme = document.querySelector('meta[name="theme-color"]');
        
        this.init();
    }
    
    init() {
        // Get current theme from localStorage or system preference
        const savedTheme = localStorage.getItem('theme');
        const html = document.documentElement;
        
        if (!savedTheme) {
            const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
            localStorage.setItem('theme', prefersDark ? 'dark' : 'light');
        }
        
        const theme = localStorage.getItem('theme') || 'light';
        
        // Apply theme
        if (theme === 'dark') {
            this.setDark();
        } else {
            this.setLight();
        }
        
        // Setup theme button
        const themeBtn = document.getElementById('button-theme');
        if (themeBtn) {
            themeBtn.addEventListener('click', () => this.toggle());
        }
    }
    
    setLight() {
        localStorage.setItem('theme', 'light');
        document.documentElement.setAttribute('data-bs-theme', 'light');
        this.updateMetaTheme(this.themeDark);
    }
    
    setDark() {
        localStorage.setItem('theme', 'dark');
        document.documentElement.setAttribute('data-bs-theme', 'dark');
        this.updateMetaTheme(this.themeLight);
    }
    
    toggle() {
        const currentTheme = localStorage.getItem('theme');
        if (currentTheme === 'dark') {
            this.setLight();
        } else {
            this.setDark();
        }
    }
    
    updateMetaTheme(listTheme) {
        const now = this.metaTheme.getAttribute('content');
        this.metaTheme.setAttribute('content', 
            listTheme.some(i => i === now) ? this.themeColors[now] : now);
    }
    
    isDarkMode() {
        return localStorage.getItem('theme') === 'dark';
    }
}

// Initialize theme manager
document.addEventListener('DOMContentLoaded', () => {
    window.themeManager = new ThemeManager();
});