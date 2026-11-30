@extends('site.layout')
@section('title', 'Page introuvable')

@section('content')
    <section class="site-container site-content">
        <header class="site-page-heading"><h1>Page introuvable</h1><p>Vérifiez l’adresse ou revenez à l’accueil.</p></header>
        <a class="workspace-button" href="{{ route('home') }}">Revenir à l’accueil <i class="ph ph-arrow-right" aria-hidden="true"></i></a>
    </section>
@endsection
