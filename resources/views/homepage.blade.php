@extends('layouts.codex')

@section('title', 'CodeX // Neural Authentication')

@php
    // Show the register panel if a registration attempt just failed validation.
    $activeForm = $errors->getBag('register')->isNotEmpty() ? 'register' : 'login';
@endphp

@section('content')
    <div style="max-width:460px;margin:2rem auto 0">
        <header style="text-align:center;margin-bottom:1.75rem">
            <h1 style="font-size:2.4rem;margin-bottom:.4rem">
                <span class="cx-glitch" data-text="CODEX" style="color:var(--cx-cyan)">CODEX</span>
            </h1>
            <p class="cx-heading-kicker">NEURAL IMPRINT AUTHENTICATION</p>
            <div class="cx-terminal" style="margin-top:1rem;text-align:left">
                &gt; SYSTEM READY FOR AUTHENTICATION<br>
                &gt; AWAITING CREDENTIALS<span style="animation:cx-flicker 1s steps(1) infinite">_</span>
            </div>
        </header>

        {{-- LOGIN --}}
        <form method="POST" action="{{ route('login') }}"
              class="cx-panel cx-auth-form" data-auth-panel="login"
              style="{{ $activeForm === 'login' ? '' : 'display:none' }}">
            @csrf
            <h2 style="font-size:1.05rem;color:var(--cx-cyan);margin-bottom:1.25rem">// AUTHENTICATE IMPRINT</h2>

            <div style="margin-bottom:1rem">
                <label class="cx-label" for="login_handle">Cyber Handle</label>
                <input id="login_handle" name="cyber_nickname" class="cx-input"
                       value="{{ old('cyber_nickname') }}" placeholder="your digital handle"
                       autocomplete="username" required>
                @error('cyber_nickname', 'login')
                    <p class="cx-field-error">{{ $message }}</p>
                @enderror
            </div>

            <div style="margin-bottom:1.5rem">
                <label class="cx-label" for="login_key">Neural Passkey</label>
                <input id="login_key" name="password" type="password" class="cx-input"
                       placeholder="••••••••" autocomplete="current-password" required>
                @error('password', 'login')
                    <p class="cx-field-error">{{ $message }}</p>
                @enderror
            </div>

            <div style="display:flex;flex-direction:column;gap:.75rem">
                <button type="submit" class="cx-btn cx-btn--primary">Authenticate Imprint</button>
                <button type="button" class="cx-btn cx-btn--ghost" data-show-form="register">Register New Imprint</button>
            </div>
        </form>

        {{-- REGISTER --}}
        <form method="POST" action="{{ route('register') }}"
              class="cx-panel cx-panel--magenta cx-auth-form" data-auth-panel="register"
              style="{{ $activeForm === 'register' ? '' : 'display:none' }}">
            @csrf
            <h2 style="font-size:1.05rem;color:var(--cx-magenta);margin-bottom:1.25rem">// REGISTER NEURAL IMPRINT</h2>

            <div style="margin-bottom:1rem">
                <label class="cx-label" for="reg_name">Real Name</label>
                <input id="reg_name" name="real_name" class="cx-input"
                       value="{{ old('real_name') }}" placeholder="your legal designation" required>
                @error('real_name', 'register')<p class="cx-field-error">{{ $message }}</p>@enderror
            </div>

            <div style="margin-bottom:1rem">
                <label class="cx-label" for="reg_handle">Cyber Handle</label>
                <input id="reg_handle" name="cyber_nickname" class="cx-input"
                       value="{{ old('cyber_nickname') }}" placeholder="choose a unique handle"
                       autocomplete="username" required>
                @error('cyber_nickname', 'register')<p class="cx-field-error">{{ $message }}</p>@enderror
            </div>

            <div style="margin-bottom:1rem">
                <label class="cx-label" for="reg_key">Neural Passkey</label>
                <input id="reg_key" name="password" type="password" class="cx-input"
                       placeholder="min 6 characters" autocomplete="new-password" required>
                @error('password', 'register')<p class="cx-field-error">{{ $message }}</p>@enderror
            </div>

            <div style="margin-bottom:1.5rem">
                <label class="cx-label" for="reg_key2">Confirm Passkey</label>
                <input id="reg_key2" name="password_confirmation" type="password" class="cx-input"
                       placeholder="re-enter passkey" autocomplete="new-password" required>
            </div>

            <div style="display:flex;flex-direction:column;gap:.75rem">
                <button type="submit" class="cx-btn cx-btn--primary">Register Neural Imprint</button>
                <button type="button" class="cx-btn cx-btn--ghost" data-show-form="login">Back to Authentication</button>
            </div>
        </form>

        <footer style="margin-top:1.5rem;display:flex;justify-content:space-between;gap:1rem;flex-wrap:wrap;
                       font-family:'Share Tech Mono',monospace;font-size:.68rem;color:var(--cx-text-muted)">
            <span>v3.0 // NEURAL AUTH</span>
            <span>STATUS: <span style="color:var(--cx-green)">SECURE</span></span>
            <span>{{ now()->format('Y-m-d H:i') }} UTC</span>
        </footer>
    </div>
@endsection

@push('scripts')
<script>
    (function () {
        var panels = document.querySelectorAll('[data-auth-panel]');
        document.querySelectorAll('[data-show-form]').forEach(function (btn) {
            btn.addEventListener('click', function () {
                var target = btn.getAttribute('data-show-form');
                panels.forEach(function (p) {
                    p.style.display = p.getAttribute('data-auth-panel') === target ? '' : 'none';
                });
            });
        });
    })();
</script>
@endpush
