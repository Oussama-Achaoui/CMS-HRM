@extends('layouts.admin')
@section('title', 'Médiathèque')

@section('content')
    <header class="workspace-directory-heading"><div><h1>Médiathèque</h1><p>Importez les images destinées au site public.</p></div></header>
    <section class="workspace-panel">
        <form class="workspace-form" enctype="multipart/form-data" method="post" action="{{ route('media.store') }}">
            @csrf
            @include('includes.workspace-input', ['name' => 'file', 'label' => 'Fichier image', 'type' => 'file', 'required' => true, 'accept' => 'image/jpeg,image/png,image/gif,image/webp'])
            <p class="workspace-form-hint">JPG, PNG, GIF ou WebP, jusqu’à 8 Mo.</p>
            <button class="workspace-button" type="submit">Ajouter l’image</button>
        </form>
    </section>
    @if ($photos->count())
        <section class="workspace-section">
            <header class="workspace-section-heading"><h2>Images disponibles</h2></header>
            <div class="workspace-media-grid">
                @foreach ($photos as $photo)
                    <figure class="workspace-media-item">
                        <img src="{{ asset('images/media/'.$photo->file) }}" alt="" loading="lazy">
                        <figcaption>
                            <a href="{{ asset('images/media/'.$photo->file) }}">Ouvrir l’image</a>
                            <form method="post" action="{{ route('media.destroy', $photo) }}" data-confirm="Supprimer cette image ?">@csrf @method('DELETE')<button class="workspace-secondary workspace-danger" type="submit">Supprimer</button></form>
                        </figcaption>
                    </figure>
                @endforeach
            </div>
            {{ $photos->links('pagination::bootstrap-4') }}
        </section>
    @endif
@endsection
