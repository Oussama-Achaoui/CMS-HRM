@extends('layouts.admin')

@section('title', 'Vue d’ensemble')

@section('content')
    <div class="workspace-page">
        <header class="workspace-hero">
            <div class="workspace-hero-copy">
                <span class="workspace-kicker"><i class="ph ph-squares-four" aria-hidden="true"></i> Espace de travail</span>
                <h1>Vue d’ensemble</h1>
                <p>{{ $isAdmin ? 'Retrouvez vos équipes, leurs documents et le contenu de votre site en un seul endroit.' : 'Retrouvez vos outils de publication et les articles de votre site.' }}</p>
                @if ($isAdmin)
                    <a class="workspace-button" href="{{ route('employees.create') }}"><i class="ph ph-plus" aria-hidden="true"></i> Ajouter un employé</a>
                @else
                    <a class="workspace-button" href="{{ route('post.create', ['language' => $contentLanguage]) }}"><i class="ph ph-plus" aria-hidden="true"></i> Écrire un article</a>
                @endif
            </div>
            <div class="workspace-hero-graphic" aria-hidden="true">
                <span></span><span></span><span></span>
                <span class="workspace-hero-symbol"><i class="ph ph-selection-all"></i></span>
            </div>
        </header>

        @if ($isAdmin)
            <section class="workspace-section" aria-labelledby="people-heading">
                <div class="workspace-section-heading">
                    <h2 id="people-heading">Ressources humaines</h2>
                    <a class="workspace-text-link" href="{{ route('employees.index') }}">Répertoire <i class="ph ph-arrow-right" aria-hidden="true"></i></a>
                </div>
                <div class="workspace-metrics">
                    @foreach ($people as $metric)
                        <a class="workspace-metric" href="{{ route($metric['route']) }}">
                            <span class="workspace-metric-top"><span class="workspace-icon"><i class="ph ph-{{ $metric['icon'] }}" aria-hidden="true"></i></span><i class="ph ph-arrow-up-right" aria-hidden="true"></i></span>
                            <strong>{{ number_format($metric['count'], 0, ',', ' ') }}</strong>
                            <span class="workspace-metric-label">{{ $metric['label'] }}</span>
                            <span class="workspace-metric-description">{{ $metric['description'] }}</span>
                        </a>
                    @endforeach
                </div>
            </section>
        @endif

        <div class="workspace-panels workspace-section">
            <section class="workspace-panel" aria-labelledby="content-heading">
                <div class="workspace-section-heading workspace-panel-heading">
                    <div>
                        <h2 id="content-heading">Contenu du site</h2>
                        <p>Nombre d’éléments par rubrique</p>
                    </div>
                    <span class="workspace-icon"><i class="ph ph-chart-bar" aria-hidden="true"></i></span>
                </div>
                @php $maxCount = max(1, max(array_column($content, 'count'))); @endphp
                <ul class="workspace-chart" role="list">
                    @foreach ($content as $metric)
                        <li>
                            <a href="{{ route($metric['route'], ['language' => $contentLanguage]) }}">
                                <span><i class="ph ph-{{ $metric['icon'] }}" aria-hidden="true"></i> {{ $metric['label'] }}</span>
                                <meter min="0" max="{{ $maxCount }}" value="{{ $metric['count'] }}" aria-hidden="true"></meter>
                                <strong>{{ number_format($metric['count'], 0, ',', ' ') }}</strong>
                            </a>
                        </li>
                    @endforeach
                </ul>
            </section>

            <section class="workspace-panel" aria-labelledby="actions-heading">
                <div class="workspace-section-heading workspace-panel-heading">
                    <div>
                        <h2 id="actions-heading">Accès rapides</h2>
                        <p>Vos actions courantes</p>
                    </div>
                </div>
                <ul class="workspace-actions" role="list">
                    @if ($isAdmin)
                        <li><a href="{{ route('leave-requests.create') }}"><span class="workspace-icon"><i class="ph ph-calendar-plus" aria-hidden="true"></i></span><span>Créer une demande de congé</span><i class="ph ph-arrow-right" aria-hidden="true"></i></a></li>
                        <li><a href="{{ route('employee-files.create') }}"><span class="workspace-icon"><i class="ph ph-file-arrow-up" aria-hidden="true"></i></span><span>Ajouter un document</span><i class="ph ph-arrow-right" aria-hidden="true"></i></a></li>
                    @endif
                    <li><a href="{{ route('post.create', ['language' => $contentLanguage]) }}"><span class="workspace-icon"><i class="ph ph-note-pencil" aria-hidden="true"></i></span><span>Écrire un article</span><i class="ph ph-arrow-right" aria-hidden="true"></i></a></li>
                </ul>
            </section>
        </div>
    </div>
@endsection
