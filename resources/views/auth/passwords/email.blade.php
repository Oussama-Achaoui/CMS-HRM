@extends('layouts.auth')

@section('title', 'Mot de passe oublié')

@section('content')
    <section class="workspace-login-form workspace-recovery" aria-labelledby="recovery-heading">
        <a class="workspace-brand" href="{{ route('home') }}">
            <img src="{{ asset('images/workspace-mark.png') }}" width="40" height="40" alt="">
            <span>CodeUp<small>CMS et RH</small></span>
        </a>
        <h1 id="recovery-heading">Mot de passe oublié ?</h1>
        <p>Saisissez votre adresse e-mail pour demander un lien de réinitialisation.</p>

        @if (session('status'))
            <p class="workspace-notice" role="status">{{ session('status') }}</p>
        @endif

        <form method="post" action="{{ route('password.email') }}">
            @csrf
            <div class="workspace-field">
                <label for="email">Adresse e-mail</label>
                <input class="workspace-input" id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" required @error('email') aria-invalid="true" aria-describedby="email-error" @enderror>
                @error('email')
                    <p id="email-error" class="workspace-error" role="alert">{{ $message }}</p>
                @enderror
            </div>
            <button class="workspace-button" type="submit">Envoyer le lien</button>
        </form>
        <a class="workspace-text-link workspace-login-footer" href="{{ route('login') }}"><i class="ph ph-arrow-left" aria-hidden="true"></i> Retour à la connexion</a>
    </section>
@endsection
