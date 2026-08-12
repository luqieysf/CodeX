@extends('layouts.apps')

@section('content')
<div class="container preview">
    <h2>Preview: {{ $file->name }}</h2>

    @if(in_array($file->type, ['png','jpg','jpeg','gif']))
        <img src="{{ asset('storage/'.$file->path) }}">
    @elseif($file->type == 'pdf')
        <embed src="{{ asset('storage/'.$file->path) }}" type="application/pdf" height="500">
    @elseif(in_array($file->type, ['mp3','wav']))
        <audio controls>
            <source src="{{ asset('storage/'.$file->path) }}">
        </audio>
    @else
        <p>File type not previewable. <a href="{{ asset('storage/'.$file->path) }}" target="_blank">Download</a></p>
    @endif

    <p>Version: {{ $file->version }}</p>
    <p>Uploaded by: {{ $file->user->name ?? 'Unknown' }} ({{ $file->role ?? 'Member' }})</p>
</div>
@endsection