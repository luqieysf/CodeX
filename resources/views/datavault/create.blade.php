@extends('layouts.apps')

@section('content')
<div class="cyber-container upload-page">
    <!-- Background Effects -->
    <div class="matrix-bg"></div>
    <div class="cyber-grid"></div>
    <div class="scanlines"></div>
    
    <div class="container upload-page">
        <h2 class="neon-title">📤 Upload to Data Vault</h2>
        <p class="section-subtitle">
            Share knowledge with your team. One file at a time.
        </p>

        <div class="upload-card" id="dropArea">
            <div class="upload-icon">⚡</div>

            <form action="{{ route('datavault.store') }}" method="POST" enctype="multipart/form-data" id="uploadForm">
                @csrf

                <!-- File Input -->
                <label class="file-label">
                    Choose File
                    <input type="file" name="file" id="fileInput" required hidden>
                </label>
                <p id="fileName" class="file-name">No file selected</p>

                <!-- Description Input -->
                <label class="file-label" style="margin-top:15px; display:block;">
                    File Description
                    <textarea name="description" id="fileDescription"
                        placeholder="Add a short description..."
                        rows="4"
                    ></textarea>
                </label>

                <!-- Progress Bar -->
                <div class="progress-bar">
                    <div class="progress"></div>
                </div>

                <!-- Preview -->
                <div id="previewContainer"></div>
                <div id="descriptionPreview"></div>

                <button type="submit" class="upload-btn">
                    <span>⚡</span> Upload File
                </button>
            </form>

            <div class="upload-tips" id="dynamicTip">
                <p>💡 Tip:</p>
                <ul>
                    <li>PDF for documents</li>
                    <li>Images for visuals</li>
                    <li>Audio for briefings</li>
                </ul>
            </div>
        </div>

        <!-- Recent Uploads -->
        <div class="recent-uploads">
            <h3 class="section-subtitle" style="text-align:left; margin-bottom:20px;">📂 Recent Uploads</h3>

            <input type="text" id="searchFiles" class="input-cyber" placeholder="Search recent uploads...">

            @if($recentFiles->isEmpty())
                <p style="color:var(--neon-purple); text-align:center;">No recent uploads yet</p>
            @else
                <div class="recent-grid" id="recentGrid">
                    @foreach($recentFiles as $file)
                    <div class="recent-file-card {{ strtolower($file->role) }}">
                        <span class="role-badge">{{ strtoupper($file->role) }}</span>
                        <p>{{ $file->name }} (v{{ $file->version }})</p>
                        @if($file->description)
                            <p style="font-size:12px; color:var(--neon-blue);">{{ $file->description }}</p>
                        @endif
                        <div class="file-actions">
                            <a href="{{ asset($file->path) }}" class="download-btn" download>⬇ Download</a>
                        </div>
                    </div>
                    @endforeach
                </div>
            @endif
        </div>

        <div class="quote-box" id="quoteBox">
            <p>💬 "Knowledge shared is power doubled!"</p>
        </div>

        <a href="{{ route('datavault.index') }}" class="back-btn-cyber">
            ← Back to Vault
        </a>
    </div>
</div>

<script>
// File input display
const fileInput = document.getElementById('fileInput');
const fileNameEl = document.getElementById('fileName');
const progressBar = document.querySelector('.progress');
const descriptionInput = document.getElementById('fileDescription');
const descriptionPreview = document.getElementById('descriptionPreview');
const dropArea = document.getElementById('dropArea');

fileInput.addEventListener('change', handleFileSelect);
descriptionInput.addEventListener('input', updateDescriptionPreview);

function handleFileSelect(e){
    const file = fileInput.files[0];
    fileNameEl.innerText = file?.name || 'No file selected';

    progressBar.style.width = '100%';
    setTimeout(() => progressBar.style.width = '0', 1500);

    showPreview(file);
}

// Update description preview live
function updateDescriptionPreview(){
    descriptionPreview.innerText = descriptionInput.value ? '📝 ' + descriptionInput.value : '';
}

// Drag & drop
['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
    dropArea.addEventListener(eventName, preventDefaults, false);
});

function preventDefaults(e) {
    e.preventDefault();
    e.stopPropagation();
}

['dragenter', 'dragover'].forEach(eventName => {
    dropArea.addEventListener(eventName, highlight, false);
});

['dragleave', 'drop'].forEach(eventName => {
    dropArea.addEventListener(eventName, unhighlight, false);
});

function highlight(e) {
    dropArea.classList.add('drag-over');
}

function unhighlight(e) {
    dropArea.classList.remove('drag-over');
}

dropArea.addEventListener('drop', handleDrop, false);

function handleDrop(e) {
    const dt = e.dataTransfer;
    const files = dt.files;
    fileInput.files = files;
    handleFileSelect();
}

// Live preview
function showPreview(file){
    const container = document.getElementById('previewContainer');
    container.innerHTML = '';
    if(!file) return;
    const ext = file.name.split('.').pop().toLowerCase();

    if(['png','jpg','jpeg','gif'].includes(ext)){
        const img = document.createElement('img');
        img.src = URL.createObjectURL(file);
        img.style.maxWidth = '100%';
        container.appendChild(img);
    } else if(ext === 'mp3'){
        const audio = document.createElement('audio');
        audio.src = URL.createObjectURL(file);
        audio.controls = true;
        audio.style.width = '100%';
        container.appendChild(audio);
    } else if(ext === 'pdf'){
        const iframe = document.createElement('iframe');
        iframe.src = URL.createObjectURL(file);
        iframe.style.width = '100%';
        iframe.style.height = '200px';
        container.appendChild(iframe);
    }
}

// Search/filter recent uploads
document.getElementById('searchFiles').addEventListener('input', e => {
    const q = e.target.value.toLowerCase();
    document.querySelectorAll('#recentGrid .recent-file-card').forEach(card => {
        const text = card.querySelector('p').innerText.toLowerCase();
        card.style.display = text.includes(q) ? 'block' : 'none';
    });
});

// Dynamic quotes
const quotes = [
    '💬 "Knowledge shared is power doubled!"',
    '💬 "Upload. Share. Conquer."',
    '💬 "Teamwork makes the dream work."',
    '💬 "Data is the new fuel."',
    '💬 "Organize your knowledge like a hacker."'
];
const quoteBox = document.getElementById('quoteBox');
quoteBox.querySelector('p').innerText = quotes[Math.floor(Math.random() * quotes.length)];
</script>
@endsection