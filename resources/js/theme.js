/* Thème clair / sombre, mémorisé séparément pour l'espace Joow (clair par défaut)
   et pour le site vitrine (bleu nuit par défaut). */
export const KEYS = { app: 'joow-theme-app', site: 'joow-theme' };
export const DEFAULTS = { app: 'light', site: 'dark' };

export const scopeFor = (component) => (String(component || '').startsWith('Public/') ? 'site' : 'app');

export function applyTheme(scope) {
    const html = document.documentElement;
    html.dataset.themeScope = scope;
    let v = null;
    try { v = localStorage.getItem(KEYS[scope]); } catch (e) {}
    html.classList.toggle('light', (v || DEFAULTS[scope]) === 'light');
}

export function toggleTheme() {
    const html = document.documentElement;
    const scope = html.dataset.themeScope || 'site';
    const light = html.classList.toggle('light');
    try { localStorage.setItem(KEYS[scope], light ? 'light' : 'dark'); } catch (e) {}
}
