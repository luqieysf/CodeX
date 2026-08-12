/**
 * CodeX shared front-end: toasts, mobile-nav, session flash, count-up stats,
 * a ⌘K command palette, and a lightweight Web-Audio SFX engine with mute.
 */

/* ----------------------------------------------------------------- sound */
let audioCtx = null;
let muted = localStorage.getItem('cx-muted') === '1';

function ensureCtx() {
    if (!audioCtx) {
        try { audioCtx = new (window.AudioContext || window.webkitAudioContext)(); } catch (e) { /* unsupported */ }
    }
    return audioCtx;
}

function blip(freq, dur = 0.06, type = 'square', gain = 0.035) {
    if (muted) return;
    const ctx = ensureCtx();
    if (!ctx) return;
    if (ctx.state === 'suspended') ctx.resume();
    const osc = ctx.createOscillator();
    const g = ctx.createGain();
    osc.type = type;
    osc.frequency.value = freq;
    osc.connect(g);
    g.connect(ctx.destination);
    const t = ctx.currentTime;
    g.gain.setValueAtTime(gain, t);
    g.gain.exponentialRampToValueAtTime(0.0001, t + dur);
    osc.start(t);
    osc.stop(t + dur);
}

const sfx = {
    click: () => blip(520, 0.05, 'square', 0.03),
    hover: () => blip(760, 0.025, 'sine', 0.012),
    success: () => { blip(660, 0.06, 'triangle', 0.04); setTimeout(() => blip(990, 0.09, 'triangle', 0.04), 55); },
    error: () => blip(150, 0.2, 'sawtooth', 0.05),
    open: () => blip(880, 0.05, 'sine', 0.03),
};

/* ----------------------------------------------------------------- toast */
const TOAST_ICONS = { success: '▸', error: '✕', warn: '⚠', info: '›' };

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
    el.innerHTML = '<span aria-hidden="true" style="margin-right:.5rem;opacity:.85"></span><span></span>';
    el.firstElementChild.textContent = TOAST_ICONS[type] || TOAST_ICONS.info;
    el.lastElementChild.textContent = message;
    host.appendChild(el);

    (sfx[type] || sfx.click)();

    const dismiss = () => {
        el.classList.add('is-leaving');
        el.addEventListener('animationend', () => el.remove(), { once: true });
    };
    el.addEventListener('click', dismiss);
    if (timeout > 0) setTimeout(dismiss, timeout);
    return el;
}

/* ------------------------------------------------------------- count-up */
function initCountUp() {
    const reduce = matchMedia('(prefers-reduced-motion: reduce)').matches;
    document.querySelectorAll('.cx-stat__value').forEach((node) => {
        const raw = node.textContent.trim();
        const m = raw.match(/^(\d+(?:\.\d+)?)(\D*)$/);
        if (!m) return;                       // not a plain number — leave it
        const target = parseFloat(m[1]);
        const suffix = m[2] || '';
        const decimals = (m[1].split('.')[1] || '').length;
        const finalText = m[1] + suffix;

        // No animation when hidden / reduced-motion — just show the real value.
        if (reduce || document.hidden) { node.textContent = finalText; return; }

        const dur = 900;
        const start = performance.now();
        let done = false;
        const finalize = () => { if (done) return; done = true; node.textContent = finalText; };
        const tick = (now) => {
            if (done) return;
            const p = Math.min(1, (now - start) / dur);
            node.textContent = (target * (1 - Math.pow(1 - p, 3))).toFixed(decimals) + suffix;
            if (p < 1) requestAnimationFrame(tick);
            else finalize();
        };
        node.textContent = '0' + suffix;
        requestAnimationFrame(tick);
        setTimeout(finalize, dur + 250);      // safety net if rAF is throttled/paused
    });
}

