import { send } from './http';
import { refresh } from './live';

/* ---------------------------------------------------------------- sound */
let audio;
let muted = localStorage.getItem('cx-muted') === '1';

function beep(frequency, seconds = 0.06, shape = 'triangle', volume = 0.035, delay = 0) {
    if (muted || !navigator.userActivation?.hasBeenActive) return;
    audio ??= new AudioContext();
    audio.resume();
    const tone = audio.createOscillator();
    const gain = audio.createGain();
    const start = audio.currentTime + delay;
    tone.type = shape;
    tone.frequency.value = frequency;
    tone.connect(gain).connect(audio.destination);
    gain.gain.setValueAtTime(volume, start);
    gain.gain.exponentialRampToValueAtTime(0.0001, start + seconds);
    tone.start(start);
    tone.stop(start + seconds);
}

export const sound = {
    click: () => beep(520, 0.05, 'square', 0.02),
    success: () => { beep(660); beep(990, 0.09, 'triangle', 0.035, 0.055); },
    error: () => beep(150, 0.2, 'sawtooth', 0.04),
};

const soundButton = document.querySelector('[data-sound]');
if (soundButton) {
    const show = () => {
        soundButton.setAttribute('aria-pressed', String(!muted));
        soundButton.title = muted ? 'Sound is off' : 'Sound is on';
        soundButton.querySelector('.on').toggleAttribute('hidden', muted);
        soundButton.querySelector('.off').toggleAttribute('hidden', !muted);
    };
    show();
    soundButton.addEventListener('click', () => {
        muted = !muted;
        localStorage.setItem('cx-muted', muted ? '1' : '0');
        show();
        sound.success();
    });
}
document.addEventListener('click', (event) => { if (event.target.closest('.btn, .menu-link, .vote, .icon-btn, .tile')) sound.click(); });

/* ---------------------------------------------------------------- messages */
const toasts = document.getElementById('toasts');

function keep(toast, kind) {
    toast.addEventListener('click', () => toast.remove());
    if (kind === 'success') setTimeout(() => toast.remove(), 5000);
}

export function say(message, kind = 'error') {
    const toast = document.createElement('button');
    toast.type = 'button';
    toast.className = `toast accent-${kind === 'success' ? 'green' : 'red'}`;
    toast.textContent = message;
    toasts.append(toast);
    sound[kind]();
    keep(toast, kind);
}
document.querySelectorAll('[data-toast]').forEach((toast) => keep(toast, toast.dataset.toast));

/* ---------------------------------------------------------------- windows */
const confirmBox = document.getElementById('confirm');
let confirmed = null;
const isOutside = ({ target, clientX: x, clientY: y }) => {
    const box = target.getBoundingClientRect();
    return x < box.left || x > box.right || y < box.top || y > box.bottom;
};

document.addEventListener('click', async (event) => {
    const opener = event.target.closest('[data-open]');
    if (opener) document.getElementById(opener.dataset.open).showModal();
    if (event.target.closest('[data-close]') || (event.target.matches('dialog') && isOutside(event))) event.target.closest('dialog').close();
    const copy = event.target.closest('[data-copy]');
    if (copy) navigator.clipboard.writeText(copy.dataset.copy).then(() => say('Copied.', 'success'), () => say('Could not copy. Select the code instead.'));
});
document.querySelectorAll('dialog[data-reopen]').forEach((dialog) => dialog.showModal());
confirmBox?.querySelector('[data-yes]').addEventListener('click', () => {
    const { form, button } = confirmed;
    confirmBox.close();
    form.dataset.agreed = '1';
    form.requestSubmit(button);
});

/* ---------------------------------------------------------------- forms */
document.addEventListener('submit', async (event) => {
    const form = event.target;
    if (form.dataset.confirm && !form.dataset.agreed) {
        event.preventDefault();
        confirmed = { form, button: event.submitter };
        confirmBox.querySelector('p').textContent = form.dataset.confirm;
        confirmBox.showModal();
        return;
    }
    delete form.dataset.agreed;

    const file = form.querySelector('input[type=file]')?.files[0];
    if (file && file.size > 20 * 1024 * 1024) {
        event.preventDefault();
        say('That file is too big. Files can be up to 20 MB.');
        return;
    }

    // Small actions keep the page where it is.
    if (!('quick' in form.dataset)) {
        if (event.submitter && form.method === 'post') setTimeout(() => { event.submitter.disabled = true; });
        return;
    }
    event.preventDefault();
    if (form.dataset.busy) return;
    form.dataset.busy = '1';
    try {
        await send(form.action, 'POST', new FormData(form));
        if ('clear' in form.dataset) form.reset();
    } catch (error) {
        say(error.message);
    }
    delete form.dataset.busy;
    refresh();
});
// Coming back with the browser's Back button must not leave buttons switched off.
addEventListener('pageshow', (event) => { if (event.persisted) location.reload(); });
document.addEventListener('change', (event) => {
    if (event.target.matches('[data-send]')) event.target.form.requestSubmit();
    if (event.target.matches('[data-filters] select, [data-filters] [type=checkbox]')) event.target.form.requestSubmit();
});

/* ---------------------------------------------------------------- search */
const search = document.getElementById('search');
if (search) {
    const input = search.querySelector('input');
    const list = search.querySelector('[role=listbox]');
    const pages = JSON.parse(document.getElementById('pages').textContent);
    let chosen = 0;
    let asked = 0;
    let wait;

    const mark = () => [...list.children].forEach((row, i) => row.setAttribute('aria-selected', String(i === chosen)));
    const show = (rows) => {
        chosen = 0;
        list.replaceChildren(...rows.map((row) => {
            const link = document.createElement('a');
            link.href = row.url;
            link.className = 'found';
            link.setAttribute('role', 'option');
            const name = document.createElement('span');
            name.className = 'min-w-0 flex-1 truncate';
            name.textContent = row.label;
            const kind = document.createElement('span');
            kind.className = 'badge';
            kind.textContent = row.kind;
            link.append(name, kind);
            return link;
        }));
        if (!rows.length) list.textContent = 'Nothing found.';
        mark();
    };
    const look = async () => {
        const words = input.value.trim();
        const mine = pages.filter((page) => page.label.toLowerCase().includes(words.toLowerCase()));
        const turn = ++asked;
        if (words.length < 2) return show(mine);
        const found = await send(`/search?q=${encodeURIComponent(words)}`).catch(() => []);
        if (turn === asked) show([...mine, ...(found ?? [])]);
    };
    const open = () => { input.value = ''; show(pages); search.showModal(); input.focus(); };

    input.addEventListener('input', () => { clearTimeout(wait); wait = setTimeout(look, 180); });
    input.addEventListener('keydown', (event) => {
        const step = { ArrowDown: 1, ArrowUp: -1 }[event.key];
        if (step) { event.preventDefault(); chosen = Math.min(Math.max(chosen + step, 0), list.children.length - 1); mark(); }
        if (event.key === 'Enter') { event.preventDefault(); list.children[chosen]?.click(); }
    });
    document.querySelector('[data-search]').addEventListener('click', open);
    document.addEventListener('keydown', (event) => {
        if ((event.ctrlKey || event.metaKey) && event.key.toLowerCase() === 'k') { event.preventDefault(); search.open ? search.close() : open(); }
    });
}
