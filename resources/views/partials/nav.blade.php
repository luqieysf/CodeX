@php
    // Nav items: [label, route-name, active-pattern]. Team appears once its
    // route exists (Phase 5) — guarded so Phase 1 doesn't 404.
    $items = [
        ['DASHBOARD',  'dashboard',        'dashboard'],
        ['IDEA FORGE', 'idea-forge.index', 'idea-forge.*'],
        ['OPS BOARD',  'ops-board',        'ops-board*'],
        ['DATA VAULT', 'datavault.index',  'datavault.*'],
        ['GAMES',      'game.center',      'game.center'],
    ];
    if (Route::has('team.index')) {
        $items[] = ['TEAM', 'team.index', 'team.*'];
    }
@endphp
<nav class="cx-nav">
    <a href="{{ Route::has('dashboard') ? route('dashboard') : url('/') }}"
       class="cx-nav__brand cx-glitch" data-text="CODEX">CODEX</a>

    @if (! empty($currentUser) && $currentUser->crewMember)
        <button type="button" class="cx-nav__toggle" data-cx-nav-toggle
                aria-label="Toggle navigation" aria-expanded="false">≡</button>

        <div class="cx-nav__links" data-cx-nav-links>
            @foreach ($items as [$label, $routeName, $pattern])
                @if (Route::has($routeName))
                    <a href="{{ route($routeName) }}"
                       class="cx-nav__link {{ request()->routeIs($pattern) ? 'is-active' : '' }}">
                        {{ $label }}
                    </a>
                @endif
            @endforeach
        </div>

        <button type="button" class="cx-iconbtn" data-cx-cmdk title="Command palette (Ctrl/⌘ K)" aria-label="Command palette">⌘K</button>
        <button type="button" class="cx-iconbtn" data-cx-mute title="Toggle sound" aria-label="Toggle sound">🔊</button>
        @include('partials.user-chip')
    @else
        <span style="flex:1"></span>
        <span class="cx-heading-kicker" style="opacity:.7">// SECURE TERMINAL</span>
    @endif
</nav>