/* -------------------------------------------------------- command palette */
function initCommandPalette() {
    const data = document.getElementById('cx-nav-data');
    if (!data) return;
    let items = [];
    try { items = JSON.parse(data.textContent); } catch (e) { return; }

    const overlay = document.createElement('div');
    overlay.className = 'cx-cmdk';
    overlay.innerHTML =
        '<div class="cx-cmdk__box">' +
        '<input class="cx-cmdk__input" placeholder="Jump to… (type a module)" aria-label="Command palette">' +
        '<div class="cx-cmdk__list"></div></div>';
    document.body.appendChild(overlay);

    const input = overlay.querySelector('.cx-cmdk__input');
    const list = overlay.querySelector('.cx-cmdk__list');
    let filtered = items;
    let active = 0;

    const render = () => {
        list.innerHTML = '';
        filtered.forEach((it, i) => {
            const row = document.createElement('div');
            row.className = 'cx-cmdk__item' + (i === active ? ' is-active' : '');
            row.innerHTML = '<span class="k">' + (it.icon || '›') + '</span><span style="flex:1"></span><span class="cx-kbd">↵</span>';
            row.children[1].textContent = it.label;
            row.addEventListener('click', () => go(it));
            row.addEventListener('mouseenter', () => { active = i; paint(); });
            list.appendChild(row);
        });
    };
    const paint = () => list.querySelectorAll('.cx-cmdk__item').forEach((r, i) => r.classList.toggle('is-active', i === active));
    const go = (it) => { if (it) window.location.href = it.url; };

    const open = () => { overlay.classList.add('is-open'); input.value = ''; filtered = items; active = 0; render(); input.focus(); sfx.open(); };
    const close = () => overlay.classList.remove('is-open');

    input.addEventListener('input', () => {
        const q = input.value.toLowerCase();
        filtered = items.filter((it) => it.label.toLowerCase().includes(q));
        active = 0;
        render();
    });
    input.addEventListener('keydown', (e) => {
        if (e.key === 'ArrowDown') { e.preventDefault(); active = Math.min(active + 1, filtered.length - 1); paint(); }
        else if (e.key === 'ArrowUp') { e.preventDefault(); active = Math.max(active - 1, 0); paint(); }
        else if (e.key === 'Enter') { e.preventDefault(); go(filtered[active]); }
        else if (e.key === 'Escape') { close(); }
    });
    overlay.addEventListener('click', (e) => { if (e.target === overlay) close(); });

    document.addEventListener('keydown', (e) => {
        if ((e.metaKey || e.ctrlKey) && e.key.toLowerCase() === 'k') { e.preventDefault(); overlay.classList.contains('is-open') ? close() : open(); }
    });
    document.querySelectorAll('[data-cx-cmdk]').forEach((b) => b.addEventListener('click', open));
}

/* --------------------------------------------------------- interactions */
function initSoundWiring() {
    document.addEventListener('click', (e) => {
        if (e.target.closest('.cx-btn, .cx-nav__link, .cx-module, .cx-vote, .cx-cmdk__item, .cx-iconbtn')) sfx.click();
    });
    document.querySelectorAll('.cx-nav__link, .cx-module').forEach((el) =>
        el.addEventListener('mouseenter', () => sfx.hover()));

    const btn = document.querySelector('[data-cx-mute]');
    if (btn) {
        const paint = () => { btn.textContent = muted ? '🔇' : '🔊'; btn.title = muted ? 'Sound off' : 'Sound on'; };
        paint();
        btn.addEventListener('click', () => {
            muted = !muted;
            localStorage.setItem('cx-muted', muted ? '1' : '0');
            paint();
            if (!muted) sfx.success();
        });
    }
}

/* --------------------------------------------------------------- boot */
function initFlash() {
    const flash = document.getElementById('cx-flash');
    if (!flash) return;
    ['success', 'error', 'info'].forEach((key) => {
        if (flash.dataset[key]) cxToast(flash.dataset[key], key);
    });
}

function initNavToggle() {
    const toggle = document.querySelector('[data-cx-nav-toggle]');
    const links = document.querySelector('[data-cx-nav-links]');
    if (!toggle || !links) return;
    toggle.addEventListener('click', () => {
        links.classList.toggle('cx-nav__links--open');
        toggle.setAttribute('aria-expanded', links.classList.contains('cx-nav__links--open') ? 'true' : 'false');
    });
}

function init() {
    initFlash();
    initNavToggle();
    initCountUp();
    initCommandPalette();
    initSoundWiring();
}

if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', init);
else init();

window.cxToast = cxToast;
