@extends('layouts.codex')

@section('title', 'CodeX // Operative Terminal')

@php
    $crew = $user->crewMember;
    $team = $crew?->team;
    $role = $crew?->role ?? 'unassigned';
    $skills = is_array($crew?->skills) ? $crew->skills : [];
    $memberCount = $team ? $team->members()->count() : 0;

    // Module launch cards. Team appears once its route exists (Phase 5).
    $modules = [
        ['OPS BOARD',  'Mission board — objectives, threats, deadlines.',      'ops-board',        '⬡', 'var(--cx-cyan)'],
        ['IDEA FORGE', 'Pitch ideas, vote, crown the winner.',                 'idea-forge.index', '✦', 'var(--cx-amber)'],
        ['DATA VAULT', 'Encrypted files, versions, live comments.',            'datavault.index',  '▤', 'var(--cx-green)'],
        ['GAMES',      'Memory, Skribbl, Codenames — break the tension.',      'game.center',      '◉', 'var(--cx-magenta)'],
    ];
    if (Route::has('team.index')) {
        $modules[] = ['TEAM', 'Roster, roles, and the activity feed.', 'team.index', '⬢', 'var(--cx-purple)'];
    }
@endphp

@section('content')
    {{-- Hero --}}
    <section class="cx-panel" style="margin-bottom:1.5rem;display:grid;grid-template-columns:1.4fr 1fr;gap:1.5rem">
        <div>
            <p class="cx-heading-kicker" style="color:var(--cx-green)">&gt; CONNECTION ESTABLISHED</p>
            <h1 style="font-size:2.2rem;margin:.5rem 0 1rem">
                WELCOME BACK, <span style="color:var(--cx-cyan)">{{ strtoupper($user->cyber_nickname) }}</span>
            </h1>
            <div class="cx-terminal">
                &gt; ACCESS LEVEL: <span style="color:var(--cx-cyan)">{{ strtoupper($accessLevel) }}</span><br>
                &gt; DESIGNATION: <span style="color:var(--cx-text)">{{ $user->real_name }}</span><br>
                &gt; NEURAL INTERFACE: <span style="color:var(--cx-green)">SYNCHRONIZED</span><br>
                &gt; SYSTEM TIME: <span id="cx-clock" style="color:var(--cx-cyan)">{{ now()->format('H:i:s') }}</span>
            </div>
        </div>
        <div style="display:flex;flex-direction:column;gap:.9rem;justify-content:center">
            @foreach ([['MISSION READY', 100, 'var(--cx-green)'], ['SYNC RATE', 96, 'var(--cx-cyan)'], ['NEURAL LINK', 92, 'var(--cx-magenta)']] as [$label, $pct, $col])
                <div>
                    <div style="display:flex;justify-content:space-between;font-family:'Share Tech Mono',monospace;font-size:.68rem;margin-bottom:.3rem;color:var(--cx-text-muted)">
                        <span>{{ $label }}</span><span style="color:{{ $col }}">{{ $pct }}%</span>
                    </div>
                    <div class="cx-meter"><div class="cx-meter__fill" style="width:{{ $pct }}%;background:linear-gradient(90deg,{{ $col }},transparent)"></div></div>
                </div>
            @endforeach
        </div>
    </section>

    {{-- Identity strip --}}
    <section style="display:grid;grid-template-columns:repeat(auto-fit,minmax(160px,1fr));gap:1rem;margin-bottom:1.5rem">
        <div class="cx-stat">
            <div class="cx-stat__label">Operative</div>
            <div class="cx-stat__value" style="font-size:1.1rem">{{ $user->cyber_nickname }}</div>
        </div>
        <div class="cx-stat">
            <div class="cx-stat__label">Role</div>
            <div class="cx-stat__value" style="font-size:1.1rem">
                <span class="cx-badge cx-badge--{{ strtolower($role) }}">{{ strtoupper($role) }}</span>
            </div>
        </div>
        <div class="cx-stat">
            <div class="cx-stat__label">Team</div>
            <div class="cx-stat__value" style="font-size:1.1rem">{{ $team ? $team->name : '—' }}</div>
        </div>
        <div class="cx-stat">
            <div class="cx-stat__label">Squad Size</div>
            <div class="cx-stat__value">{{ $memberCount }}</div>
        </div>
    </section>

    {{-- Modules --}}
    <section style="margin-bottom:1.5rem">
        <div style="display:flex;align-items:baseline;justify-content:space-between;margin-bottom:1rem">
            <h2 style="font-size:1.15rem;color:var(--cx-cyan)">// CORE MODULES</h2>
            <span class="cx-heading-kicker" style="opacity:.6">SELECT OPERATIONAL MODULE</span>
        </div>
        <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(240px,1fr));gap:1rem">
            @foreach ($modules as [$title, $desc, $routeName, $glyph, $accent])
                <a href="{{ Route::has($routeName) ? route($routeName) : '#' }}" class="cx-module" style="--cx-accent:{{ $accent }}">
                    <span class="cx-module__glyph">{{ $glyph }}</span>
                    <span class="cx-module__title">{{ $title }}</span>
                    <span class="cx-module__desc">{{ $desc }}</span>
                    <span class="cx-module__go">Enter <span aria-hidden="true">→</span></span>
                </a>
            @endforeach
        </div>
    </section>

    {{-- Team + Activity --}}
    <section style="display:grid;grid-template-columns:1fr 1fr;gap:1rem">
        <div class="cx-panel cx-panel--green">
            <h2 style="font-size:1.05rem;color:var(--cx-green);margin-bottom:1rem">// SQUAD PROFILE</h2>
            @if ($team)
                <div style="display:flex;align-items:center;gap:.6rem;margin-bottom:.75rem">
                    <span style="font-family:'Orbitron',sans-serif;font-size:1.1rem">{{ $team->name }}</span>
                    <span class="cx-badge cx-badge--strategist">{{ $team->tag }}</span>
                </div>
                @if ($team->motto)
                    <p style="color:var(--cx-text-muted);font-style:italic;margin-bottom:1rem">“{{ $team->motto }}”</p>
                @endif
            @endif
            <div class="cx-stat__label" style="margin-bottom:.5rem">Skill Loadout</div>
            <div style="display:flex;gap:.4rem;flex-wrap:wrap">
                @forelse ($skills as $skill)
                    <span class="cx-chip" style="padding:.3rem .6rem;font-size:.75rem;font-family:'Share Tech Mono',monospace">{{ $skill }}</span>
                @empty
                    <span style="color:var(--cx-text-muted)">No skills registered.</span>
                @endforelse
            </div>
        </div>

        <div class="cx-panel">
            <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:1rem">
                <h2 style="font-size:1.05rem;color:var(--cx-cyan)">// ACTIVITY FEED</h2>
                @if (Route::has('team.index'))
                    <a href="{{ route('team.index') }}" class="cx-heading-kicker" style="opacity:.7">VIEW ALL →</a>
                @endif
            </div>
            @include('partials.activity-feed', ['activities' => $activities ?? collect()])
        </div>
    </section>
@endsection

@push('scripts')
<script>
    (function () {
        var clock = document.getElementById('cx-clock');
        if (!clock) return;
        setInterval(function () {
            clock.textContent = new Date().toTimeString().slice(0, 8);
        }, 1000);
    })();
</script>
@endpush
