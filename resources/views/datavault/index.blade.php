@extends('layouts.apps')

@section('content')
<div class="cyber-container upload-page">
    <!-- Background Effects -->
    <div class="matrix-bg"></div>
    <div class="cyber-grid"></div>
    <div class="scanlines"></div>

    <div class="upload-page">
        <h2 class="neon-title">DATA VAULT</h2>
        <p class="section-subtitle">
            Welcome to Codex Data Vault. Browse files, preview, and comment in your team.
        </p>

        <div class="upload-btn-container">
            <a href="{{ route('datavault.create') }}" class="upload-btn">
                <span>📤</span> Upload File
            </a>
        </div>

        <div class="feed">
            @foreach($files as $file)
            <div class="file-card {{ strtolower($file->role) }}">
                <div class="file-header">
                    <span class="role-badge">{{ strtoupper($file->role) }}</span>
                    <p>{{ $file->user_name }}</p>
                </div>

                <div class="file-preview">
                    @if(in_array($file->type,['jpg','png','gif','jpeg']))
                        <img src="{{ asset($file->path) }}" alt="{{ $file->name }}">
                    @elseif($file->type=='mp4')
                        <video controls>
                            <source src="{{ asset($file->path) }}" type="video/mp4">
                        </video>
                    @elseif($file->type=='mp3')
                        <audio controls>
                            <source src="{{ asset($file->path) }}" type="audio/mpeg">
                        </audio>
                    @else
                        <p>{{ $file->name }}</p>
                    @endif
                </div>

                @if($file->description)
                <div class="file-description">
                    📝 {{ $file->description }}
                </div>
                @endif

                <div class="file-actions">
                    <a href="{{ asset($file->path) }}" class="cyber-btn" download>
                        <span>⬇</span> Download
                    </a>
                    <form action="{{ route('datavault.destroy',$file->id) }}" method="POST" class="delete-form">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="cyber-btn delete-btn">
                            <span>🗑</span> Delete
                        </button>
                    </form>
                </div>

                <div class="comments-section">
                    @foreach($file->comments as $comment)
                        <p><strong>{{ $comment->user_name }}:</strong> {{ $comment->comment }}</p>
                    @endforeach

                    {{-- Live Comment Form --}}
                    <form class="add-comment-form" data-file-id="{{ $file->id }}">
                        @csrf
                        <input type="text" name="user_name" placeholder="Your name" class="input-cyber" required>
                        <input type="text" name="comment" placeholder="Add comment..." class="input-cyber" required>
                        <button type="submit" class="btn-cyber">Add Comment</button>
                    </form>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('.add-comment-form').forEach(form => {
        form.addEventListener('submit', async e => {
            e.preventDefault();

            const fileId = form.dataset.fileId;
            const formData = new FormData(form);
            formData.append('_token', document.querySelector('meta[name="csrf-token"]').content);

            try {
                const res = await fetch(`{{ url('datavault/add-comment') }}/${fileId}`, {
                    method: 'POST',
                    body: formData
                });

                if (!res.ok) throw new Error('Failed to submit comment');

                const data = await res.json();

                // Add new comment above form
                const p = document.createElement('p');
                p.innerHTML = `<strong>${data.user_name}:</strong> ${data.comment}`;
                form.parentElement.insertBefore(p, form);

                form.reset();
            } catch(err) {
                console.error(err);
                alert('Failed to submit comment. Check console.');
            }
        });
    });

    // Delete confirmation
    document.querySelectorAll('.delete-btn').forEach(btn => {
        btn.addEventListener('click', e => {
            if (!confirm('Are you sure you want to delete this file?')) {
                e.preventDefault();
            }
        });
    });
});
</script>
@endsection