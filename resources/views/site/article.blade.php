@extends('site.layout')
@section('title', $entry->meta_title ?: $entry->title)
@section('description', \Illuminate\Support\Str::limit(strip_tags($entry->meta_description ?: $entry->body), 150))

@section('content')
    <article class="site-container site-article">
        @if ($preview ?? false)<p class="workspace-notice" role="status">Aperçu interne. Cette page est visible uniquement dans l’espace de publication.</p>@endif
        <header class="site-page-heading">
            <a class="workspace-text-link" href="{{ route($entry instanceof \App\Models\Post ? 'blog' : ($entry instanceof \App\Models\Project ? 'portfolio' : 'home')) }}"><i class="ph ph-arrow-left" aria-hidden="true"></i> Retour</a>
            <h1>{{ $entry->title }}</h1>
            @if ($entry->published_at)<p><time datetime="{{ $entry->published_at->format('Y-m-d') }}">{{ $entry->published_at->format('d/m/Y') }}</time></p>@endif
        </header>
        @if ($entry->photo)<img class="site-cover" src="{{ asset('images/media/'.$entry->photo->file) }}" alt="">@endif
        <div class="site-prose">{!! $entry->body === strip_tags($entry->body) ? nl2br(e($entry->body)) : clean($entry->body) !!}</div>
    </article>
@endsection
