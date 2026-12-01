@extends('site.layout')
@section('title', 'À propos')

@section('content')
    <section class="site-container site-hero">
        <div class="site-hero-copy">
            <span class="site-kicker"><i class="ph ph-buildings" aria-hidden="true"></i> CodeUp</span>
            <h1>À propos de CodeUp</h1>
            <p>{{ $intro?->about_description ? strip_tags($intro->about_description) : 'CodeUp réunit des outils de publication web et de gestion du personnel pour les organisations qui souhaitent gérer leurs activités au quotidien depuis un espace commun.' }}</p>
            <a class="workspace-button" href="{{ route('contact') }}">Nous contacter <i class="ph ph-arrow-right" aria-hidden="true"></i></a>
        </div>
        <figure class="site-hero-image"><img src="{{ asset('img/about.jpg') }}" width="1024" height="768" alt="Une équipe échange autour d’une table de réunion"></figure>
    </section>
@endsection
