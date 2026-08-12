@extends('layouts.codex')

@section('title', 'CodeX // Idea Forge')

@php
    $votingActive = (bool) $workspace->voting_active;
    $maxVotes = max(1, (int) $ideas->max('votes'));
    $handle = $currentUser->cyber_nickname ?? 'operative';
@endphp

@section('content')
    <header style="margin-bottom:1.5rem">
        <p class="cx-heading-kicker" style="color:var(--cx-amber)">// COLLECTIVE INTELLIGENCE</p>
        <div style="display:flex;align-items:center;gap:1rem;flex-wrap:wrap">
            <h1 style="font-size:2.2rem">IDEA FORGE</h1>
            @if ($votingActive)
                <span class="cx-badge cx-badge--low">● VOTING ACTIVE</span>
            @else
                <span class="cx-badge cx-badge--high">● VOTING CLOSED</span>
            @endif
        </div>
        <p style="color:var(--cx-text-muted)">{{ $workspace->name }} — pitch, vote, and crown the strongest signal.</p>
    </header>

    @if ($winner)
        <div class="cx-panel" style="margin-bottom:1.5rem;border-color:var(--cx-amber)">
            <div class="cx-heading-kicker" style="color:var(--cx-amber)">🏆 WINNING DIRECTIVE</div>
            <h2 style="font-size:1.4rem;margin:.4rem 0;color:var(--cx-amber)">{{ $winner->title }}</h2>
            <p style="color:var(--cx-text-muted)">{{ $winner->description }}</p>
            <p style="font-family:'Share Tech Mono',monospace;font-size:.72rem;margin-top:.5rem">
                {{ $winner->votes }} VOTES · PROPOSED BY {{ strtoupper($winner->user_name) }}
            </p>
        </div>
    @elseif ($tiedIdeas->count() > 1)
        <div class="cx-panel cx-panel--magenta" style="margin-bottom:1.5rem">
            <div class="cx-heading-kicker" style="color:var(--cx-magenta)">⚠ STALEMATE</div>
            <p style="margin-top:.4rem">Voting ended in a {{ $tiedIdeas->count() }}-way tie. No clear directive.</p>
        </div>
    @endif

    <div style="display:grid;grid-template-columns:340px 1fr;gap:1.5rem;align-items:start">
        {{-- Sidebar: submit + controls --}}
        <aside style="display:flex;flex-direction:column;gap:1rem;position:sticky;top:5rem">
            @if ($votingActive)
                <form method="POST" action="{{ route('idea-forge.submit') }}" class="cx-panel">
                    @csrf
                    <h2 style="font-size:1rem;color:var(--cx-cyan);margin-bottom:1rem">// FORGE NEW IDEA</h2>
                    <input type="hidden" name="user_name" value="{{ $handle }}">
                    <div style="margin-bottom:.85rem">
                        <label class="cx-label" for="idea_title">Title</label>
                        <input id="idea_title" name="title" class="cx-input" maxlength="100"
                               value="{{ old('title') }}" placeholder="short, sharp name" required>
                        @error('title')<p class="cx-field-error">{{ $message }}</p>@enderror
                    </div>
                    <div style="margin-bottom:1rem">
                        <label class="cx-label" for="idea_desc">Description</label>
                        <textarea id="idea_desc" name="description" class="cx-input" rows="4" maxlength="500"
                                  placeholder="what's the play? (min 10 chars)" required>{{ old('description') }}</textarea>
                        @error('description')<p class="cx-field-error">{{ $message }}</p>@enderror
                    </div>
                    <button type="submit" class="cx-btn cx-btn--primary" style="width:100%">Transmit Idea</button>
                    <p style="font-family:'Share Tech Mono',monospace;font-size:.66rem;color:var(--cx-text-muted);margin-top:.6rem">
                        SIGNED AS: {{ strtoupper($handle) }}
                    </p>
                </form>
            @else
                <div class="cx-panel"><div class="cx-empty">Voting is closed. The directive is locked.</div></div>
            @endif

            <div class="cx-panel">
                <h2 style="font-size:.95rem;color:var(--cx-text-muted);margin-bottom:.85rem">// SESSION CONTROL</h2>
                @if ($votingActive)
                    <form method="POST" action="{{ route('idea-forge.end-voting') }}" style="margin-bottom:.6rem"
                          onsubmit="return confirm('End voting and lock in the winner?')">
                        @csrf
                        <button type="submit" class="cx-btn" style="width:100%">Tally &amp; End Voting</button>
                    </form>
                @else
                    <form method="POST" action="{{ route('idea-forge.reopen-voting') }}" style="margin-bottom:.6rem">
                        @csrf
                        <button type="submit" class="cx-btn cx-btn--primary" style="width:100%">↻ Reopen Voting</button>
                    </form>
                @endif
                <form method="POST" action="{{ route('idea-forge.reset-voting') }}"
                      onsubmit="return confirm('Reset wipes ALL ideas and starts fresh. Continue?')">
                    @csrf
                    <button type="submit" class="cx-btn cx-btn--danger" style="width:100%">Reset Session</button>
                </form>
            </div>
        </aside>

        {{-- Ideas grid --}}
        <section>
            <div style="display:flex;align-items:baseline;justify-content:space-between;margin-bottom:1rem">
                <h2 style="font-size:1.1rem;color:var(--cx-cyan)">// IDEAS ({{ $ideas->count() }})</h2>
                <span class="cx-heading-kicker" style="opacity:.6">RANKED BY VOTES</span>
            </div>

            @forelse ($ideas as $idea)
                @php $voted = (bool) session('voted_idea_'.$idea->id, false); @endphp
                <article class="cx-panel {{ $idea->is_winner ? '' : '' }}" data-idea="{{ $idea->id }}"
                         style="margin-bottom:1rem;{{ $idea->is_winner ? 'border-color:var(--cx-amber)' : '' }}">
                    <div style="display:flex;gap:1rem;align-items:flex-start">
                        {{-- Vote control --}}
                        <div style="text-align:center;min-width:64px">
                            <button type="button" class="cx-vote {{ $voted ? 'is-voted' : '' }}"
                                    data-vote-btn data-id="{{ $idea->id }}" {{ $votingActive ? '' : 'disabled' }}
                                    aria-label="Toggle vote">▲</button>
                            <div class="cx-vote__count" data-count>{{ $idea->votes }}</div>
                            <div style="font-family:'Share Tech Mono',monospace;font-size:.58rem;color:var(--cx-text-muted)">VOTES</div>
                        </div>
                        {{-- Body --}}
                        <div style="flex:1">
                            <div style="display:flex;align-items:center;gap:.6rem;flex-wrap:wrap">
                                <h3 style="font-size:1.15rem">{{ $idea->title }}</h3>
                                @if ($idea->is_winner)<span class="cx-badge cx-badge--leader">WINNER</span>@endif
                                @if ($idea->is_tied)<span class="cx-badge cx-badge--high">TIED</span>@endif
                            </div>
                            <p style="color:var(--cx-text-muted);margin:.4rem 0 .75rem">{{ $idea->description }}</p>
                            <div class="cx-meter" style="margin-bottom:.6rem">
                                <div class="cx-meter__fill" style="width:{{ round($idea->votes / $maxVotes * 100) }}%"></div>
                            </div>
                            <div style="display:flex;align-items:center;justify-content:space-between;gap:.5rem;flex-wrap:wrap">
                                <span style="font-family:'Share Tech Mono',monospace;font-size:.68rem;color:var(--cx-text-muted)">
                                    ▸ {{ strtoupper($idea->user_name) }} · {{ $idea->created_at->diffForHumans() }}
                                </span>
                                @if ($votingActive)
                                    <span style="display:flex;gap:.4rem">
                                        <button type="button" class="cx-btn cx-btn--ghost" style="padding:.35rem .7rem;font-size:.7rem"
                                                data-edit data-id="{{ $idea->id }}"
                                                data-title="{{ e($idea->title) }}" data-desc="{{ e($idea->description) }}">Edit</button>
                                        <button type="button" class="cx-btn cx-btn--danger" style="padding:.35rem .7rem;font-size:.7rem"
                                                data-delete data-id="{{ $idea->id }}">Delete</button>
                                    </span>
                                @endif
                            </div>
                        </div>
                    </div>
                </article>
            @empty
                <div class="cx-empty">&gt; No ideas transmitted yet. Be the first signal.</div>
            @endforelse
        </section>
    </div>

    {{-- Edit modal --}}
    <div class="cx-modal__overlay" id="edit-modal" style="display:none">
        <form class="cx-panel cx-modal" id="edit-form">
            <h2 style="color:var(--cx-cyan);margin-bottom:1rem">// EDIT IDEA</h2>
            <input type="hidden" name="user_name" value="{{ $handle }}">
            <div style="margin-bottom:.85rem">
                <label class="cx-label" for="edit_title">Title</label>
                <input id="edit_title" name="title" class="cx-input" maxlength="100" required>
            </div>
            <div style="margin-bottom:1rem">
                <label class="cx-label" for="edit_desc">Description</label>
                <textarea id="edit_desc" name="description" class="cx-input" rows="4" maxlength="500" required></textarea>
            </div>
            <div style="display:flex;gap:.75rem;justify-content:flex-end">
                <button type="button" class="cx-btn cx-btn--ghost" data-close-edit>Cancel</button>
                <button type="submit" class="cx-btn cx-btn--primary">Save</button>
            </div>
        </form>
    </div>
