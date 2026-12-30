<x-layout title="Games">
    <div><h1>Games</h1><p class="text-muted">Take a break together. The best score of each person counts.</p></div>
    <div id="games" data-live="games" class="grid items-start gap-5 md:grid-cols-3">
        <section class="panel accent-magenta grid gap-4"><h2 class="flex items-center gap-2 text-magenta"><x-icon name="palette" />Quick Draw</h2><p>One person draws and the others guess. Everyone plays on their own computer or phone.</p>
            @if ($live)<p><span class="badge accent-green">{{ $live->status === 'lobby' ? 'Waiting for players' : 'Being played now' }}</span></p>@endif
            <form method="POST" action="{{ route('draw.open') }}">@csrf<button class="btn btn-main w-full">{{ $live ? 'Go to the game' : 'Open a game' }}</button></form><x-scores :rows="$boards['draw']" /></section>
        <section class="panel accent-cyan grid gap-4"><h2 class="flex items-center gap-2 text-cyan"><x-icon name="brain" />Memory</h2><p>Find the matching pairs. Play alone, or take turns with a teammate on one screen.</p><a class="btn btn-main" href="{{ route('games.memory') }}">Play</a><x-scores :rows="$boards['memory']" /></section>
        <section class="panel accent-green grid gap-4"><h2 class="flex items-center gap-2 text-green"><x-icon name="key-round" />Code Breaker</h2><p>Two sides find their secret words from one-word clues. Played on one screen.</p><a class="btn btn-main" href="{{ route('games.code') }}">Play</a><x-scores :rows="$boards['code']" /></section>
    </div>
</x-layout>
