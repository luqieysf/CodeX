@php $me = auth()->user(); $leads = $me->leads(); @endphp
<x-layout title="Team">
    <div><h1 class="flex flex-wrap items-center gap-3">{{ $team->name }} <span class="badge accent-cyan">{{ $team->tag }}</span></h1><p class="text-muted">{{ $team->motto }}</p></div>
    <div class="grid items-start gap-5 lg:grid-cols-3">
        <div class="grid gap-5 lg:col-span-2">
            <div id="requests" data-live="team">
                @if ($requests->isNotEmpty())
                    <section class="panel accent-amber"><h2>Waiting to join</h2><div class="grid gap-2">
                        @foreach ($requests as $request)
                            <div class="row flex-wrap"><x-avatar :user="$request->user" /><span class="flex-1"><strong>{{ $request->user->name }}</strong><span class="block text-muted">{{ ucfirst($request->user->specialty) }}</span></span>
                                <form method="POST" action="{{ route('team.answer', $request) }}" class="flex gap-2">@csrf<button class="btn btn-small" name="accept" value="1">Let in</button><button class="btn btn-small btn-quiet" name="accept" value="0">Say no</button></form></div>
                        @endforeach
                    </div></section>
                @endif
            </div>
            <section class="panel">
                <h2>Members</h2>
                <div id="members" data-live="team missions" class="grid gap-3 sm:grid-cols-2">
                    @foreach ($members as $member)
                        <article class="row items-start">
                            <x-avatar :user="$member" dot />
                            <div class="min-w-0 flex-1"><strong class="block truncate">{{ $member->name }}</strong><span class="text-muted">{{ ucfirst($member->specialty) }}, {{ $busy[$member->id] ?? 0 }} open {{ Str::plural('mission', $busy[$member->id] ?? 0) }}</span>
                                @if ($team->leader_id === $member->id)<span class="badge accent-amber mt-1 w-fit"><x-icon name="crown" size="15" />Leader</span>
                                @elseif ($leads)
                                    <div class="mt-2 flex gap-2">
                                        <form method="POST" action="{{ route('team.leader') }}" data-confirm="Make {{ $member->name }} the leader? You will become a normal member.">@csrf<input type="hidden" name="member" value="{{ $member->id }}"><button class="btn btn-small btn-quiet">Make leader</button></form>
                                        <form method="POST" action="{{ route('team.remove', $member) }}" data-confirm="Remove {{ $member->name }} from the team? Their missions stay, without an owner.">@csrf @method('DELETE')<button class="btn btn-small btn-danger">Remove</button></form>
                                    </div>
                                @endif
                            </div>
                        </article>
                    @endforeach
                </div>
            </section>
            @if ($leads)
                <form method="POST" action="{{ route('team') }}" class="panel accent-magenta grid gap-4">@csrf @method('PUT')
                    <h2>Team details</h2>
                    <div class="grid gap-4 sm:grid-cols-2"><x-field label="Team name" name="name" :value="$team->name" maxlength="60" required /><x-field label="Motto" name="motto" :value="$team->motto" maxlength="120" /></div>
                    <button class="btn justify-self-start">Save</button>
                </form>
            @endif
            <form method="POST" action="{{ route('team.leave') }}" data-confirm="{{ $members->count() === 1 ? 'You are the only member. Leaving deletes the team with all its missions and files. Continue?' : 'Leave '.$team->name.'?' }}">@csrf<button class="btn btn-danger">Leave team</button></form>
        </div>
        <div class="grid gap-5">
            <section class="panel accent-green">
                <h2>Invite people</h2><p class="text-muted">Anyone with this code can join.</p>
                <p class="my-3 flex items-center gap-2"><strong class="flex-1 rounded border border-line bg-void/70 px-3 py-2 text-center font-mono text-2xl tracking-widest text-green">{{ $team->invite_code }}</strong><button type="button" class="icon-btn" data-copy="{{ $team->invite_code }}" aria-label="Copy the code"><x-icon name="copy" /></button></p>
                @if ($leads)<form method="POST" action="{{ route('team.code') }}" data-confirm="Make a new code? The old one stops working.">@csrf<button class="btn btn-small btn-quiet"><x-icon name="refresh-cw" size="16" />New code</button></form>@endif
            </section>
            <section class="panel accent-violet"><h2>Activity</h2><div id="activity" data-live="*"><x-activity :activities="$activities" /></div></section>
        </div>
    </div>
</x-layout>
