import { element, pickedPlayers, save, showScores, shuffle } from './play';

const WORDS = ['neon', 'robot', 'river', 'market', 'laser', 'garden', 'signal', 'castle', 'pilot', 'coffee', 'shadow', 'magnet', 'bridge', 'planet', 'ticket', 'dragon',
    'mirror', 'engine', 'island', 'pepper', 'camera', 'thunder', 'basket', 'circle', 'winter', 'hammer', 'violin', 'desert', 'button', 'tunnel', 'lantern', 'satellite',
    'school', 'monsoon', 'compass', 'whistle', 'battery', 'forest', 'crystal', 'jacket'];
const LOOK = { pink: 'word-pink', blue: 'word-blue', plain: 'word-plain', trap: 'word-trap' };
const NAMES = { pink: 'Pink', blue: 'Blue' };

export default function code(game) {
    const tiles = game.querySelector('[data-tiles]');
    const message = game.querySelector('[data-message]');
    const key = game.querySelector('dialog');
    const pass = game.querySelector('[data-pass]');
    let cards;
    let found;
    let side;
    let over;

    const total = { pink: 5, blue: 4 };
    const other = () => (side === 'pink' ? 'blue' : 'pink');
    const show = () => showScores(game.querySelector('[data-score]'), [['Pink', `${found.pink} of 5`], ['Blue', `${found.blue} of 4`]], side === 'pink' ? 0 : 1);

    function start() {
        const kinds = shuffle([...Array(5).fill('pink'), ...Array(4).fill('blue'), ...Array(6).fill('plain'), 'trap']);
        cards = shuffle(WORDS).slice(0, 16).map((word, i) => ({ word, kind: kinds[i] }));
        found = { pink: 0, blue: 0 };
        side = 'pink';
        over = false;
        pass.disabled = false;
        message.textContent = 'Pink starts. Show the key to the clue givers first.';
        // What each word hides stays out of the page until it is opened.
        tiles.replaceChildren(...cards.map((card) => {
            const tile = element('button', 'tile word', card.word);
            tile.type = 'button';
            tile.addEventListener('click', () => open(card, tile));
            card.tile = tile;
            return tile;
        }));
        show();
    }

    function open(card, tile) {
        if (over || tile.disabled) return;
        tile.classList.add(LOOK[card.kind]);
        tile.disabled = true;
        if (card.kind === 'trap') return finish(other(), `${NAMES[side]} opened the black word.`);
        if (card.kind !== 'plain') found[card.kind]++;
        const done = ['pink', 'blue'].find((name) => found[name] === total[name]);
        if (done) return finish(done, `${NAMES[done]} found every word.`);
        if (card.kind === side) message.textContent = `Yes! ${NAMES[side]} can guess again.`;
        else nextSide(card.kind === 'plain' ? 'Nobody owns that word.' : `That one is ${NAMES[card.kind]}'s.`);
        show();
    }

    function nextSide(why) {
        side = other();
        message.textContent = `${why} ${NAMES[side]}'s turn.`;
        show();
    }

    function finish(winner, why) {
        over = true;
        pass.disabled = true;
        cards.forEach((card) => { card.tile.classList.add(LOOK[card.kind]); card.tile.disabled = true; });
        message.textContent = `${why} ${NAMES[winner]} wins!`;
        show();
        const [pink, blue] = pickedPlayers(game);
        const points = (name) => found[name] + (winner === name ? 5 : 0);
        save(game, [{ player: pink.id, score: points('pink') }, ...(blue ? [{ player: blue.id, score: points('blue') }] : [])]);
    }

    const next = key.querySelector('[data-key-next]');
    const keyTiles = key.querySelector('[data-key-tiles]');
    game.querySelector('[data-key]').addEventListener('click', () => {
        keyTiles.replaceChildren();
        key.querySelector('[data-key-text]').textContent = 'Clue givers only. Everyone else, look away.';
        next.textContent = 'Show the key';
        key.showModal();
    });
    next.addEventListener('click', () => {
        if (keyTiles.children.length) { keyTiles.replaceChildren(); return key.close(); }
        keyTiles.replaceChildren(...cards.map((card) => element('span', `tile word ${LOOK[card.kind]}`, card.word)));
        key.querySelector('[data-key-text]').textContent = 'Remember your words, then hide this again.';
        next.textContent = 'Hide the key';
    });
    key.addEventListener('close', () => keyTiles.replaceChildren());
    pass.addEventListener('click', () => { if (!over) nextSide(`${NAMES[side]} stopped.`); });
    game.querySelector('[data-start]').addEventListener('click', start);
    start();
}
