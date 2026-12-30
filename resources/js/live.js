import Echo from 'laravel-echo';
import Pusher from 'pusher-js';
import { token } from './http';

/*
 * Keeps open pages up to date. Parts of a page that can change have
 * data-live="missions" (or ideas, files, team, games, or * for anything).
 * When the server says a part changed, the page is loaded again in the
 * background and only those parts are swapped.
 */
const settings = document.querySelector('meta[name=live]')?.dataset;
const online = new Set();
let waiting = new Set();
let timer;
let running = false;

export function refresh(part = null) {
    waiting.add(part);
    clearTimeout(timer);
    timer = setTimeout(load, 120);
}

/** Someone is typing, dragging or has something open here, so this part waits. */
const inUse = (region) => region.querySelector('details[open], dialog[open], .is-moving')
    || (region.contains(document.activeElement) && document.activeElement.matches('input:not([type=checkbox]), textarea, select'));

async function load() {
    if (running) return refresh([...waiting][0]);
    const parts = waiting;
    waiting = new Set();
    const wanted = (region) => parts.has(null) || region.dataset.live.split(' ').some((name) => name === '*' || parts.has(name));
    const regions = [...document.querySelectorAll('[data-live][id]')].filter(wanted);
    if (!regions.length && !parts.has(null)) return;

    running = true;
    try {
        const response = await fetch(location.href, { headers: { 'X-Live': '1' } });
        // Removed from the team, logged out, or the thing on this page is gone.
        if (response.redirected || response.status === 404) return location.reload();
        if (!response.ok) return;
        const fresh = new DOMParser().parseFromString(await response.text(), 'text/html');
        for (const region of regions) {
            const next = fresh.getElementById(region.id);
            if (!next || next.innerHTML === region.dataset.last) continue;
            if (inUse(region)) { setTimeout(() => refresh(region.dataset.live.split(' ')[0]), 1500); continue; }
            const focus = region.contains(document.activeElement) ? [...region.querySelectorAll('button, input, a')].indexOf(document.activeElement) : -1;
            region.dataset.last = next.innerHTML;
            region.replaceChildren(...next.cloneNode(true).childNodes);
            if (focus >= 0) region.querySelectorAll('button, input, a')[focus]?.focus();
        }
        showOnline();
    } catch {
        // No connection. The page loads again once it is back.
    } finally {
        running = false;
    }
}

function showOnline() {
    document.querySelectorAll('[data-person]').forEach((dot) => dot.classList.toggle('is-online', online.has(Number(dot.dataset.person))));
}

export let echo = null;
export const me = Number(settings?.me);

if (settings?.key) {
    const secure = location.protocol === 'https:';
    const port = Number(settings.port || location.port || (secure ? 443 : 80));
    echo = new Echo({
        broadcaster: 'reverb', Pusher, key: settings.key, wsHost: location.hostname, wsPort: port, wssPort: port,
        forceTLS: secure, enabledTransports: ['ws', 'wss'], csrfToken: token,
    });

    const dot = document.getElementById('live-dot');
    let wasOn = false;
    echo.connector.pusher.connection.bind('state_change', ({ current }) => {
        const on = current === 'connected';
        dot.classList.toggle('is-on', on);
        dot.textContent = on ? 'Live' : 'Reconnecting';
        // Catches up on whatever was missed while the connection was down.
        if (on && wasOn) refresh();
        wasOn ||= on;
    });

    echo.join(`team.${settings.team}`)
        .here((people) => { online.clear(); people.forEach((p) => online.add(p.id)); showOnline(); })
        .joining((person) => { online.add(person.id); showOnline(); })
        .leaving((person) => { online.delete(person.id); showOnline(); })
        // Someone may have been removed, so after a change to the team every page checks again.
        .listen('.changed', ({ part }) => refresh(part === 'team' ? null : part));
} else {
    document.getElementById('live-dot')?.remove();
}

document.addEventListener('visibilitychange', () => { if (!document.hidden && settings) refresh(); });
