import { send } from './http';
import { refresh } from './live';
import { say } from './ui';

const board = document.querySelector('[data-board]');
if (board) {
    const move = async (card, status) => {
        try {
            await send(card.dataset.card, 'PATCH', { status });
        } catch (error) {
            say(error.message);
        }
        refresh('missions');
    };

    // Phones and keyboards use the list on each card. A mouse can also drag.
    board.addEventListener('change', (event) => {
        if (!event.target.matches('[data-move]')) return;
        const { value } = event.target;
        event.target.blur();
        move(event.target.closest('.card'), value);
    });

    let drag = null;
    const columnAt = (x, y) => document.elementFromPoint(x, y)?.closest('.column');
    const mark = (column) => board.querySelectorAll('.column').forEach((c) => c.classList.toggle('is-target', c === column));

    board.addEventListener('pointerdown', (event) => {
        const card = event.target.closest('.card');
        if (!card || event.pointerType !== 'mouse' || event.button !== 0 || event.target.closest('select')) return;
        const box = card.getBoundingClientRect();
        drag = { card, ghost: null, x: event.clientX, y: event.clientY, left: event.clientX - box.left, top: event.clientY - box.top, width: box.width };
    });
    addEventListener('pointermove', (event) => {
        if (!drag) return;
        if (!drag.ghost) {
            if (Math.hypot(event.clientX - drag.x, event.clientY - drag.y) < 6) return;
            drag.ghost = drag.card.cloneNode(true);
            drag.ghost.classList.add('card-ghost');
            drag.ghost.style.width = `${drag.width}px`;
            document.body.append(drag.ghost);
            drag.card.classList.add('is-moving');
            getSelection().removeAllRanges();
        }
        event.preventDefault();
        drag.ghost.style.left = `${event.clientX - drag.left}px`;
        drag.ghost.style.top = `${event.clientY - drag.top}px`;
        mark(columnAt(event.clientX, event.clientY));
    });
    const end = (event) => {
        if (!drag) return;
        const { card, ghost } = drag;
        drag = null;
        mark(null);
        if (!ghost) return;
        ghost.remove();
        card.classList.remove('is-moving');
        // The click that ends a drag must not open the mission.
        const stop = (click) => { click.preventDefault(); click.stopPropagation(); };
        addEventListener('click', stop, true);
        setTimeout(() => removeEventListener('click', stop, true), 0);
        const column = event.type === 'pointerup' && columnAt(event.clientX, event.clientY);
        if (column && column !== card.closest('.column')) {
            column.querySelector('.empty')?.remove();
            column.querySelector('h2').after(card);
            move(card, column.dataset.status);
        }
    };
    addEventListener('pointerup', end);
    addEventListener('pointercancel', end);
    board.addEventListener('selectstart', (event) => { if (drag) event.preventDefault(); });
}
