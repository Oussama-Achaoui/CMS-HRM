@extends('site.layout')
@section('title', 'Site web et gestion d’équipe')

@section('content')
    <section class="site-container site-hero">
        <div class="site-hero-copy">
            <span class="site-kicker"><i class="ph ph-squares-four" aria-hidden="true"></i> Publication web et ressources humaines</span>
            <h1>{{ $intro?->about_title ? strip_tags($intro->about_title) : 'Votre site et vos équipes au même endroit.' }}</h1>
            <p>{{ $intro?->about_description ? strip_tags($intro->about_description) : 'Publiez les contenus de votre organisation et donnez à vos équipes un espace pour gérer leurs congés et leurs documents.' }}</p>
            <div class="site-hero-actions">
                <a class="workspace-button" href="{{ auth()->check() ? route('dashboard.index') : route('demo') }}">{{ auth()->check() ? 'Accéder à l’espace' : 'Essayer la démo' }} <i class="ph ph-arrow-up-right" aria-hidden="true"></i></a>
                <a class="workspace-text-link" href="{{ route('contact') }}">Contacter CodeUp <i class="ph ph-arrow-right" aria-hidden="true"></i></a>
            </div>
        </div>
        <figure class="site-hero-image">
            <img src="{{ asset('img/about.jpg') }}" width="1024" height="768" alt="Une équipe échange autour d’une table de réunion">
        </figure>
    </section>

    <section class="site-capabilities" aria-labelledby="capabilities">
        <div class="site-container">
            <header class="site-section-heading">
                <h2 id="capabilities">Publiez et gérez votre équipe</h2>
            </header>
            <div class="site-capability-grid">
                <article class="site-capability">
                    <span class="workspace-icon"><i class="ph ph-browser" aria-hidden="true"></i></span>
                    <h3>Un site que vous pouvez mettre à jour</h3>
                    <p>Préparez une page ou un article, consultez son aperçu et choisissez quand le publier. Retrouvez vos images dans une médiathèque commune.</p>
                    <a class="workspace-text-link" href="{{ route('blog') }}">Voir le journal <i class="ph ph-arrow-right" aria-hidden="true"></i></a>
                </article>
                <article class="site-capability site-capability-accent">
                    <span class="workspace-icon"><i class="ph ph-users" aria-hidden="true"></i></span>
                    <h3>Un espace pour vos équipes</h3>
                    <p>Centralisez les fiches et les documents du personnel. Les employés suivent leurs demandes de congé depuis leur compte.</p>
                    <a class="workspace-text-link" href="{{ route('demo') }}">Explorer l’espace équipe <i class="ph ph-arrow-right" aria-hidden="true"></i></a>
                </article>
            </div>
        </div>
    </section>

    @if ($posts->isNotEmpty())
        <section class="site-container site-content" aria-labelledby="journal-heading">
            <header class="site-section-heading"><h2 id="journal-heading">Derniers articles</h2><a class="workspace-text-link" href="{{ route('blog') }}">Consulter le journal <i class="ph ph-arrow-right" aria-hidden="true"></i></a></header>
            <div class="site-list">
                @foreach ($posts as $post)
                    <a href="{{ route('site.post', $post->slug) }}"><span><small>{{ $post->published_at?->format('d/m/Y') }}</small><strong>{{ $post->title }}</strong></span><i class="ph ph-arrow-up-right" aria-hidden="true"></i></a>
                @endforeach
            </div>
        </section>
    @endif
@endsection
