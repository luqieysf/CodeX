@extends('layouts.codex')

@section('title', 'CodeX // Team')

@section('content')
    <header style="margin-bottom:1.5rem">
        <p class="cx-heading-kicker" style="color:var(--cx-purple)">// CREW ROSTER</p>
        <div style="display:flex;align-items:center;gap:1rem;flex-wrap:wrap">
            <h1 style="font-size:2.2rem">{{ $team->name }}</h1>
            <span class="cx-badge cx-badge--strategist">{{ $team->tag }}</span>
            <span class="cx-badge cx-badge--low">{{ $members->count() }} OPERATIVES</span>
        </div>
        @if ($team->motto)
            <p style="color:var(--cx-text-muted);font-style:italic;margin-top:.3rem">“{{ $team->motto }}”</p>
        @endif
    </header>

    <div style="display:grid;grid-template-columns:1.3fr 1fr;gap:1.5rem;align-items:start">
        {{-- Roster --}}
        <section>
            <h2 style="font-size:1.1rem;color:var(--cx-cyan);margin-bottom:1rem">// OPERATIVES</h2>
            <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(260px,1fr));gap:1rem">
                @foreach ($members as $member)
                    @php
                        $role = strtolower($member->role);
                        $online = $member->isOnline();
                        $skills = is_array($member->skills) ? $member->skills : [];
                    @endphp
                    <article class="cx-panel" style="display:flex;flex-direction:column;gap:.6rem">
                        <div style="display:flex;align-items:center;justify-content:space-between;gap:.5rem">
                            <div style="display:flex;align-items:center;gap:.5rem">
                                <span title="{{ $online ? 'online' : 'offline' }}"
                                      style="width:9px;height:9px;border-radius:50%;background:{{ $online ? 'var(--cx-green)' : 'var(--cx-text-muted)' }};box-shadow:{{ $online ? '0 0 8px var(--cx-green)' : 'none' }}"></span>
                                <span style="font-family:'Orbitron',sans-serif;font-size:1rem">{{ optional($member->user)->cyber_nickname ?? '—' }}</span>
                            </div>
                            <span class="cx-badge cx-badge--{{ $role }}">{{ strtoupper($member->role) }}</span>
                        </div>
                        @if (optional($member->user)->real_name)
                            <div style="font-family:'Share Tech Mono',monospace;font-size:.66rem;color:var(--cx-text-muted)">{{ $member->user->real_name }}</div>
                        @endif
                        <div style="display:flex;gap:.35rem;flex-wrap:wrap">
                            @forelse ($skills as $skill)
                                <span class="cx-chip" style="padding:.2rem .5rem;font-size:.64rem;font-family:'Share Tech Mono',monospace">{{ $skill }}</span>
                            @empty
                                <span style="color:var(--cx-text-muted);font-size:.75rem">No skills registered</span>
                            @endforelse
                        </div>
                        <div style="font-family:'Share Tech Mono',monospace;font-size:.6rem;color:var(--cx-text-muted);margin-top:auto">
                            ENLISTED {{ optional($member->joined_at)->format('Y-m-d') ?? '—' }}
                            @if ($member->last_seen_at) · SEEN {{ $member->last_seen_at->diffForHumans() }} @endif
                        </div>
                    </article>
                @endforeach
            </div>
        </section>

        {{-- Activity feed --}}
        <aside class="cx-panel" style="position:sticky;top:5rem">
            <h2 style="font-size:1.05rem;color:var(--cx-cyan);margin-bottom:1rem">// ACTIVITY FEED</h2>
            @include('partials.activity-feed', ['activities' => $activities])
        </aside>
    </div>
@endsection
