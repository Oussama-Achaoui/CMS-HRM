@extends('layouts.auth')
@section('title', 'Configurer CodeUp')

@section('content')
    <section class="workspace-login-form workspace-recovery">
        <a class="workspace-brand" href="{{ route('home') }}"><img src="{{ asset('images/workspace-mark.png') }}" width="40" height="40" alt=""><span>CodeUp<small>CMS et RH</small></span></a>
        <h1>Votre compte administrateur</h1><p>Créez le premier compte pour publier sur le site et gérer les accès de votre équipe.</p>
        @include('includes.workspace-errors')
        <form class="workspace-form" method="post" action="{{ route('workspace.setup.store') }}">
            @csrf
            @include('includes.workspace-input', ['name' => 'token', 'label' => 'Code de configuration', 'type' => 'password', 'required' => true, 'autocomplete' => 'off'])
            @include('includes.workspace-input', ['name' => 'name', 'label' => 'Votre nom', 'required' => true, 'autocomplete' => 'name'])
            @include('includes.workspace-input', ['name' => 'email', 'label' => 'Votre adresse e-mail', 'type' => 'email', 'required' => true, 'autocomplete' => 'email'])
            @include('includes.workspace-input', ['name' => 'password', 'label' => 'Mot de passe', 'type' => 'password', 'required' => true, 'autocomplete' => 'new-password', 'minlength' => 12])
            @include('includes.workspace-input', ['name' => 'password_confirmation', 'label' => 'Confirmer le mot de passe', 'type' => 'password', 'required' => true, 'autocomplete' => 'new-password', 'minlength' => 12])
            <button type="submit" class="workspace-button">Créer mon compte</button>
        </form>
    </section>
    <script src="{{ asset('js/setup.js') }}" defer></script>
@endsection
