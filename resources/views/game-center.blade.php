@extends('layouts.codex')

@section('title', 'CodeX // Game Center')

@php
    $games = [
        ['memory',    'MEMORY MATRIX', '🧠', 'Match neural fragments before the clock burns out.', 'games.memory',    'var(--cx-cyan)'],
        ['skribbl',   'NEURAL DRAW',   '🎨', 'Sketch and guess — decode the crew’s doodles.',       'games.skribbl',   'var(--cx-magenta)'],
        ['codenames', 'CODE BREAKER',  '🔑', 'Crack the grid of covert code words.',                'games.codenames', 'var(--cx-green)'],
    ];
@endphp

@section('content')
    <header style="text-align:center;margin-bottom:2rem">
        <p class="cx-heading-kicker" style="color:var(--cx-magenta)">// NEURAL HUB · DOWNTIME PROTOCOL</p>
        <h1 style="font-size:2.6rem;margin-top:.4rem">
            <span class="cx-glitch" data-text="GAME CENTER" style="color:var(--cx-cyan)">GAME CENTER</span>
        </h1>
        <p style="color:var(--cx-text-muted)">Break the tension. Climb the leaderboards.</p>
    </header>

    <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(300px,1fr));gap:1.5rem">
        @foreach ($games as [$key, $title, $glyph, $desc, $route, $accent])
            <div class="cx-panel" style="--cx-accent:{{ $accent }};border-color:color-mix(in srgb, {{ $accent }} 35%, transparent)">
                <div style="display:flex;align-items:center;gap:.75rem;margin-bottom:.5rem">
                    <span style="font-size:2rem">{{ $glyph }}</span>
                    <h2 style="font-size:1.2rem;color:{{ $accent }}">{{ $title }}</h2>
                </div>
                <p style="color:var(--cx-text-muted);font-size:.9rem;min-height:2.6em">{{ $desc }}</p>

                <a href="{{ route($route) }}" class="cx-btn cx-btn--primary" style="width:100%;margin:.75rem 0 1rem">▶ Activate Link</a>

                <div class="cx-stat__label" style="margin-bottom:.5rem">◈ Top Operatives</div>
                <ol style="list-style:none;display:flex;flex-direction:column;gap:.35rem">
                    @forelse ($leaderboards[$key] as $i => $row)
                        <li style="display:flex;justify-content:space-between;font-family:'Share Tech Mono',monospace;font-size:.78rem">
                            <span><span style="color:{{ $accent }}">{{ $i + 1 }}.</span> {{ $row['handle'] }}</span>
                            <span style="color:var(--cx-text)">{{ $row['score'] }}</span>
                        </li>
                    @empty
                        <li style="font-family:'Share Tech Mono',monospace;font-size:.72rem;color:var(--cx-text-muted)">No scores logged yet.</li>
                    @endforelse
                </ol>
            </div>
        @endforeach
    </div>
@endsection
