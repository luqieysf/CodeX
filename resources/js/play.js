import { send } from './http';
import { say } from './ui';

export const shuffle = (list) => {
    const mixed = [...list];
    for (let i = mixed.length - 1; i > 0; i--) {
        const j = Math.floor(Math.random() * (i + 1));
        [mixed[i], mixed[j]] = [mixed[j], mixed[i]];
    }
    return mixed;
};

export const element = (tag, className, text) => {
    const made = document.createElement(tag);
    if (className) made.className = className;
    if (text !== undefined) made.textContent = text;
    return made;
};

/** Me, and the teammate picked in the list, if any. */
export function pickedPlayers(game) {
    const rival = game.querySelector('#rival');
    return [{ id: Number(game.dataset.me), name: game.dataset.myName }, ...(rival.value ? [{ id: Number(rival.value), name: rival.selectedOptions[0].text }] : [])];
}

export async function save(game, scores) {
    try {
        await send(game.dataset.save, 'POST', { game: game.dataset.game, scores });
        say('Score saved.', 'success');
    } catch (error) {
        say(`The score was not saved. ${error.message}`);
    }
}

export function showScores(box, rows, turn) {
    box.replaceChildren(...rows.map(([name, score], i) => {
        const row = element('div', 'row');
        if (i === turn) row.classList.add('text-cyan');
        row.append(element('span', 'min-w-0 flex-1 truncate', name), element('strong', 'text-xl', score));
        return row;
    }));
}
