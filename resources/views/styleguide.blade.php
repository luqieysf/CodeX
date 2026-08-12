@extends('layouts.codex')

@section('title', 'CodeX // Style Guide')

@section('content')
    <header style="margin-bottom:2.5rem">
        <p class="cx-heading-kicker">SYSTEM // DESIGN LANGUAGE</p>
        <h1 style="font-size:2.6rem;margin:.4rem 0">
            <span class="cx-glitch" data-text="CODEX">CODEX</span>
            <span style="color:var(--cx-cyan)">DESIGN SYSTEM</span>
        </h1>
        <p style="color:var(--cx-text-muted);max-width:60ch">
            Living component gallery — the single source of truth every module is built on.
            Bold but usable: neon, glow and glitch in service of hierarchy and legibility.
        </p>
    </header>

    {{-- Colors --}}
    <section style="margin-bottom:2.5rem">
        <h2 style="font-size:1.1rem;margin-bottom:1rem;color:var(--cx-cyan)">// PALETTE</h2>
        <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(150px,1fr));gap:.75rem">
            @foreach ([
                ['Cyan','--cx-cyan'], ['Magenta','--cx-magenta'], ['Green','--cx-green'],
                ['Purple','--cx-purple'], ['Amber','--cx-amber'], ['Red','--cx-red'],
                ['Void','--cx-void'], ['Panel','--cx-panel'], ['Elevated','--cx-elevated'],
            ] as [$name, $var])
                <div class="cx-panel" style="padding:.75rem">
                    <div style="height:44px;border-radius:3px;border:1px solid var(--cx-border-soft);background:var({{ $var }})"></div>
                    <div style="margin-top:.5rem;font-family:'Share Tech Mono',monospace;font-size:.72rem">
                        <div>{{ $name }}</div>
                        <div style="color:var(--cx-text-muted)">var({{ $var }})</div>
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    {{-- Buttons --}}
    <section style="margin-bottom:2.5rem">
        <h2 style="font-size:1.1rem;margin-bottom:1rem;color:var(--cx-cyan)">// BUTTONS</h2>
        <div class="cx-panel" style="display:flex;gap:.75rem;flex-wrap:wrap;align-items:center">
            <button class="cx-btn cx-btn--primary">Primary</button>
            <button class="cx-btn">Default</button>
            <button class="cx-btn cx-btn--ghost">Ghost</button>
            <button class="cx-btn cx-btn--danger">Danger</button>
            <button class="cx-btn cx-btn--primary" disabled>Disabled</button>
            <button class="cx-btn is-loading" disabled>Loading…</button>
        </div>
    </section>

    {{-- Inputs + Panels --}}
    <section style="margin-bottom:2.5rem;display:grid;grid-template-columns:repeat(auto-fit,minmax(280px,1fr));gap:1rem">
        <div class="cx-panel">
            <h2 style="font-size:1.1rem;margin-bottom:1rem;color:var(--cx-cyan)">// INPUTS</h2>
            <label class="cx-label" for="sg-handle">Cyber Handle</label>
            <input id="sg-handle" class="cx-input" placeholder="enter your handle" style="margin-bottom:1rem">
            <label class="cx-label" for="sg-key">Neural Passkey</label>
            <input id="sg-key" type="password" class="cx-input" placeholder="••••••••">
        </div>
        <div class="cx-panel cx-panel--magenta">
            <h2 style="font-size:1.1rem;margin-bottom:.5rem;color:var(--cx-magenta)">// PANEL — MAGENTA</h2>
            <p style="color:var(--cx-text-muted)">Accent-bordered panel variant. Use to distinguish sections without shouting.</p>
        </div>
        <div class="cx-panel cx-panel--green">
            <h2 style="font-size:1.1rem;margin-bottom:.5rem;color:var(--cx-green)">// PANEL — GREEN</h2>
            <div class="cx-terminal">&gt; SYSTEM ONLINE<br>&gt; ALL SUBSYSTEMS NOMINAL</div>
        </div>
    </section>

    {{-- Badges --}}
    <section style="margin-bottom:2.5rem">
        <h2 style="font-size:1.1rem;margin-bottom:1rem;color:var(--cx-cyan)">// BADGES</h2>
        <div class="cx-panel" style="display:flex;flex-direction:column;gap:1rem">
            <div style="display:flex;gap:.5rem;flex-wrap:wrap">
                @foreach (['leader','hacker','strategist','enforcer','scout','fixer'] as $role)
                    <span class="cx-badge cx-badge--{{ $role }}">{{ strtoupper($role) }}</span>
                @endforeach
            </div>
            <hr class="cx-divider">
            <div style="display:flex;gap:.5rem;flex-wrap:wrap">
                @foreach (['low','medium','high','critical'] as $threat)
                    <span class="cx-badge cx-badge--{{ $threat }}">THREAT: {{ strtoupper($threat) }}</span>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Meters --}}
    <section style="margin-bottom:2.5rem">
        <h2 style="font-size:1.1rem;margin-bottom:1rem;color:var(--cx-cyan)">// METERS</h2>
        <div class="cx-panel" style="display:flex;flex-direction:column;gap:1rem">
            @foreach ([25, 50, 80, 100] as $pct)
                <div>
                    <div style="display:flex;justify-content:space-between;font-family:'Share Tech Mono',monospace;font-size:.72rem;margin-bottom:.35rem">
                        <span>VOTES</span><span>{{ $pct }}%</span>
                    </div>
                    <div class="cx-meter"><div class="cx-meter__fill" style="width:{{ $pct }}%"></div></div>
                </div>
            @endforeach
        </div>
    </section>

    {{-- Toast + Modal triggers --}}
    <section style="margin-bottom:2.5rem">
        <h2 style="font-size:1.1rem;margin-bottom:1rem;color:var(--cx-cyan)">// FEEDBACK</h2>
        <div class="cx-panel" style="display:flex;gap:.75rem;flex-wrap:wrap">
            <button class="cx-btn cx-btn--primary" onclick="window.cxToast('Neural imprint authenticated','success')">Toast: Success</button>
            <button class="cx-btn cx-btn--danger" onclick="window.cxToast('Access denied — clearance too low','error')">Toast: Error</button>
            <button class="cx-btn" onclick="window.cxToast('Voting window closes in 5 min','warn')">Toast: Warn</button>
            <button class="cx-btn cx-btn--ghost" onclick="window.cxToast('Sync complete','info')">Toast: Info</button>
            <button class="cx-btn" data-open-modal>Open Modal</button>
        </div>
    </section>

    {{-- Modal --}}
    <div class="cx-modal__overlay" id="sg-modal" style="display:none">
        <div class="cx-panel cx-modal">
            <h2 style="color:var(--cx-cyan);margin-bottom:.75rem">// CONFIRM OPERATION</h2>
            <p style="color:var(--cx-text-muted);margin-bottom:1.5rem">
                This is the standard modal surface. Panels compose inside the overlay.
            </p>
            <div style="display:flex;gap:.75rem;justify-content:flex-end">
                <button class="cx-btn cx-btn--ghost" data-close-modal>Cancel</button>
                <button class="cx-btn cx-btn--primary" data-close-modal>Confirm</button>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    (function () {
        var modal = document.getElementById('sg-modal');
        document.querySelectorAll('[data-open-modal]').forEach(function (b) {
            b.addEventListener('click', function () { modal.style.display = 'flex'; });
        });
        document.querySelectorAll('[data-close-modal]').forEach(function (b) {
            b.addEventListener('click', function () { modal.style.display = 'none'; });
        });
        modal.addEventListener('click', function (e) {
            if (e.target === modal) modal.style.display = 'none';
        });
    })();
</script>
@endpush
