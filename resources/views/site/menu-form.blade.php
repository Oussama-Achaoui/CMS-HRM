@extends('layouts.admin')
@php $label = $menu->exists ? 'Modifier le lien' : 'Ajouter un lien'; @endphp
@section('title', $label)

@section('content')
    <header class="workspace-directory-heading"><div><a class="workspace-text-link mb-2" href="{{ route('menu.index') }}"><i class="ph ph-arrow-left" aria-hidden="true"></i> Navigation du site</a><h1>{{ $label }}</h1></div></header>
    <section class="workspace-panel">
        <form class="workspace-form" method="post" action="{{ $menu->exists ? route('menu.update', $menu) : route('menu.store') }}">
            @csrf @if ($menu->exists) @method('PUT') @endif
            @include('includes.workspace-input', ['name' => 'name', 'label' => 'Libellé', 'value' => $menu->name, 'required' => true, 'maxlength' => 80])
            @include('includes.workspace-input', ['name' => 'link', 'label' => 'Adresse', 'value' => $menu->link, 'required' => true, 'maxlength' => 180])
            <p class="workspace-form-hint">Indiquez un chemin comme /journal ou une adresse HTTPS.</p>
            <div class="workspace-field"><label for="language_id">Langue</label><select name="language_id" id="language_id" class="workspace-input">
                <option value="">Toutes</option>
                @foreach ($languages as $language)<option value="{{ $language->id }}" @selected((int) old('language_id', $menu->language_id) === $language->id)>{{ $language->name }}</option>@endforeach
            </select></div>
            @include('includes.workspace-input', ['name' => 'order', 'label' => 'Ordre', 'type' => 'number', 'value' => $menu->order, 'required' => true])
            <button class="workspace-button" type="submit">Enregistrer le lien</button>
        </form>
        @if ($menu->exists)<form class="mt-4" method="post" action="{{ route('menu.destroy', $menu) }}" data-confirm="Retirer ce lien ?">@csrf @method('DELETE')<button class="workspace-secondary workspace-danger" type="submit">Retirer le lien</button></form>@endif
    </section>
@endsection
