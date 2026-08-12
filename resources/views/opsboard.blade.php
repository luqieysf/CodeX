@extends('layouts.codex')

@section('title', 'CodeX // Ops Board')

@php
    $columns = ['To Do', 'In Progress', 'Done', 'Failed'];
    $byStatus = $operations->groupBy('status');
    $now = now();
@endphp

@section('content')
    <header style="display:flex;align-items:flex-end;justify-content:space-between;gap:1rem;flex-wrap:wrap;margin-bottom:1.25rem">
        <div>
            <p class="cx-heading-kicker" style="color:var(--cx-cyan)">// MISSION COORDINATION</p>
            <h1 style="font-size:2.2rem">OPS BOARD</h1>
        </div>
        <button class="cx-btn cx-btn--primary" data-open-op-modal>+ New Operation</button>
    </header>

    {{-- Stats --}}
    <section style="display:grid;grid-template-columns:repeat(auto-fit,minmax(130px,1fr));gap:.85rem;margin-bottom:1.5rem">
        @foreach ([
            ['Total', $stats['total'], 'var(--cx-cyan)'],
            ['In Progress', $stats['in_progress'], 'var(--cx-amber)'],
            ['Done', $stats['done'], 'var(--cx-green)'],
            ['Completion', $stats['completion_rate'].'%', 'var(--cx-cyan)'],
            ['Overdue', $stats['overdue'], 'var(--cx-red)'],
            ['Critical', $stats['critical'], 'var(--cx-red)'],
        ] as [$label, $value, $col])
            <div class="cx-stat" style="border-left-color:{{ $col }}">
                <div class="cx-stat__label">{{ $label }}</div>
                <div class="cx-stat__value" style="color:{{ $col }}">{{ $value }}</div>
            </div>
        @endforeach
    </section>

    {{-- Kanban --}}
    <div class="cx-kanban" data-kanban style="overflow-x:auto">
        @foreach ($columns as $status)
            @php $items = $byStatus->get($status, collect()); @endphp
            <div class="cx-col" data-status="{{ $status }}">
                <div class="cx-col__head">
                    <span>{{ $status }}</span>
                    <span class="cx-col__count" data-col-count>{{ $items->count() }}</span>
                </div>
                <div data-col-body>
                    @foreach ($items as $op)
                        @php
                            $threat = strtolower($op->threat ?? 'low');
                            $overdue = $op->deadline && $op->deadline->lt($now) && ! in_array($op->status, ['Done', 'Failed']);
                        @endphp
                        <article class="cx-mission cx-mission--{{ $threat }}" data-op="{{ $op->id }}">
                            <div style="display:flex;justify-content:space-between;align-items:flex-start;gap:.5rem">
                                <span class="cx-mission__name">{{ $op->name }}</span>
                                <span class="cx-badge cx-badge--{{ $threat }}" style="font-size:.6rem">{{ strtoupper($op->threat ?? 'LOW') }}</span>
                            </div>
                            @if ($op->objective)
                                <p style="color:var(--cx-text-muted);font-size:.85rem;margin:.4rem 0">{{ \Illuminate\Support\Str::limit($op->objective, 90) }}</p>
                            @endif
                            @if (is_array($op->roles) && count($op->roles))
                                <div style="display:flex;gap:.3rem;flex-wrap:wrap;margin:.4rem 0">
                                    @foreach ($op->roles as $r)
                                        <span class="cx-chip" style="padding:.2rem .45rem;font-size:.62rem;font-family:'Share Tech Mono',monospace">{{ $r }}</span>
                                    @endforeach
                                </div>
                            @endif
                            <div style="display:flex;justify-content:space-between;align-items:center;margin-top:.5rem">
                                <span class="cx-mission__meta {{ $overdue ? 'cx-mission__overdue' : '' }}"
                                      @if ($op->deadline) data-deadline="{{ $op->deadline->toIso8601String() }}" @endif>
                                    @if ($op->deadline)
                                        {{ $overdue ? '⚠ ' : '⏱ ' }}<span data-countdown>{{ $op->deadline->format('M d, H:i') }}</span>
                                    @else
                                        ⏱ no deadline
                                    @endif
                                </span>
                                <button type="button" class="cx-btn cx-btn--danger" style="padding:.2rem .5rem;font-size:.62rem"
                                        data-del-op data-id="{{ $op->id }}">✕</button>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        @endforeach
    </div>

    {{-- New operation modal --}}
    <div class="cx-modal__overlay" id="op-modal" style="display:none">
        <form class="cx-panel cx-modal" method="POST" action="{{ route('ops-board.store') }}">
            @csrf
            <h2 style="color:var(--cx-cyan);margin-bottom:1rem">// DEPLOY OPERATION</h2>
            <div style="margin-bottom:.75rem">
                <label class="cx-label" for="op_name">Mission Name</label>
                <input id="op_name" name="name" class="cx-input" required>
            </div>
            <div style="margin-bottom:.75rem">
                <label class="cx-label" for="op_obj">Objective</label>
                <textarea id="op_obj" name="objective" class="cx-input" rows="2"></textarea>
            </div>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:.75rem;margin-bottom:.75rem">
                <div>
                    <label class="cx-label" for="op_threat">Threat</label>
                    <select id="op_threat" name="threat" class="cx-input">
                        <option>Low</option><option>Medium</option><option>Critical</option>
                    </select>
                </div>
                <div>
                    <label class="cx-label" for="op_status">Status</label>
                    <select id="op_status" name="status" class="cx-input">
                        <option>To Do</option><option>In Progress</option><option>Done</option><option>Failed</option>
                    </select>
                </div>
            </div>
            <div style="margin-bottom:.75rem">
                <label class="cx-label" for="op_deadline">Deadline</label>
                <input id="op_deadline" name="deadline" type="datetime-local" class="cx-input">
            </div>
            <div style="margin-bottom:1rem">
                <label class="cx-label" for="op_roles">Roles (comma-separated)</label>
                <input id="op_roles" name="roles" class="cx-input" placeholder="hacker, scout, fixer">
            </div>
            <div style="display:flex;gap:.75rem;justify-content:flex-end">
                <button type="button" class="cx-btn cx-btn--ghost" data-close-op>Cancel</button>
                <button type="submit" class="cx-btn cx-btn--primary">Deploy</button>
            </div>
        </form>
    </div>
