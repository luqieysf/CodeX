<x-layout title="Code Breaker">
    <div class="flex items-center gap-3"><a class="icon-btn" href="{{ route('games') }}" aria-label="Back to games"><x-icon name="arrow-left" /></a><h1>Code Breaker</h1></div>
    <div class="grid items-start gap-5 lg:grid-cols-3" data-game="code" data-save="{{ route('games.score') }}" data-me="{{ auth()->id() }}" data-my-name="{{ auth()->user()->name }}">
        <div class="tiles lg:col-span-2" data-tiles></div>
        <aside class="panel accent-green grid gap-4">
            <div><label class="label" for="rival">Blue side is played by</label><select class="input" id="rival"><option value="">A guest (no score)</option>@foreach($members as $member)<option value="{{ $member->id }}">{{ $member->name }}</option>@endforeach</select></div>
            <button type="button" class="btn btn-main" data-start>Start again</button>
            <p class="text-xl font-bold" data-message role="status"></p>
            <div class="grid gap-2" data-score></div>
            <div class="grid grid-cols-2 gap-2"><button type="button" class="btn" data-key><x-icon name="eye" size="18" />Show key</button><button type="button" class="btn btn-quiet" data-pass>End turn</button></div>
            <p class="text-muted">Each side picks one clue giver. They look at the key while the others look away, then say one word and a number. Pink has 5 words and starts. Blue has 4. The black word loses the game.</p>
        </aside>
        <dialog class="window" aria-label="The key"><p class="mb-4" data-key-text></p><div class="tiles" data-key-tiles></div><button type="button" class="btn btn-main mt-4 w-full" data-key-next></button></dialog>
    </div>
</x-layout>
