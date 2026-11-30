@php
    $siteName = \App\Models\Setting::query()->value('title') ?: 'CodeUp';
    $language = \App\Models\Language::where('code', session('lang'))->first() ?? \App\Models\Language::where('is_default', 1)->first();
    $publicPages = \App\Models\Page::published()->where(fn ($query) => $query->whereNull('language_id')->orWhere('language_id', $language?->id))->orderBy('title')->limit(8)->get(['title', 'slug']);
    $extraLinks = \App\Models\Menu::where(fn ($query) => $query->whereNull('language_id')->orWhere('language_id', $language?->id))->orderBy('order')->limit(6)->get()->filter(fn ($link) => \App\Models\Menu::isPublicLink($link->link));
    $nav = ['home' => 'Accueil', 'about' => 'À propos', 'services' => 'Services', 'portfolio' => 'Réalisations', 'blog' => 'Journal', 'contact' => 'Contact'];
@endphp
<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="@yield('description', 'CodeUp réunit la publication de votre site et la gestion de vos équipes.')">
    @if ($preview ?? false)<meta name="robots" content="noindex, nofollow">@endif
    <title>@yield('title', 'Accueil') · {{ $siteName }}</title>
    <link rel="icon" href="{{ asset('images/codeup-favicon.png') }}" type="image/png" sizes="32x32">
    <link rel="stylesheet" href="{{ asset('css/workspace.css') }}">
    <link rel="stylesheet" href="{{ asset('css/site.css') }}">
    <link rel="stylesheet" href="{{ asset('css/modules.css') }}">
</head>
<body class="workspace public-site">
    <a class="workspace-skip" href="#main-content">Aller au contenu</a>
    <header class="site-header">
        <div class="site-container site-header-inner">
            <a class="workspace-brand" href="{{ route('home') }}">
                <img src="{{ asset('images/codeup-logo.png') }}" width="40" height="40" alt="">
                <span>{{ $siteName }}</span>
            </a>
            <nav class="site-nav" aria-label="Navigation du site">
                @foreach ($nav as $route => $text)
                    <a href="{{ route($route) }}" @if (request()->routeIs($route)) aria-current="page" @endif>{{ $text }}</a>
                @endforeach
                @foreach ($extraLinks as $link)<a href="{{ $link->link }}">{{ $link->name }}</a>@endforeach
            </nav>
            <a class="site-login" href="{{ auth()->check() ? route('dashboard.index') : route('demo') }}">
                <i class="ph ph-user-circle" aria-hidden="true"></i> <span>Espace équipe</span>
            </a>
            <details class="site-mobile-nav">
                <summary aria-label="Navigation du site"><i class="ph ph-list" aria-hidden="true"></i></summary>
                <nav aria-label="Navigation mobile">
                    @foreach ($nav as $route => $text)
                        <a href="{{ route($route) }}" @if (request()->routeIs($route)) aria-current="page" @endif>{{ $text }}</a>
                    @endforeach
                    @foreach ($extraLinks as $link)<a href="{{ $link->link }}">{{ $link->name }}</a>@endforeach
                </nav>
            </details>
        </div>
    </header>
    <main id="main-content" tabindex="-1">@yield('content')</main>
    <footer class="site-footer">
        <div class="site-container site-footer-inner">
            <a class="workspace-brand" href="{{ route('home') }}">
                <img src="{{ asset('images/codeup-logo.png') }}" width="40" height="40" alt="">
                <span>{{ $siteName }}<small>Site et espace de travail</small></span>
            </a>
            <nav aria-label="Pied de page">
                <a href="{{ route('pricing') }}">Offres</a>
                <a href="{{ route('contact') }}">Contact</a>
                @guest <a href="{{ route('login') }}">Connexion</a> @endguest
                @foreach ($publicPages as $page)
                    <a href="{{ route('site.page', $page->slug) }}">{{ $page->title }}</a>
                @endforeach
            </nav>
            <small>© {{ date('Y') }} {{ $siteName }}</small>
        </div>
    </footer>
</body>
</html>
