@extends('layouts.admin')
@section('title', 'Navigation du site')

@section('content')
    <header class="workspace-directory-heading"><div><h1>Navigation du site</h1><p>Ajoutez des liens vers vos pages et ressources publiques.</p></div><a class="workspace-button" href="{{ route('menu.create') }}"><i class="ph ph-plus" aria-hidden="true"></i> Ajouter un lien</a></header>
    <section class="workspace-directory">
        @if ($menus->count())
            <div class="table-responsive" tabindex="0" aria-label="Liens de navigation">
                <table class="table"><thead><tr><th scope="col">Libellé</th><th scope="col">Adresse</th><th scope="col">Langue</th><th scope="col">Ordre</th></tr></thead>
                    <tbody>@foreach ($menus as $link)<tr><th scope="row"><a href="{{ route('menu.edit', $link) }}">{{ $link->name }}</a></th><td>{{ $link->link }}</td><td>{{ $link->language?->name ?? 'Toutes' }}</td><td>{{ $link->order }}</td></tr>@endforeach</tbody>
                </table>
            </div>
            {{ $menus->links('pagination::bootstrap-4') }}
        @else
            <div class="workspace-empty"><h2>Aucun lien personnalisé</h2><p>Les rubriques principales sont déjà accessibles depuis le site.</p></div>
        @endif
    </section>
@endsection
