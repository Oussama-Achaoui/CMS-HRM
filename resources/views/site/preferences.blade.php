@extends('layouts.admin')
@section('title', 'Identité du site')

@section('content')
    <header class="workspace-directory-heading"><div><h1>Identité du site</h1><p>Modifiez le nom et la présentation affichés sur le site public.</p></div><a class="workspace-secondary" href="{{ route('home') }}">Voir l’accueil</a></header>
    <section class="workspace-panel">
        <form method="post" class="workspace-form" action="{{ route('setting.update') }}">
            @csrf @method('PUT')
            @include('includes.workspace-input', ['name' => 'title', 'label' => 'Nom du site', 'value' => $site->title, 'required' => true, 'maxlength' => 100])
            @include('includes.workspace-input', ['name' => 'about_title', 'label' => 'Titre d’accueil', 'value' => strip_tags($intro->about_title), 'required' => true, 'maxlength' => 160])
            <div class="workspace-field"><label for="about_description">Présentation du site</label><textarea class="workspace-input" name="about_description" id="about_description" rows="5" maxlength="500" required>{{ old('about_description', strip_tags($intro->about_description)) }}</textarea></div>
            <button class="workspace-button" type="submit">Enregistrer les réglages</button>
        </form>
    </section>
@endsection
