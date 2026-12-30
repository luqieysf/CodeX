import './ui';
import './live';
import './board';

const game = document.querySelector('[data-game]');
if (game) {
    const load = { memory: () => import('./memory'), code: () => import('./code'), draw: () => import('./draw') }[game.dataset.game];
    load().then((module) => module.default(game));
}
