@extends('layouts.codex')

@section('title', 'CodeX // Data Vault')

@php $handle = $currentUser->cyber_nickname ?? 'operative'; @endphp

@section('content')
    <header style="display:flex;align-items:flex-end;justify-content:space-between;gap:1rem;flex-wrap:wrap;margin-bottom:1.5rem">
        <div>
            <p class="cx-heading-kicker" style="color:var(--cx-green)">// ENCRYPTED STORAGE</p>
            <h1 style="font-size:2.2rem">DATA VAULT</h1>
            <p style="color:var(--cx-text-muted)">Browse intel, preview, and comment with your crew.</p>
        </div>
        <a href="{{ route('datavault.create') }}" class="cx-btn cx-btn--primary">⬆ Upload File</a>
    </header>

    @if ($files->isEmpty())
        <div class="cx-empty">&gt; Vault is empty. Upload the first artifact.</div>
    @else
        <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(320px,1fr));gap:1.25rem">
            @foreach ($files as $file)
                @php $role = strtolower($file->role ?? 'operative'); @endphp
                <article class="cx-panel" data-file="{{ $file->id }}" style="display:flex;flex-direction:column;gap:.75rem">
                    <div style="display:flex;align-items:center;justify-content:space-between;gap:.5rem">
                        <span style="font-family:'Share Tech Mono',monospace;font-size:.72rem;color:var(--cx-text-muted)">▸ {{ $file->user_name }}</span>
                        <span class="cx-badge cx-badge--{{ $role }}">{{ strtoupper($file->role ?? 'OP') }}</span>
                    </div>

                    <div style="border:1px solid var(--cx-border-soft);border-radius:4px;overflow:hidden;background:rgba(5,6,10,.5);min-height:120px;display:flex;align-items:center;justify-content:center">
                        @if (in_array(strtolower($file->type), ['jpg','jpeg','png','gif','webp']))
                            <img src="{{ asset($file->path) }}" alt="{{ $file->name }}" style="max-width:100%;max-height:220px;display:block">
                        @elseif (strtolower($file->type) === 'mp4')
                            <video controls style="max-width:100%;max-height:220px"><source src="{{ asset($file->path) }}" type="video/mp4"></video>
                        @elseif (strtolower($file->type) === 'mp3')
                            <audio controls style="width:100%"><source src="{{ asset($file->path) }}" type="audio/mpeg"></audio>
                        @else
                            <div style="text-align:center;padding:1.5rem;color:var(--cx-text-muted)">
                                <div style="font-size:2rem">▤</div>
                                <div style="font-family:'Share Tech Mono',monospace;font-size:.72rem;margin-top:.4rem">.{{ strtoupper($file->type) }}</div>
                            </div>
                        @endif
                    </div>

                    <div>
                        <div style="font-family:'Orbitron',sans-serif;font-size:.95rem">{{ $file->name }}</div>
                        <div style="font-family:'Share Tech Mono',monospace;font-size:.64rem;color:var(--cx-text-muted)">v{{ $file->version }} · {{ $file->created_at->diffForHumans() }}</div>
                        @if ($file->description)
                            <p style="color:var(--cx-text-muted);font-size:.85rem;margin-top:.4rem">📝 {{ $file->description }}</p>
                        @endif
                    </div>

                    <div style="display:flex;gap:.5rem">
                        <a href="{{ asset($file->path) }}" class="cx-btn cx-btn--ghost" style="padding:.4rem .8rem;font-size:.72rem;flex:1;text-align:center" download>⬇ Download</a>
                        <form method="POST" action="{{ route('datavault.destroy', $file->id) }}"
                              onsubmit="return confirm('Purge this file from the vault?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="cx-btn cx-btn--danger" style="padding:.4rem .7rem;font-size:.72rem">🗑</button>
                        </form>
                    </div>

                    <div style="border-top:1px solid var(--cx-border-soft);padding-top:.6rem">
                        <div data-comments style="display:flex;flex-direction:column;gap:.3rem;margin-bottom:.5rem">
                            @foreach ($file->comments as $comment)
                                <p style="font-size:.8rem"><strong style="color:var(--cx-cyan)">{{ $comment->user_name }}:</strong> {{ $comment->comment }}</p>
                            @endforeach
                        </div>
                        <form class="cx-comment-form" data-file-id="{{ $file->id }}" style="display:flex;gap:.4rem">
                            <input type="hidden" name="user_name" value="{{ $handle }}">
                            <input type="text" name="comment" class="cx-input" placeholder="add comment…" style="padding:.5rem .7rem;font-size:.8rem" maxlength="255" required>
                            <button type="submit" class="cx-btn" style="padding:.5rem .8rem;font-size:.7rem">Send</button>
                        </form>
                    </div>
                </article>
            @endforeach
        </div>
    @endif
@endsection

@push('scripts')
<script>
(function () {
    const csrf = document.querySelector('meta[name=csrf-token]').content;
    document.querySelectorAll('.cx-comment-form').forEach((form) => {
        form.addEventListener('submit', async (e) => {
            e.preventDefault();
            const fileId = form.dataset.fileId;
            const body = new FormData(form);
            try {
                const res = await fetch(`{{ url('datavault/add-comment') }}/${fileId}`, {
                    method: 'POST',
                    headers: { 'X-CSRF-TOKEN': csrf, 'X-Requested-With': 'XMLHttpRequest' },
                    body,
                });
                if (!res.ok) throw new Error();
                const data = await res.json();
                const p = document.createElement('p');
                p.style.fontSize = '.8rem';
                p.innerHTML = '<strong style="color:var(--cx-cyan)"></strong> ';
                p.querySelector('strong').textContent = data.user_name + ':';
                p.appendChild(document.createTextNode(' ' + data.comment));
                form.closest('article').querySelector('[data-comments]').appendChild(p);
                form.reset();
                window.cxToast('Comment posted', 'success');
            } catch (err) {
                window.cxToast('Comment failed', 'error');
            }
        });
    });
})();
</script>
@endpush
