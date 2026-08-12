/**
 * CodeX shared front-end behaviour: toast notifications, mobile-nav toggle,
 * and flashing of Laravel session messages. Imported from resources/js/app.js.
 */

const TOAST_ICONS = {
    success: '▸', // ▸
    error: '✕',   // ✕
    warn: '⚠',    // ⚠
    info: '›',    // ›
};

/**
 * Show a cyberpunk toast.
 * @param {string} message
 * @param {'success'|'error'|'warn'|'info'} [type='info']
 * @param {number} [timeout=4000] ms before auto-dismiss (0 = sticky)
 */
export function cxToast(message, type = 'info', timeout = 4000) {
    let host = document.getElementById('cx-toasts');
    if (!host) {
        host = document.createElement('div');
        host.id = 'cx-toasts';
        document.body.appendChild(host);
    }

    const el = document.createElement('div');
    el.className = 'cx-toast cx-toast--' + type;
    el.setAttribute('role', 'status');
    el.innerHTML =
        '<span aria-hidden="true" style="margin-right:.5rem;opacity:.85">' +
        (TOAST_ICONS[type] || TOAST_ICONS.info) +
        '</span>' +
        '<span></span>';
    el.lastElementChild.textContent = message;
    host.appendChild(el);

    const dismiss = () => {
        el.classList.add('is-leaving');
        el.addEventListener('animationend', () => el.remove(), { once: true });
    };
    el.addEventListener('click', dismiss);
    if (timeout > 0) setTimeout(dismiss, timeout);

    return el;
}

function initFlash() {
    const flash = document.getElementById('cx-flash');
    if (!flash) return;
    const map = { success: 'success', error: 'error', info: 'info' };
    Object.keys(map).forEach((key) => {
        const msg = flash.dataset[key];
        if (msg) cxToast(msg, map[key]);
    });
}

function initNavToggle() {
    const toggle = document.querySelector('[data-cx-nav-toggle]');
    const links = document.querySelector('[data-cx-nav-links]');
    if (!toggle || !links) return;
    toggle.addEventListener('click', () => {
        links.classList.toggle('cx-nav__links--open');
        toggle.setAttribute(
            'aria-expanded',
            links.classList.contains('cx-nav__links--open') ? 'true' : 'false'
        );
    });
}

function init() {
    initFlash();
    initNavToggle();
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init);
} else {
    init();
}

// expose globally for inline handlers / other modules
window.cxToast = cxToast;
