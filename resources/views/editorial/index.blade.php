@extends('layouts.admin')
@php $label = $section === 'post' ? 'Articles' : 'Pages'; @endphp
@section('title', $label)

@section('content')
    <div class="workspace-page">
        <header class="workspace-directory-heading"><div><h1>{{ $label }}</h1><p>Retrouvez les brouillons et les contenus visibles sur votre site.</p></div>
            <a class="workspace-button" href="{{ route($section.'.create') }}"><i class="ph ph-plus" aria-hidden="true"></i> {{ $section === 'post' ? 'Nouvel article' : 'Nouvelle page' }}</a>
        </header>
        <section class="workspace-directory" aria-label="{{ $label }}">
            <nav class="workspace-tabs" aria-label="Filtrer les contenus">
                @foreach (['' => 'Tous', 'draft' => 'Brouillons', 'published' => 'Publiés'] as $key => $filter)
                    <a href="{{ route($section.'.index', $key ? ['status' => $key] : []) }}" @if (($status ?? '') === $key) aria-current="page" @endif>{{ $filter }}</a>
                @endforeach
            </nav>
            @if ($entries->count())
                <div class="table-responsive" tabindex="0" aria-label="Liste des contenus"><table class="table">
                    <thead><tr><th scope="col">Titre</th><th scope="col">Statut</th><th scope="col">Modifié le</th><th scope="col"><span class="sr-only">Actions</span></th></tr></thead>
                    <tbody>@foreach ($entries as $entry)
                        <tr><th scope="row"><a href="{{ route($section.'.edit', $entry) }}">{{ $entry->title }}</a></th>
                            <td><span class="workspace-status" data-status="{{ $entry->published_at ? 'published' : 'draft' }}">{{ $entry->published_at ? 'Publié' : 'Brouillon' }}</span></td>
                            <td>{{ $entry->updated_at?->format('d/m/Y') ?? '—' }}</td>
                            <td><a class="workspace-text-link" href="{{ route($section.'.preview', $entry) }}">Aperçu <i class="ph ph-arrow-up-right" aria-hidden="true"></i></a></td></tr>
                    @endforeach</tbody>
                </table></div>
                {{ $entries->links('pagination::bootstrap-4') }}
            @else
                <div class="workspace-empty"><span class="workspace-icon"><i class="ph ph-files" aria-hidden="true"></i></span><h2>Aucun contenu à afficher</h2><p>Créez un contenu ou sélectionnez un autre filtre.</p></div>
            @endif
        </section>
    </div>
@endsection