@endsection

@push('scripts')
<script>
(function () {
    const csrf = document.querySelector('meta[name=csrf-token]').content;
    const json = (r) => r.json();

    // Voting
    document.querySelectorAll('[data-vote-btn]').forEach((btn) => {
        btn.addEventListener('click', async () => {
            const id = btn.dataset.id;
            btn.disabled = true;
            try {
                const data = await fetch(`{{ url('idea-forge/vote') }}/${id}`, {
                    method: 'POST',
                    headers: { 'X-CSRF-TOKEN': csrf, 'X-Requested-With': 'XMLHttpRequest' },
                }).then(json);
                if (data.error) { window.cxToast(data.error, 'error'); return; }
                const card = btn.closest('[data-idea]');
                card.querySelector('[data-count]').textContent = data.votes;
                btn.classList.toggle('is-voted', data.hasVoted);
                window.cxToast(data.hasVoted ? 'Vote registered' : 'Vote withdrawn', data.hasVoted ? 'success' : 'info');
            } catch (e) {
                window.cxToast('Vote failed — retry', 'error');
            } finally {
                btn.disabled = false;
            }
        });
    });

    // Edit modal
    const modal = document.getElementById('edit-modal');
    const form = document.getElementById('edit-form');
    let editingId = null;
    document.querySelectorAll('[data-edit]').forEach((btn) => {
        btn.addEventListener('click', () => {
            editingId = btn.dataset.id;
            form.querySelector('#edit_title').value = btn.dataset.title;
            form.querySelector('#edit_desc').value = btn.dataset.desc;
            modal.style.display = 'flex';
        });
    });
    document.querySelector('[data-close-edit]').addEventListener('click', () => (modal.style.display = 'none'));
    modal.addEventListener('click', (e) => { if (e.target === modal) modal.style.display = 'none'; });
    form.addEventListener('submit', async (e) => {
        e.preventDefault();
        const body = new FormData(form);
        try {
            const data = await fetch(`{{ url('idea-forge/edit') }}/${editingId}`, {
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': csrf, 'X-Requested-With': 'XMLHttpRequest' },
                body,
            }).then(json);
            if (data.error) { window.cxToast(data.error, 'error'); return; }
            window.cxToast('Idea updated', 'success');
            setTimeout(() => location.reload(), 600);
        } catch (e) { window.cxToast('Update failed', 'error'); }
    });

    // Delete
    document.querySelectorAll('[data-delete]').forEach((btn) => {
        btn.addEventListener('click', async () => {
            if (!confirm('Delete this idea?')) return;
            try {
                const data = await fetch(`{{ url('idea-forge/delete') }}/${btn.dataset.id}`, {
                    method: 'DELETE',
                    headers: { 'X-CSRF-TOKEN': csrf, 'X-Requested-With': 'XMLHttpRequest' },
                }).then(json);
                if (data.error) { window.cxToast(data.error, 'error'); return; }
                btn.closest('[data-idea]').remove();
                window.cxToast('Idea deleted', 'info');
            } catch (e) { window.cxToast('Delete failed', 'error'); }
        });
    });
})();
</script>
@endpush
