@props(['title'])
@php
    $me = auth()->user();
    $inTeam = (bool) $me?->team_id;
    $menu = [['home', 'Home', 'house'], ['missions', 'Missions', 'list-checks'], ['ideas', 'Ideas', 'lightbulb'], ['files', 'Files', 'folder'], ['games', 'Games', 'gamepad-2'], ['team', 'Team', 'users']];
    $here = explode('.', (string) request()->route()?->getName())[0];
    $here = $here === 'draw' ? 'games' : $here;
    $pages = array_map(fn ($item) => ['label' => $item[1], 'kind' => 'Page', 'url' => route($item[0], [], false)], $menu);
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @if ($inTeam)
        <meta name="live" data-team="{{ $me->team_id }}" data-me="{{ $me->id }}" data-key="{{ config('broadcasting.connections.reverb.key') }}" data-port="{{ config('codex.live_port') }}">
    @endif
    <title>{{ $title }} | CodeX</title>
    <link rel="icon" href="/icon.svg" type="image/svg+xml">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body @class(['has-menu' => $inTeam])>
    <div class="aurora" aria-hidden="true"></div>
    <div class="grid-lines" aria-hidden="true"></div>

    <header class="top">
        <div class="mx-auto flex max-w-7xl items-center gap-3 px-4 py-2.5">
            <a href="/" class="logo mr-2" data-text="CODEX" aria-label="CodeX home">CODEX</a>
            @if ($inTeam)
                <nav class="menu lg:flex lg:gap-1" aria-label="Main">
                    @foreach ($menu as [$route, $label, $icon])
                        <a href="{{ route($route) }}" class="menu-link" @if($here === $route) aria-current="page" @endif><x-icon :name="$icon" size="18" />{{ $label }}</a>
                    @endforeach
                </nav>
            @endif
            <div class="ml-auto flex items-center gap-2">
                @if ($inTeam)
                    <span class="live-dot max-sm:sr-only" id="live-dot" role="status">Connecting</span>
                    <button type="button" class="icon-btn" data-search title="Search (Ctrl K)" aria-label="Search"><x-icon name="search" /></button>
                @endif
                @auth
                    <button type="button" class="icon-btn" data-sound aria-label="Sound"><x-icon name="volume-2" class="on" /><x-icon name="volume-x" class="off" /></button>
                    <a href="{{ route('account') }}" aria-label="My account"><x-avatar :user="$me" /></a>
                    <form method="POST" action="{{ route('logout') }}">@csrf<button class="icon-btn" title="Log out" aria-label="Log out"><x-icon name="log-out" /></button></form>
                @endauth
            </div>
        </div>
    </header>

    <main class="mx-auto grid max-w-7xl gap-5 px-4 py-6">{{ $slot }}</main>

    <div id="toasts" aria-live="polite">
        @foreach (['success' => 'green', 'error' => 'red'] as $kind => $tone)
            @if (session($kind))
                <button type="button" class="toast accent-{{ $tone }}" data-toast="{{ $kind }}"><x-icon :name="$kind === 'success' ? 'check' : 'triangle-alert'" /> <span>{{ session($kind) }}</span></button>
            @endif
        @endforeach
    </div>

    <dialog id="confirm" class="window" aria-labelledby="confirm-text">
        <p id="confirm-text" class="mb-5 text-xl"></p>
        <div class="flex justify-end gap-2"><button type="button" class="btn btn-quiet" data-close>Cancel</button><button type="button" class="btn btn-danger" data-yes>Yes</button></div>
    </dialog>
    @if ($inTeam)
        <dialog id="search" class="window" aria-label="Search">
            <input class="input" type="search" placeholder="Search missions, ideas, files and pages" aria-label="Search" maxlength="60" autocomplete="off">
            <div class="mt-3 grid" role="listbox" aria-label="Results"></div>
            <script type="application/json" id="pages">@json($pages)</script>
        </dialog>
    @endif
</body>
</html>
