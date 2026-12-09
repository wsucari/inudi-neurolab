/* Módulo 31: menú adaptable con mejora progresiva y soporte de teclado. */
(() => {
    'use strict';
    const button = document.querySelector('.nl-toggle');
    const sidebar = document.getElementById('nl-sidebar');
    if (!button || !sidebar) return;
    const mobile = window.matchMedia('(max-width: 1000px)');
    function setOpen(open) {
        sidebar.hidden = !open;
        button.setAttribute('aria-expanded', String(open));
        button.textContent = open ? 'Cerrar menú' : 'Abrir menú';
    }
    function sync() {
        button.hidden = !mobile.matches;
        if (mobile.matches && sidebar.contains(document.activeElement)) button.focus();
        setOpen(!mobile.matches);
    }
    button.addEventListener('click', () => setOpen(sidebar.hidden));
    document.addEventListener('keydown', event => {
        if (event.key === 'Escape' && mobile.matches && !sidebar.hidden) {
            setOpen(false);
            button.focus();
        }
    });
    if (mobile.addEventListener) mobile.addEventListener('change', sync);
    else mobile.addListener(sync);
    sync();
})();

/* Preferencia visual global; no interviene en formularios ni simulaciones. */
(() => {
    'use strict';
    const key = 'inudi-neurolab-theme';
    const themes = ['light', 'dark', 'tech'];
    const select = document.getElementById('nl-theme');
    if (!select) return;

    function apply(theme, persist = true) {
        const value = themes.includes(theme) ? theme : 'tech';
        document.documentElement.dataset.theme = value;
        select.value = value;
        const colors = { light: '#f4f7fb', dark: '#090e17', tech: '#061827' };
        document.querySelector('meta[name="theme-color"]')?.setAttribute('content', colors[value]);
        if (persist) {
            try { localStorage.setItem(key, value); } catch (_) {}
        }
    }

    apply(document.documentElement.dataset.theme, false);
    select.addEventListener('change', event => apply(event.target.value));
})();
