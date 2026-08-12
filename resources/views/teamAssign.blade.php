@extends('layouts.codex')

@section('title', 'CodeX // Crew Assignment')

@php
    $roles = [
        'leader'     => ['👑', 'Leader', 'Command unit — creates crews'],
        'strategist' => ['🧠', 'Strategist', 'Tactical planning & analysis'],
        'scout'      => ['🦅', 'Scout', 'Recon & intelligence'],
        'hacker'     => ['💻', 'Hacker', 'Intrusion & security'],
        'enforcer'   => ['⚡', 'Enforcer', 'Combat & protection'],
        'fixer'      => ['🔧', 'Fixer', 'Logistics & negotiation'],
    ];
@endphp

@section('content')
    <div style="max-width:920px;margin:1rem auto 0">
        <header style="text-align:center;margin-bottom:1.5rem">
            <p class="cx-heading-kicker">OPERATIVE {{ $user->cyber_nickname }} · ID CODEX-{{ str_pad($user->id, 6, '0', STR_PAD_LEFT) }}</p>
            <h1 style="font-size:2rem;margin-top:.4rem">CREW ASSIGNMENT</h1>
            <p style="color:var(--cx-text-muted)">Choose your specialization to enter the network.</p>
        </header>

        <form method="POST" action="{{ route('assign.role') }}" class="cx-panel">
            @csrf
            <h2 style="font-size:1rem;color:var(--cx-cyan);margin-bottom:1rem">// SELECT SPECIALIZATION</h2>
            <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(140px,1fr));gap:.75rem;margin-bottom:1.5rem">
                @foreach ($roles as $role => [$icon, $name, $desc])
                    <label class="cx-role" data-role="{{ $role }}">
                        <input type="radio" name="role" value="{{ $role }}" required>
                        <span class="cx-role__icon">{{ $icon }}</span>
                        <span class="cx-role__name">{{ $name }}</span>
                        <span class="cx-role__desc">{{ $desc }}</span>
                    </label>
                @endforeach
            </div>
            @error('role')<p class="cx-field-error" style="margin-bottom:1rem">{{ $message }}</p>@enderror

            {{-- Leader: create crew --}}
            <div data-section="leader" hidden style="border-top:1px solid var(--cx-border-soft);padding-top:1rem;margin-bottom:1rem">
                <h3 style="color:var(--cx-green);font-size:.95rem;margin-bottom:.85rem">// FORM NEW CREW</h3>
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:.75rem;margin-bottom:.75rem">
                    <div>
                        <label class="cx-label" for="team_name">Crew Name</label>
                        <input id="team_name" name="team_name" class="cx-input" value="{{ old('team_name') }}" placeholder="Neon Nomads">
                        @error('team_name')<p class="cx-field-error">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="cx-label" for="team_tag">Tag</label>
                        <input id="team_tag" name="team_tag" class="cx-input" value="{{ old('team_tag') }}" placeholder="NN-7" maxlength="10">
                        @error('team_tag')<p class="cx-field-error">{{ $message }}</p>@enderror
                    </div>
                </div>
                <label class="cx-label" for="team_motto">Motto (optional)</label>
                <input id="team_motto" name="team_motto" class="cx-input" value="{{ old('team_motto') }}" placeholder="Ghost in the machine">
            </div>

            {{-- Member: join crew --}}
            <div data-section="member" hidden style="border-top:1px solid var(--cx-border-soft);padding-top:1rem;margin-bottom:1rem">
                <h3 style="color:var(--cx-amber);font-size:.95rem;margin-bottom:.85rem">// JOIN EXISTING CREW</h3>
                <label class="cx-label" for="team_id">Select Crew</label>
                <select id="team_id" name="team_id" class="cx-input">
                    <option value="">— choose a crew —</option>
                    @foreach ($teams as $team)
                        <option value="{{ $team->id }}">{{ $team->tag }} — {{ $team->name }} ({{ $team->members->count() }} members)</option>
                    @endforeach
                </select>
            </div>

            <div style="display:flex;gap:.75rem;align-items:center;flex-wrap:wrap">
                <button type="submit" class="cx-btn cx-btn--primary" data-submit>Confirm Assignment</button>
                <a href="{{ route('home') }}" class="cx-btn cx-btn--ghost">← Disconnect</a>
            </div>
        </form>

        @if ($teams->isNotEmpty())
            <section style="margin-top:1.5rem">
                <h2 style="font-size:1rem;color:var(--cx-text-muted);margin-bottom:1rem">// ACTIVE CREWS</h2>
                <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(220px,1fr));gap:1rem">
                    @foreach ($teams as $team)
                        <div class="cx-panel" style="padding:1rem">
                            <div style="display:flex;align-items:center;justify-content:space-between">
                                <span style="font-family:'Orbitron',sans-serif">{{ $team->name }}</span>
                                <span class="cx-badge cx-badge--strategist">{{ $team->tag }}</span>
                            </div>
                            <div style="font-family:'Share Tech Mono',monospace;font-size:.66rem;color:var(--cx-text-muted);margin-top:.4rem">
                                {{ $team->members->count() }} members · led by {{ optional($team->leader)->cyber_nickname ?? 'N/A' }}
                            </div>
                        </div>
                    @endforeach
                </div>
            </section>
        @endif
    </div>
@endsection

@push('scripts')
<script>
(function () {
    const leaderSec = document.querySelector('[data-section=leader]');
    const memberSec = document.querySelector('[data-section=member]');
    document.querySelectorAll('.cx-role input').forEach((radio) => {
        radio.addEventListener('change', () => {
            document.querySelectorAll('.cx-role').forEach((r) => r.classList.remove('is-selected'));
            radio.closest('.cx-role').classList.add('is-selected');
            const isLeader = radio.value === 'leader';
            leaderSec.hidden = !isLeader;
            memberSec.hidden = isLeader;
            document.getElementById('team_id').required = !isLeader;
            document.getElementById('team_name').required = isLeader;
            document.getElementById('team_tag').required = isLeader;
        });
    });
})();
</script>
@endpush
