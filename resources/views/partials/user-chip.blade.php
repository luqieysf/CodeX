@php
    // $currentUser is shared with every view by CurrentUserComposer (Task 4).
    // Guard for null so the layout renders before/without authentication.
    $cu = $currentUser ?? null;
    $crew = $cu?->crewMember;
    $role = $crew?->role;
    $team = $crew?->team;
    $accessLevel = $cu?->access_level ?? null;
@endphp

@if ($cu)
    <div class="cx-chip" title="Authenticated operative">
        <div style="display:flex;flex-direction:column;line-height:1.15">
            <span style="font-family:'Orbitron',sans-serif;font-size:.8rem;color:var(--cx-text)">
                {{ $cu->cyber_nickname }}
            </span>
            <span style="font-family:'Share Tech Mono',monospace;font-size:.62rem;color:var(--cx-text-muted);letter-spacing:.1em">
                {{ $team ? $team->name.' ['.$team->tag.']' : 'NO TEAM' }}@if($accessLevel) · {{ $accessLevel }}@endif
            </span>
        </div>
        @if ($role)
            <span class="cx-badge cx-badge--{{ strtolower($role) }}">{{ strtoupper($role) }}</span>
        @endif
        <a href="{{ route('logout') }}" class="cx-btn cx-btn--ghost" style="padding:.4rem .7rem;font-size:.7rem">EXIT</a>
    </div>
@else
    <a href="{{ route('home') }}" class="cx-btn cx-btn--primary" style="padding:.5rem 1rem;font-size:.75rem">
        AUTHENTICATE
    </a>
@endif
