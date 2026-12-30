<x-layout title="Memory">
    <div class="flex items-center gap-3"><a class="icon-btn" href="{{ route('games') }}" aria-label="Back to games"><x-icon name="arrow-left" /></a><h1>Memory</h1></div>
    <div class="grid items-start gap-5 lg:grid-cols-3" data-game="memory" data-save="{{ route('games.score') }}" data-me="{{ auth()->id() }}" data-my-name="{{ auth()->user()->name }}">
        <div class="tiles lg:col-span-2" data-tiles></div>
        <aside class="panel grid gap-4">
            <div><label class="label" for="rival">Play with</label><select class="input" id="rival"><option value="">Just me</option>@foreach($members as $member)<option value="{{ $member->id }}">{{ $member->name }}</option>@endforeach</select></div>
            <button type="button" class="btn btn-main" data-start>Start again</button>
            <p class="text-xl font-bold" data-message role="status"></p>
            <div class="grid gap-2" data-score></div>
            <p class="text-muted">Alone, fewer tries give more points. With two, each pair is worth 10 and gives another turn.</p>
        </aside>
        <template data-pictures>@foreach (['rocket', 'cpu', 'satellite', 'battery-charging', 'bot', 'disc-3', 'zap', 'keyboard'] as $icon)<span title="{{ str_replace('-', ' ', $icon) }}"><x-icon :name="$icon" size="40" /></span>@endforeach</template>
    </div>
</x-layout>
