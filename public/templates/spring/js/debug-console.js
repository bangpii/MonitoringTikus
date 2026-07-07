// Minimal debug loader to confirm JS execution and script inclusion
console.log('%cDEBUG-LOADER: debug-console.js executing', 'background: purple; color: white; padding:6px; font-weight:700;');
console.log('DEBUG-LOADER: location =', window.location.href);
console.log('DEBUG-LOADER: document.readyState =', document.readyState);
console.log('DEBUG-LOADER: scripts present count =', document.scripts.length);
try {
    console.log('DEBUG-LOADER: first 3 script srcs:', Array.from(document.scripts).slice(0,3).map(s => s.src || '[inline]'));
} catch (e) {
    console.log('DEBUG-LOADER: error enumerating scripts', e);
}
window.__debugConsoleLoaded = true;
