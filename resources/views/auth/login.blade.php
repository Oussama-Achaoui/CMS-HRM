@extends('layouts.auth')

@section('title', 'Connexion')

@section('content')
    <div class="workspace-login">
        <section class="workspace-login-form" aria-labelledby="login-heading">
            <a class="workspace-brand" href="{{ route('home') }}">
                <img src="{{ asset('images/workspace-mark.png') }}" width="40" height="40" alt="">
                <span>CodeUp<small>CMS et RH</small></span>
            </a>

            <h1 id="login-heading">Connexion</h1>
            <p>Accédez à votre espace de travail CodeUp.</p>

            @if (session('status'))
                <p class="workspace-notice" role="status">{{ session('status') }}</p>
            @endif

            <form method="post" action="{{ route('login') }}">
                @csrf

                <div class="workspace-field">
                    <label for="email">Adresse e-mail</label>
                    <input class="workspace-input" id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="username" required @error('email') aria-invalid="true" aria-describedby="email-error" @enderror>
                    @error('email')
                        <p id="email-error" class="workspace-error" role="alert">{{ $message }}</p>
                    @enderror
                </div>

                <div class="workspace-field">
                    <div class="workspace-field-heading">
                        <label for="password">Mot de passe</label>
                        @if (Route::has('password.request'))
                            <a class="workspace-text-link" href="{{ route('password.request') }}">Mot de passe oublié ?</a>
                        @endif
                    </div>
                    <input class="workspace-input" id="password" name="password" type="password" autocomplete="current-password" required @error('password') aria-invalid="true" aria-describedby="password-error" @enderror>
                    @error('password')
                        <p id="password-error" class="workspace-error" role="alert">{{ $message }}</p>
                    @enderror
                </div>

                <label class="workspace-remember"><input type="checkbox" name="remember" {{ old('remember') ? 'checked' : '' }}> Rester connecté</label>
                <button class="workspace-button" type="submit">Se connecter <i class="ph ph-arrow-right" aria-hidden="true"></i></button>
            </form>

            @if (Route::has('register'))
                <p class="workspace-login-footer">Vous découvrez CodeUp ? <a href="{{ route('register') }}">Créer un compte</a></p>
            @else
                <a class="workspace-text-link workspace-login-footer" href="{{ route('home') }}"><i class="ph ph-arrow-left" aria-hidden="true"></i> Retour au site</a>
            @endif
        </section>

        <aside class="workspace-login-aside" aria-labelledby="workspace-intro">
            <div class="workspace-login-art" aria-hidden="true"><span></span><span></span><span></span><span></span><i class="ph ph-selection-all"></i></div>
            <div class="workspace-login-aside-copy">
                <h2 id="workspace-intro">Vos équipes et vos contenus au même endroit.</h2>
                <p>Gérez les dossiers du personnel, suivez les congés et publiez les contenus de votre site.</p>
            </div>
        </aside>
    </div>
@endsection