@endsection

@push('scripts')
<script>
(function () {
    const csrf = document.querySelector('meta[name=csrf-token]').content;

    // Modal
    const modal = document.getElementById('op-modal');
    document.querySelector('[data-open-op-modal]').addEventListener('click', () => (modal.style.display = 'flex'));
    document.querySelector('[data-close-op]').addEventListener('click', () => (modal.style.display = 'none'));
    modal.addEventListener('click', (e) => { if (e.target === modal) modal.style.display = 'none'; });

    // Pointer-based drag & drop (reliable across mouse + touch; native HTML5
    // DnD is flaky). Uses pointer capture + a floating ghost + elementFromPoint.
    let drag = null;
    const THRESHOLD = 4;

    document.querySelectorAll('.cx-mission').forEach((card) => {
        card.addEventListener('pointerdown', (e) => {
            if (e.button !== 0 && e.pointerType === 'mouse') return;
            if (e.target.closest('[data-del-op]')) return;   // let delete work
            const rect = card.getBoundingClientRect();
            drag = {
                card, started: false, ghost: null,
                startX: e.clientX, startY: e.clientY,
                dx: e.clientX - rect.left, dy: e.clientY - rect.top,
                w: rect.width, pid: e.pointerId,
            };
            card.setPointerCapture(e.pointerId);
        });

        card.addEventListener('pointermove', (e) => {
            if (!drag || drag.card !== card) return;
            if (!drag.started) {
                if (Math.hypot(e.clientX - drag.startX, e.clientY - drag.startY) < THRESHOLD) return;
                drag.started = true;
                const g = card.cloneNode(true);
                g.classList.add('cx-mission--ghost');
                Object.assign(g.style, {
                    position: 'fixed', width: drag.w + 'px', margin: 0,
                    pointerEvents: 'none', zIndex: 999, opacity: '0.95',
                    transform: 'rotate(1.5deg) scale(1.03)',
                });
                document.body.appendChild(g);
                drag.ghost = g;
                card.classList.add('is-dragging');
            }
            drag.ghost.style.left = (e.clientX - drag.dx) + 'px';
            drag.ghost.style.top = (e.clientY - drag.dy) + 'px';
            drag.ghost.style.display = 'none';
            const under = document.elementFromPoint(e.clientX, e.clientY);
            drag.ghost.style.display = '';
            const col = under && under.closest('.cx-col');
            document.querySelectorAll('.cx-col').forEach((c) => c.classList.toggle('is-drop', c === col));
        });

        const finish = async (e) => {
            if (!drag || drag.card !== card) return;
            const wasDragging = drag.started;
            let col = null;
            if (wasDragging) {
                drag.ghost.style.display = 'none';
                const under = document.elementFromPoint(e.clientX, e.clientY);
                col = under && under.closest('.cx-col');
            }
            cleanup();
            if (wasDragging && col && col.dataset.status && card.closest('.cx-col') !== col) {
                await moveTo(card, col);
            }
        };
        card.addEventListener('pointerup', finish);
        card.addEventListener('pointercancel', () => cleanup());
    });

    function cleanup() {
        if (!drag) return;
        if (drag.ghost) drag.ghost.remove();
        drag.card.classList.remove('is-dragging');
        document.querySelectorAll('.cx-col').forEach((c) => c.classList.remove('is-drop'));
        drag = null;
    }

    async function moveTo(card, col) {
        const id = card.dataset.op;
        const status = col.dataset.status;
        try {
            const res = await fetch(`{{ url('ops-board') }}/${id}/update-status`, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrf, 'X-Requested-With': 'XMLHttpRequest' },
                body: JSON.stringify({ status }),
            }).then((r) => r.json());
            if (!res.success) throw new Error();
            col.querySelector('[data-col-body]').appendChild(card);
            recount();
            window.cxToast(`Moved to ${status}`, 'success');
        } catch (err) {
            window.cxToast('Status update failed', 'error');
        }
    }

    // Delete
    document.querySelectorAll('[data-del-op]').forEach((btn) => {
        btn.addEventListener('click', async () => {
            if (!confirm('Abort this mission?')) return;
            try {
                const res = await fetch(`{{ url('ops-board') }}/${btn.dataset.id}`, {
                    method: 'DELETE',
                    headers: { 'X-CSRF-TOKEN': csrf, 'X-Requested-With': 'XMLHttpRequest' },
                }).then((r) => r.json());
                if (!res.success) throw new Error();
                btn.closest('.cx-mission').remove();
                recount();
                window.cxToast('Mission aborted', 'info');
            } catch (err) { window.cxToast('Delete failed', 'error'); }
        });
    });

    function recount() {
        document.querySelectorAll('.cx-col').forEach((col) => {
            col.querySelector('[data-col-count]').textContent = col.querySelectorAll('.cx-mission').length;
        });
    }

    // Live deadline countdowns
    function fmtCountdown(target) {
        const diff = target - Date.now();
        const abs = Math.abs(diff);
        const d = Math.floor(abs / 86400000);
        const h = Math.floor((abs % 86400000) / 3600000);
        const m = Math.floor((abs % 3600000) / 60000);
        const parts = d ? `${d}d ${h}h` : (h ? `${h}h ${m}m` : `${m}m`);
        return diff < 0 ? `⚠ OVERDUE ${parts}` : `⏱ in ${parts}`;
    }
    function tickCountdowns() {
        document.querySelectorAll('[data-deadline]').forEach((el) => {
            const t = new Date(el.dataset.deadline).getTime();
            const cd = el.querySelector('[data-countdown]');
            if (cd) cd.textContent = fmtCountdown(t).replace(/^[⚠⏱]\s/, '');
            el.classList.toggle('cx-mission__overdue', t < Date.now());
        });
    }
    tickCountdowns();
    setInterval(tickCountdowns, 30000);
})();
</script>
@endpush
