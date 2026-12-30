<x-layout title="Quick Draw">
    <div class="flex flex-wrap items-center gap-3"><a class="icon-btn" href="{{ route('games') }}" aria-label="Back to games"><x-icon name="arrow-left" /></a><h1 class="flex-1">Quick Draw</h1><span class="text-muted" data-turn></span></div>
    <div class="grid items-start gap-5 lg:grid-cols-3" data-game="draw" data-id="{{ $game->id }}" data-url="{{ route('draw', $game) }}">
        <div class="grid gap-3 lg:col-span-2">
            <div class="flex min-h-10 flex-wrap items-center justify-between gap-3"><p class="text-xl font-bold" data-message role="status">Loading the game</p><p class="font-mono text-2xl whitespace-pre text-amber" data-word></p></div>
            <progress class="meter" max="1" value="0" data-clock aria-label="Time left"></progress>
            <canvas class="canvas" width="1200" height="900" data-canvas aria-label="The drawing"></canvas>
            <div class="flex flex-wrap items-center gap-2.5" data-tools hidden>
                @foreach (['cyan', 'magenta', 'green', 'amber', 'red', 'violet'] as $tone)<button type="button" class="ink accent-{{ $tone }}" data-ink="{{ $loop->index }}" aria-pressed="{{ $loop->first ? 'true' : 'false' }}" aria-label="{{ ucfirst($tone) }}"></button>@endforeach
                <button type="button" class="ink bg-white" data-ink="6" aria-pressed="false" aria-label="White"></button>
                <button type="button" class="btn btn-small btn-quiet" data-ink="7" aria-pressed="false"><x-icon name="eraser" size="18" />Eraser</button>
                <label class="flex items-center gap-2">Size <input type="range" min="4" max="40" value="10" data-size></label>
                <button type="button" class="btn btn-small btn-danger ml-auto" data-clear-canvas>Clear</button>
            </div>
            <form class="flex gap-2" data-guess hidden><input class="input" maxlength="40" placeholder="What is it?" aria-label="Your guess" autocomplete="off" required><button class="btn btn-main">Guess</button></form>
        </div>
        <aside class="grid gap-5">
            <section class="panel accent-magenta grid gap-3"><h2>Players</h2><div class="grid gap-2" data-players></div><button type="button" class="btn btn-main" data-start hidden>Start the game</button><form method="POST" action="{{ route('draw.open') }}" data-again hidden>@csrf<button class="btn btn-main w-full">Play again</button></form></section>
            <section class="panel accent-violet"><h2>Guesses</h2><ul class="grid max-h-60 gap-1 overflow-auto" data-guesses><li class="text-muted">Wrong guesses show up here.</li></ul></section>
        </aside>
    </div>
</x-layout>
