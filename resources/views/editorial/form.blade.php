@extends('layouts.admin')
@php $label = $entry->exists ? 'Modifier le contenu' : ($section === 'post' ? 'Nouvel article' : 'Nouvelle page'); @endphp
@section('title', $label)

@section('content')
    <header class="workspace-directory-heading">
        <div><a class="workspace-text-link mb-2" href="{{ route($section.'.index') }}"><i class="ph ph-arrow-left" aria-hidden="true"></i> {{ $section === 'post' ? 'Articles' : 'Pages' }}</a><h1>{{ $label }}</h1></div>
        @if ($entry->exists)<a class="workspace-secondary" href="{{ route($section.'.preview', $entry) }}">Voir l’aperçu <i class="ph ph-arrow-up-right" aria-hidden="true"></i></a>@endif
    </header>
    <section class="workspace-panel">
        <form method="post" class="workspace-form" action="{{ $entry->exists ? route($section.'.update', $entry) : route($section.'.store') }}">
            @csrf
            @if ($entry->exists) @method('PUT') @endif
            <div class="workspace-form-grid">
                @include('includes.workspace-input', ['name' => 'title', 'label' => 'Titre', 'value' => $entry->title, 'maxlength' => 180, 'required' => true])
                @include('includes.workspace-input', ['name' => 'slug', 'label' => 'Adresse de la publication', 'value' => $entry->slug, 'maxlength' => 140, 'required' => true])
            </div>
            <div class="workspace-form-grid">
                <div class="workspace-field"><label for="language_id">Langue</label><select name="language_id" id="language_id" class="workspace-input" required>
                    @foreach ($languages as $language)<option value="{{ $language->id }}" @selected((int) old('language_id', $entry->language_id ?? $languages->first()?->id) === $language->id)>{{ $language->name }}</option>@endforeach
                </select></div>
                <div class="workspace-field"><label for="publication">Visibilité</label><select name="publication" id="publication" class="workspace-input">
                    <option value="draft" @selected(old('publication', $entry->published_at ? 'published' : 'draft') === 'draft')>Brouillon</option>
                    <option value="published" @selected(old('publication', $entry->published_at ? 'published' : 'draft') === 'published')>Publié sur le site</option>
                </select></div>
            </div>
            <div class="workspace-field"><label for="body">Contenu</label>
                <div class="workspace-editor-toolbar" aria-label="Mise en forme">
                    <button class="workspace-secondary" type="button" data-editor-insert="strong">Gras</button>
                    <button class="workspace-secondary" type="button" data-editor-insert="em">Italique</button>
                    <button class="workspace-secondary" type="button" data-editor-insert="h2">Intertitre</button>
                    <button class="workspace-secondary" type="button" data-editor-insert="p">Paragraphe</button>
                </div>
                <textarea class="workspace-input workspace-editor-body" id="body" name="body" rows="12" maxlength="40000" required>{{ old('body', $entry->body) }}</textarea>
                <p class="workspace-form-hint">Sélectionnez un passage pour le mettre en forme, puis enregistrez et ouvrez l’aperçu.</p>
            </div>
            <div class="workspace-form-grid">
                <div class="workspace-field"><label for="photo_id">Image de couverture</label><select id="photo_id" name="photo_id" class="workspace-input"><option value="">Aucune</option>
                    @foreach ($photos as $photo)<option value="{{ $photo->id }}" @selected((int) old('photo_id', $entry->photo_id) === $photo->id)>{{ $photo->label ?: $photo->file }}</option>@endforeach
                </select><p class="workspace-form-hint"><a href="{{ route('media.index') }}">Ouvrir la médiathèque</a></p></div>
                @if ($section === 'post')
                    <div class="workspace-field"><label for="category_id">Catégorie</label><select id="category_id" name="category_id" class="workspace-input"><option value="">Aucune</option>
                        @foreach ($categories as $category)<option value="{{ $category->id }}" @selected((int) old('category_id', $entry->category_id) === $category->id)>{{ $category->name }}</option>@endforeach
                    </select></div>
                @endif
            </div>
            <details><summary class="workspace-secondary">Référencement <i class="ph ph-caret-down" aria-hidden="true"></i></summary>
                <div class="workspace-form-grid mt-3">
                    @include('includes.workspace-input', ['name' => 'meta_title', 'label' => 'Titre de référencement', 'value' => $entry->meta_title, 'maxlength' => 180])
                    @include('includes.workspace-input', ['name' => 'meta_description', 'label' => 'Description de référencement', 'value' => $entry->meta_description, 'maxlength' => 255])
                </div>
            </details>
            <button class="workspace-button" type="submit">Enregistrer le contenu</button>
        </form>
        @if ($entry->exists)
            <form class="mt-4" method="post" action="{{ route($section.'.destroy', $entry) }}" data-confirm="Supprimer ce contenu ?">@csrf @method('DELETE')
                <button class="workspace-secondary workspace-danger" type="submit">Supprimer le contenu</button>
            </form>
        @endif
    </section>
@endsection
