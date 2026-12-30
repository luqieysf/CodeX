<x-layout title="Find your team">
    <div><h1>Find your team</h1><p class="text-muted">Use an invite code, ask to join, or start your own.</p></div>
    @if ($waiting)
        <div class="panel accent-amber flex flex-wrap items-center gap-3">
            <p class="flex-1"><strong>Waiting for {{ $waiting->team->name }}.</strong> Their leader needs to let you in. Reload this page to check.</p>
            <form method="POST" action="{{ route('join.cancel') }}">@csrf @method('DELETE')<button class="btn btn-quiet">Cancel request</button></form>
        </div>
    @endif
    <div class="grid items-start gap-5 lg:grid-cols-3">
        <form method="POST" action="{{ route('join.code') }}" class="panel accent-green grid gap-4">@csrf
            <h2>I have an invite code</h2>
            <x-field label="Invite code" name="code" maxlength="12" class="font-mono uppercase tracking-widest" autocomplete="off" required />
            <button class="btn btn-main">Join the team</button>
        </form>
        <section class="panel accent-cyan">
            <h2>Ask to join</h2>
            <div class="grid gap-2">
                @forelse ($teams as $team)
                    <div class="row">
                        <div class="min-w-0 flex-1"><strong>{{ $team->name }}</strong><span class="block text-muted">{{ $team->members_count }} {{ Str::plural('member', $team->members_count) }}</span></div>
                        @if ($waiting?->team_id !== $team->id)
                            <form method="POST" action="{{ route('join.ask', $team) }}">@csrf<button class="btn btn-small">Ask</button></form>
                        @else <span class="badge accent-amber">Asked</span> @endif
                    </div>
                @empty <p class="empty">There are no teams yet. Start the first one.</p> @endforelse
            </div>
        </section>
        <form method="POST" action="{{ route('teams.store') }}" class="panel accent-magenta grid gap-4">@csrf
            <h2>Start a team</h2>
            <x-field label="Team name" name="name" maxlength="60" required />
            <x-field label="Short name" name="tag" maxlength="5" class="uppercase" hint="2 to 5 letters or numbers." required />
            <x-field label="Motto (optional)" name="motto" maxlength="120" />
            <button class="btn">Start this team</button>
        </form>
    </div>
</x-layout>
