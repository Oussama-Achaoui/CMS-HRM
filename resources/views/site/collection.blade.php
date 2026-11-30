@extends('site.layout')
@section('title', $title)

@section('content')
    <section class="site-container site-content">
        <header class="site-page-heading"><h1>{{ $title }}</h1><p>{{ $description }}</p></header>
        @if ($items->isEmpty())
            <div class="site-empty"><h2>Cette rubrique se prépare</h2><p>Les prochaines publications seront disponibles ici.</p><a href="{{ route('contact') }}" class="workspace-text-link">Nous contacter <i class="ph ph-arrow-right" aria-hidden="true"></i></a></div>
        @else
            <div class="site-list">
                @foreach ($items as $entry)
                    @if (in_array($kind, ['blog', 'portfolio']))
                        <a href="{{ route($kind === 'blog' ? 'site.post' : 'site.project', $entry->slug) }}">
                            <span>@if ($entry->published_at)<small>{{ $entry->published_at->format('d/m/Y') }}</small>@endif<strong>{{ $entry->title }}</strong><span>{{ \Illuminate\Support\Str::limit(strip_tags($entry->meta_description ?: $entry->body), 145) }}</span></span>
                            <i class="ph ph-arrow-up-right" aria-hidden="true"></i>
                        </a>
                    @else
                        <article><div><h2>{{ $entry->title }}</h2><div class="site-prose">{!! clean($entry->description) !!}</div></div>
                        @if ($kind === 'pricing' && $entry->price !== null)<strong>{{ $entry->price }}</strong>@endif</article>
                    @endif
                @endforeach
            </div>
            <div class="site-pagination">{{ $items->links('pagination::simple-default') }}</div>
        @endif
    </section>
@endsection
