@extends('site.layout')
@section('title', 'Contact')

@section('content')
    <section class="site-container site-content">
        <header class="site-page-heading"><h1>Contact</h1><p>Une question ou un projet à partager ? Écrivez-nous.</p></header>
        <div class="site-contact-grid">
            <form class="site-contact-form" method="post" action="{{ route('contactPost') }}">
                @csrf
                @if (session('success'))<p class="workspace-notice" role="status">{{ session('success') }}</p>@endif
                @include('includes.workspace-errors')
                <div hidden inert><label for="website">Votre site web</label><input type="text" name="website" id="website" tabindex="-1" autocomplete="off"></div>
                <div class="workspace-form-grid">
                    @include('includes.workspace-input', ['name' => 'name', 'label' => 'Nom', 'required' => true, 'autocomplete' => 'name'])
                    @include('includes.workspace-input', ['name' => 'email', 'label' => 'Adresse e-mail', 'required' => true, 'type' => 'email', 'autocomplete' => 'email'])
                </div>
                @include('includes.workspace-input', ['name' => 'subject', 'label' => 'Sujet', 'required' => true])
                <div class="workspace-field"><label for="message">Votre message</label><textarea class="workspace-input" name="message" id="message" rows="6" minlength="10" maxlength="4000" required>{{ old('message') }}</textarea></div>
                <button class="workspace-button" type="submit">Envoyer le message <i class="ph ph-arrow-right" aria-hidden="true"></i></button>
            </form>
            @if ($faqs->isNotEmpty())
                <aside class="site-faq"><h2>Questions fréquentes</h2>
                    @foreach ($faqs as $faq)<details><summary>{{ $faq->question }} <i class="ph ph-caret-down" aria-hidden="true"></i></summary><div>{!! clean($faq->answer) !!}</div></details>@endforeach
                </aside>
            @endif
        </div>
    </section>
@endsection
