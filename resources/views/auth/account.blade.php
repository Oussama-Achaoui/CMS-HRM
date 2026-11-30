@extends('layouts.admin')
@section('title', 'Mon compte')

@section('content')
    <header class="workspace-directory-heading"><div><h1>Mon compte</h1><p>{{ auth()->user()->name }} · {{ auth()->user()->email }}</p></div></header>
    <section class="workspace-panel">
        <header class="workspace-section-heading"><h2>Modifier mon mot de passe</h2></header>
        @if (session('status') === 'password-updated')<p class="workspace-notice" role="status">Votre mot de passe a été mis à jour.</p>@endif
        @if ($errors->updatePassword->any())
            <div class="workspace-error-region" role="alert"><ul>@foreach ($errors->updatePassword->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
        @endif
        <form class="workspace-form" method="post" action="{{ route('user-password.update') }}">
            @csrf @method('PUT')
            @include('includes.workspace-input', ['name' => 'current_password', 'label' => 'Mot de passe actuel', 'type' => 'password', 'required' => true, 'autocomplete' => 'current-password'])
            @include('includes.workspace-input', ['name' => 'password', 'label' => 'Nouveau mot de passe', 'type' => 'password', 'required' => true, 'autocomplete' => 'new-password', 'minlength' => 12])
            @include('includes.workspace-input', ['name' => 'password_confirmation', 'label' => 'Confirmer le mot de passe', 'type' => 'password', 'required' => true, 'autocomplete' => 'new-password', 'minlength' => 12])
            <button class="workspace-button" type="submit">Enregistrer le mot de passe</button>
        </form>
    </section>
@endsection
