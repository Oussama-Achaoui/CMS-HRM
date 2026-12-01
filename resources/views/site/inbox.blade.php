@extends('layouts.admin')
@section('title', 'Messages du site')

@section('content')
    <header class="workspace-directory-heading"><div><h1>Messages du site</h1><p>Consultez les messages reçus depuis le formulaire de contact.</p></div></header>
    <section class="workspace-panel">
        @forelse ($messages as $message)
            <details class="workspace-message">
                <summary>{{ $message->subject }} @unless ($message->read_at)<span class="workspace-status" data-status="pending">Non lu</span>@endunless</summary>
                <div class="mt-3"><strong>{{ $message->name }}</strong> · <a href="mailto:{{ $message->email }}">{{ $message->email }}</a> · {{ $message->created_at->format('d/m/Y') }}</div>
                <p>{{ $message->message }}</p>
                @unless ($message->read_at)<form method="post" action="{{ route('messages.read', $message) }}">@csrf @method('PATCH')<button class="workspace-secondary" type="submit">Marquer comme lu</button></form>@endunless
            </details>
        @empty
            <div class="workspace-empty"><h2>Aucun message reçu</h2><p>Les nouveaux messages s’afficheront ici.</p></div>
        @endforelse
        {{ $messages->links('pagination::bootstrap-4') }}
    </section>
@endsection
