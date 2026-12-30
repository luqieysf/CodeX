import { send } from './http';
import { echo, me } from './live';
import { element } from './play';
import { say, sound } from './ui';

const INKS = ['#12e8ff', '#ff5fdf', '#25ff8f', '#ffc231', '#ff6b88', '#a866ff', '#ffffff', '#0b0716'];

export default function draw(game) {
    const at = (name) => game.querySelector(`[data-${name}]`);
    const canvas = at('canvas');
    const pen = canvas.getContext('2d');
    const { id, url } = game.dataset;
    const turnText = document.querySelector('[data-turn]');
    let state = null;
    let endsAt = 0;
    let lines = [];
    let shownTurn = null;
    let people = [];

    if (!echo) return say('Live updates are off, so this game cannot be played right now.');
    const room = echo.join(`draw.${id}`);

    /* ------------------------------------------------------ the picture */
    const wipe = () => { lines = []; pen.fillStyle = INKS[7]; pen.fillRect(0, 0, canvas.width, canvas.height); };
    function paint({ c, s, p }) {
        pen.strokeStyle = INKS[c] ?? INKS[0];
        pen.lineWidth = s;
        pen.lineCap = pen.lineJoin = 'round';
        pen.beginPath();
        pen.moveTo(p[0], p[1]);
        for (let i = 0; i < p.length; i += 2) pen.lineTo(p[i], p[i + 1]);
        pen.stroke();
    }
    wipe();

    let ink = 0;
    let size = 10;
    let points = null;
    let last = 0;
    const mine = () => state?.status === 'drawing' && state.drawer === me;
    const place = (event) => {
        const box = canvas.getBoundingClientRect();
        return [Math.round(((event.clientX - box.left) / box.width) * canvas.width), Math.round(((event.clientY - box.top) / box.height) * canvas.height)];
    };
    const flush = () => {
        if (!points || points.length < 2) return;
        const line = { t: state.turn, c: ink, s: size, p: points };
        lines.push(line);
        room.whisper('line', line);
        points = points.slice(-2);
        last = performance.now();
    };
    canvas.addEventListener('pointerdown', (event) => {
        if (!mine() || event.button) return;
        canvas.setPointerCapture(event.pointerId);
        points = place(event);
        paint({ c: ink, s: size, p: points });
    });
    canvas.addEventListener('pointermove', (event) => {
        if (!points || !mine()) return;
        for (const step of event.getCoalescedEvents?.() ?? [event]) {
            const [x, y] = place(step);
            paint({ c: ink, s: size, p: [...points.slice(-2), x, y] });
            points.push(x, y);
        }
        // Small bundles: quick enough to look live, few enough to be cheap.
        if (performance.now() - last > 50 || points.length > 400) flush();
    });
    const lift = () => { if (mine()) flush(); points = null; };
    canvas.addEventListener('pointerup', lift);
    canvas.addEventListener('pointercancel', lift);

    game.querySelectorAll('[data-ink]').forEach((button) => button.addEventListener('click', () => {
        ink = Number(button.dataset.ink);
        game.querySelectorAll('[data-ink]').forEach((b) => b.setAttribute('aria-pressed', String(b === button)));
    }));
    at('size').addEventListener('input', (event) => { size = Number(event.target.value); });
    at('clear-canvas').addEventListener('click', () => { wipe(); room.whisper('wipe', { t: state.turn }); });

    /* ------------------------------------------------------ other players */
    room.here((list) => { people = list.map((p) => p.id); if (people.length > 1) room.whisper('need', { from: me }); load(); })
        .joining((person) => people.push(person.id))
        .leaving((person) => { people = people.filter((other) => other !== person.id); })
        .listen('.changed', ({ name, guess }) => { if (guess) addGuess(name, guess); else load(); })
        .listenForWhisper('line', (line) => {
            if (!state || line.t !== state.turn || mine() && !line.to || (line.to && line.to !== me)) return;
            lines.push(line);
            paint(line);
        })
        .listenForWhisper('wipe', ({ t }) => { if (t === state?.turn) wipe(); })
        // Someone opened the page halfway, so one player sends them the picture so far.
        .listenForWhisper('need', ({ from }) => {
            const helper = Math.min(...people.filter((other) => other !== from));
            if (helper === me && lines.length) [...lines].forEach((line, i) => setTimeout(() => room.whisper('line', { ...line, to: from }), 400 + i * 10));
        });

    function addGuess(name, guess) {
        const list = at('guesses');
        list.querySelector('.text-muted:only-child')?.remove();
        const row = element('li');
        row.append(element('strong', '', `${name}: `), guess);
        list.prepend(row);
        while (list.children.length > 30) list.lastChild.remove();
    }

    /* ------------------------------------------------------ the game */
    let loading = false;
    let again = false;
    async function load() {
        if (loading) { again = true; return; }
        loading = true;
        try { show(await send(`${url}/state`)); } catch (error) { say(error.message); }
        loading = false;
        if (again) { again = false; load(); }
    }

    function show(next) {
        const before = state;
        state = next;
        endsAt = next.left === null ? 0 : performance.now() + next.left * 1000;
        if (next.turn !== shownTurn && next.status === 'drawing') {
            if (shownTurn !== null) wipe();
            shownTurn = next.turn;
            at('guesses').replaceChildren();
        }
        const name = next.players.find((p) => p.id === next.drawer)?.name;
        const iKnow = next.players.find((p) => p.id === me)?.guessed;
        const best = [...next.players].sort((a, b) => b.score - a.score);
        if (iKnow && !before?.players.find((p) => p.id === me)?.guessed) sound.success();

        at('message').textContent = {
            lobby: next.players.length < 2 ? 'Waiting for a second player' : `${next.players.length} players are here`,
            drawing: mine() ? 'Your turn. Draw this:' : !next.playing ? `Watching ${name} draw` : iKnow ? 'You got it!' : `${name} is drawing. What is it?`,
            reveal: 'The word was',
            finished: best.length > 1 && best[0].score === best[1].score ? 'It is a draw!' : `${best[0]?.name} wins!`,
        }[next.status];
        at('word').textContent = next.word ? (next.knows ? next.word : [...next.word].map((c) => (c === ' ' ? '  ' : c)).join(' ')) : '';
        turnText.textContent = ['drawing', 'reveal'].includes(next.status) ? `Turn ${next.turn + 1} of ${next.turns}` : '';
        canvas.classList.toggle('is-mine', mine());
        at('tools').hidden = !mine();
        at('guess').hidden = !(next.status === 'drawing' && next.playing && !mine() && !iKnow);
        at('start').hidden = next.status !== 'lobby' || !next.playing;
        at('start').disabled = next.players.length < 2;
        at('again').hidden = next.status !== 'finished';
        at('players').replaceChildren(...best.map((player) => {
            const row = element('div', 'row');
            row.append(element('span', 'min-w-0 flex-1 truncate', player.name + (player.id === next.drawer ? ' (drawing)' : '')));
            if (player.guessed) row.append(element('span', 'badge accent-green', 'Got it'));
            row.append(element('strong', 'text-xl text-cyan', player.score));
            return row;
        }));
    }

    let asked = 0;
    setInterval(() => {
        if (!endsAt) { at('clock').value = 0; return; }
        const left = (endsAt - performance.now()) / 1000;
        at('clock').value = state.status === 'drawing' ? Math.max(0, left / state.seconds) : 0;
        if (left < -0.2 && performance.now() - asked > 1500) { asked = performance.now(); load(); }
    }, 200);

    at('start').addEventListener('click', () => send(`${url}/start`, 'POST').catch((error) => say(error.message)));
    at('guess').addEventListener('submit', async (event) => {
        event.preventDefault();
        const input = event.target.querySelector('input');
        const guess = input.value.trim();
        input.value = '';
        input.focus();
        if (guess) await send(`${url}/guess`, 'POST', { guess }).catch((error) => say(error.message));
    });
}
