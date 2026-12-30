import { element, pickedPlayers, save, showScores, shuffle } from './play';

export default function memory(game) {
    const tiles = game.querySelector('[data-tiles]');
    const message = game.querySelector('[data-message]');
    const pictures = [...game.querySelector('[data-pictures]').content.children];
    let round = 0;

    function start() {
        const mine = ++round;
        const players = pickedPlayers(game).map((player) => ({ ...player, pairs: 0 }));
        const alone = players.length === 1;
        const deck = shuffle([...pictures.keys(), ...pictures.keys()]);
        let open = [];
        let tries = 0;
        let left = pictures.length;
        let turn = 0;
        let paused = false;
        // Alone: a perfect game is 100, and every extra try costs 4.
        const points = (player) => (alone ? Math.max(10, 100 - 4 * Math.max(0, tries - pictures.length)) : player.pairs * 10);
        const show = () => showScores(game.querySelector('[data-score]'), alone ? [['Tries', tries], ['Pairs left', left]] : players.map((p) => [p.name, p.pairs * 10]), alone ? -1 : turn);

        message.textContent = alone ? 'Find all the pairs' : `${players[0].name} starts`;
        show();
        tiles.replaceChildren(...deck.map((picture, i) => {
            const tile = element('button', 'tile', '?');
            tile.type = 'button';
            tile.setAttribute('aria-label', `Card ${i + 1}, hidden`);
            const hide = () => { tile.textContent = '?'; tile.classList.remove('is-up'); tile.setAttribute('aria-label', `Card ${i + 1}, hidden`); };
            tile.addEventListener('click', () => {
                if (paused || open.some((o) => o.tile === tile)) return;
                tile.replaceChildren(pictures[picture].cloneNode(true));
                tile.classList.add('is-up');
                tile.setAttribute('aria-label', `Card ${i + 1}, ${pictures[picture].title}`);
                open.push({ tile, picture, hide });
                if (open.length < 2) return;

                tries++;
                const [a, b] = open;
                open = [];
                if (a.picture === b.picture) {
                    [a, b].forEach((o) => { o.tile.classList.add('is-found'); o.tile.disabled = true; });
                    players[turn].pairs++;
                    left--;
                    message.textContent = alone ? 'A pair!' : `A pair! ${players[turn].name} goes again`;
                    show();
                    if (!left) finish();
                    return;
                }
                paused = true;
                setTimeout(() => {
                    if (mine !== round) return;
                    a.hide();
                    b.hide();
                    paused = false;
                    if (!alone) turn = 1 - turn;
                    message.textContent = alone ? 'Try again' : `${players[turn].name}'s turn`;
                    show();
                }, 900);
            });
            return tile;
        }));

        function finish() {
            const [a, b] = players;
            message.textContent = alone ? `Done in ${tries} tries. ${points(a)} points!` : a.pairs === b.pairs ? 'It is a draw!' : `${a.pairs > b.pairs ? a.name : b.name} wins!`;
            save(game, players.map((player) => ({ player: player.id, score: points(player) })));
        }
    }

    game.querySelector('[data-start]').addEventListener('click', start);
    game.querySelector('#rival').addEventListener('change', start);
    start();
}
