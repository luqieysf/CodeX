@extends('layouts.codex')

@section('title', 'CodeX // Upload')

@section('content')
    <header style="margin-bottom:1.5rem">
        <p class="cx-heading-kicker" style="color:var(--cx-green)">// DATA VAULT</p>
        <h1 style="font-size:2rem">⬆ Upload Artifact</h1>
        <p style="color:var(--cx-text-muted)">Share intel with your crew. One file at a time (max 10 MB).</p>
    </header>

    <div style="display:grid;grid-template-columns:1.3fr 1fr;gap:1.5rem;align-items:start">
        <form method="POST" action="{{ route('datavault.store') }}" enctype="multipart/form-data" class="cx-panel" id="upload-form">
            @csrf
            <div id="drop-area" style="border:1px dashed var(--cx-border-glow);border-radius:6px;padding:2rem;text-align:center;transition:all .2s;cursor:pointer">
                <div style="font-size:2.4rem">⚡</div>
                <label class="cx-btn cx-btn--primary" style="margin-top:.75rem;cursor:pointer">
                    Choose File
                    <input type="file" name="file" id="file-input" hidden required>
                </label>
                <p id="file-name" style="font-family:'Share Tech Mono',monospace;font-size:.75rem;color:var(--cx-text-muted);margin-top:.75rem">No file selected</p>
                <p style="font-family:'Share Tech Mono',monospace;font-size:.66rem;color:var(--cx-text-muted);opacity:.6">…or drag &amp; drop here</p>
            </div>

            @error('file')<p class="cx-field-error" style="margin-top:.6rem">{{ $message }}</p>@enderror

            <div id="preview" style="margin-top:1rem"></div>

            <div style="margin:1rem 0">
                <label class="cx-label" for="desc">Description</label>
                <textarea id="desc" name="description" class="cx-input" rows="3" maxlength="255" placeholder="short description…"></textarea>
            </div>

            <button type="submit" class="cx-btn cx-btn--primary" style="width:100%">⚡ Transmit to Vault</button>
        </form>

        <aside class="cx-panel">
            <h2 style="font-size:1rem;color:var(--cx-cyan);margin-bottom:1rem">// RECENT UPLOADS</h2>
            <input type="text" id="search" class="cx-input" placeholder="search…" style="margin-bottom:1rem;font-size:.8rem">
            @if ($recentFiles->isEmpty())
                <div class="cx-empty">No recent uploads.</div>
            @else
                <div id="recent" style="display:flex;flex-direction:column;gap:.6rem">
                    @foreach ($recentFiles as $file)
                        <div class="cx-chip" data-name="{{ strtolower($file->name) }}" style="justify-content:space-between;padding:.55rem .7rem">
                            <div style="min-width:0">
                                <div style="font-size:.85rem;overflow:hidden;text-overflow:ellipsis;white-space:nowrap">{{ $file->name }}</div>
                                <div style="font-family:'Share Tech Mono',monospace;font-size:.62rem;color:var(--cx-text-muted)">v{{ $file->version }} · {{ strtoupper($file->role ?? 'OP') }}</div>
                            </div>
                            <a href="{{ asset($file->path) }}" class="cx-nav__link" style="padding:.2rem .5rem;font-size:.65rem" download>⬇</a>
                        </div>
                    @endforeach
                </div>
            @endif
            <a href="{{ route('datavault.index') }}" class="cx-btn cx-btn--ghost" style="width:100%;margin-top:1rem">← Back to Vault</a>
        </aside>
    </div>
@endsection

@push('scripts')
<script>
(function () {
    const input = document.getElementById('file-input');
    const nameEl = document.getElementById('file-name');
    const preview = document.getElementById('preview');
    const drop = document.getElementById('drop-area');

    function show() {
        const file = input.files[0];
        nameEl.textContent = file ? file.name : 'No file selected';
        preview.innerHTML = '';
        if (!file) return;
        const ext = file.name.split('.').pop().toLowerCase();
        const url = URL.createObjectURL(file);
        if (['png','jpg','jpeg','gif','webp'].includes(ext)) {
            const img = document.createElement('img');
            img.src = url; img.style.maxWidth = '100%'; img.style.borderRadius = '4px';
            preview.appendChild(img);
        } else if (ext === 'mp3') {
            const a = document.createElement('audio'); a.src = url; a.controls = true; a.style.width = '100%';
            preview.appendChild(a);
        } else if (ext === 'pdf') {
            const f = document.createElement('iframe'); f.src = url; f.style.width = '100%'; f.style.height = '220px'; f.style.border = '0';
            preview.appendChild(f);
        }
    }
    input.addEventListener('change', show);

    ['dragenter','dragover','dragleave','drop'].forEach((ev) =>
        drop.addEventListener(ev, (e) => { e.preventDefault(); e.stopPropagation(); }));
    ['dragenter','dragover'].forEach((ev) =>
        drop.addEventListener(ev, () => drop.style.borderColor = 'var(--cx-cyan)'));
    ['dragleave','drop'].forEach((ev) =>
        drop.addEventListener(ev, () => drop.style.borderColor = 'var(--cx-border-glow)'));
    drop.addEventListener('drop', (e) => { input.files = e.dataTransfer.files; show(); });

    const search = document.getElementById('search');
    if (search) search.addEventListener('input', (e) => {
        const q = e.target.value.toLowerCase();
        document.querySelectorAll('#recent [data-name]').forEach((c) => {
            c.style.display = c.dataset.name.includes(q) ? '' : 'none';
        });
    });
})();
</script>
@endpush
