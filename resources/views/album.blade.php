@extends('layout')

@section('css')
<link rel="stylesheet" href="{{ asset('css/album.css') }}">
@endsection

@section('content')
<div class="album-page">
    <a href="/albums" class="album-back">← Retour aux albums</a>

    <h1 class="album-title">{{ $album->titre }}</h1>

    <div class="modal-backdrop">
        <div class="largephoto">
            <img src="" alt="">
        </div>
    </div>

    <div class="photos">
        @forelse ($photos as $photo)
            <div class="photo">
                <img src="{{ asset($photo->url) }}" alt="{{ $photo->titre }}">
                <h3>{{ $photo->titre }}</h3>
                <p>Note : {{ $photo->note }}</p>
            </div>
        @empty
            <p>Aucune photo dans cet album.</p>
        @endforelse
    </div>
</div>

<script>
    let modal = document.querySelector('.modal-backdrop');
    let modalimg = document.querySelector('.largephoto img');

    document.querySelectorAll('.photo img').forEach(img => {
        img.onclick = function() {
            modalimg.src = this.src;
            modal.classList.add('active');
        };
    });

    modal.onclick = function() {
        modal.classList.remove('active');
    };
</script>
@endsection