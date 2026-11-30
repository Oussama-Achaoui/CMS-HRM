@php
    $user = auth()->user();
    $isWorkspaceAdmin = $user->isAdmin();
    $isEditor = $user->isAuthor();
    $language = \App\Models\Language::where('is_default', 1)->value('code') ?? config('app.locale');
    $localized = ['language' => $language];
    $overview = [
        $isEditor ? ['Vue d’ensemble', 'dashboard.index', 'squares-four', 'dashboard.index'] : ['Mon espace', 'staff.index', 'user-circle', 'staff.*'],
    ];
    $people = [
        ['Employés', 'employees.index', 'users', 'employees.*'],
        ['Dossiers du personnel', 'employee-files.index', 'folder-open', 'employee-files.*'],
        ['Congés', 'leave-requests.index', 'calendar-blank', 'leave-requests.*'],
    ];
    $finance = [
        ['Recettes', 'incomes.index', 'arrow-circle-down-right', 'incomes.*'],
        ['Dépenses', 'expenses.index', 'arrow-circle-up-right', 'expenses.*'],
    ];
    $site = [
        ['Pages', 'page.index', 'files', 'page.*'],
        ['Articles', 'post.index', 'article', 'post.*', $localized],
        ['Catégories d’articles', 'category.index', 'tag', 'category.*', $localized],
        ['Médias', 'media.index', 'image-square', 'media.*'],
    ];
    if ($isWorkspaceAdmin) {
        $site = array_merge($site, [
            ['Messages du site', 'messages.index', 'article', 'messages.*'],
            ['Projets', 'project.index', 'stack', 'project.*', $localized],
            ['Catégories de projets', 'project-category.index', 'tag', 'project-category.*', $localized],
            ['Diaporamas', 'slider.index', 'images', 'slider.*', $localized],
            ['Services', 'service.index', 'briefcase', 'service.*', $localized],
            ['Témoignages', 'testimonial.index', 'quotes', 'testimonial.*', $localized],
            ['Membres', 'member.index', 'identification-badge', 'member.*', $localized],
            ['Clients', 'client.index', 'buildings', 'client.*', $localized],
            ['Tarifs', 'pricing.index', 'receipt', 'pricing.*', $localized],
            ['Questions fréquentes', 'faqs.index', 'question', 'faqs.*', $localized],
        ]);
    }
    $settings = [
        ['Utilisateurs', 'users.index', 'user-circle', 'users.*'],
        ['Identité du site', 'setting.edit', 'gear', 'setting.*', $localized],
        ['Menus', 'menu.index', 'list-bullets', 'menu.*', $localized],
        ['Langues', 'language.index', 'translate', 'language.*'],
    ];
    $showSite = request()->routeIs(...array_column($site, 3));
    $showSettings = request()->routeIs(...array_column($settings, 3));
@endphp
<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <title>@yield('title', 'Espace de travail') · CodeUp</title>
    <link rel="icon" href="{{ asset('images/codeup-favicon.png') }}" type="image/png" sizes="32x32">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA==" crossorigin="anonymous" referrerpolicy="no-referrer">
    <link rel="stylesheet" href="{{ asset('css/libs/bootstrap4.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/libs/custom-dashboard.css') }}">
    <link rel="stylesheet" href="https://cdn.quilljs.com/1.3.6/quill.snow.css">
    <link rel="stylesheet" href="{{ asset('css/workspace.css') }}">
    <link rel="stylesheet" href="{{ asset('css/modules.css') }}">
    @yield('styles')
</head>
<body id="page-top" class="workspace">
    <a class="workspace-skip" href="#main-content">Aller au contenu</a>
    <div class="workspace-shell">
        <aside class="workspace-sidebar" id="workspace-navigation">
            <a class="workspace-brand" href="{{ route('dashboard.index') }}">
                <img src="{{ asset('images/codeup-logo.png') }}" width="40" height="40" alt="">
                <span>CodeUp<small>CMS et RH</small></span>
            </a>

            <nav aria-label="Navigation principale" class="workspace-nav">
                @include('includes.workspace-nav-links', ['links' => $overview])

                @if ($isWorkspaceAdmin)
                    <p class="workspace-nav-label">Gestion du personnel</p>
                    @include('includes.workspace-nav-links', ['links' => $people])
                    <p class="workspace-nav-label">Finances</p>
                    @include('includes.workspace-nav-links', ['links' => $finance])
                @endif

                @if ($isEditor)
                <p class="workspace-nav-label">Publication</p>
                <details @if ($showSite) open @endif>
                    <summary><i class="ph ph-browser" aria-hidden="true"></i><span>Contenu du site</span><i class="ph ph-caret-down workspace-caret" aria-hidden="true"></i></summary>
                    @include('includes.workspace-nav-links', ['links' => $site, 'nested' => true])
                </details>
                @endif
                @if ($isWorkspaceAdmin)
                    <details @if ($showSettings) open @endif>
                        <summary><i class="ph ph-gear" aria-hidden="true"></i><span>Administration</span><i class="ph ph-caret-down workspace-caret" aria-hidden="true"></i></summary>
                        @include('includes.workspace-nav-links', ['links' => $settings, 'nested' => true])
                    </details>
                @endif
            </nav>
            <a class="workspace-sidebar-footer" href="{{ route('home') }}"><i class="ph ph-arrow-square-out" aria-hidden="true"></i> Voir le site</a>
        </aside>
        <button class="workspace-backdrop" type="button" aria-label="Fermer la navigation" tabindex="-1" hidden></button>

        <div class="workspace-main">
            <header class="workspace-topbar">
                <button class="workspace-menu-button" type="button" aria-controls="workspace-navigation" aria-expanded="false" aria-label="Ouvrir la navigation"><i class="ph ph-list" aria-hidden="true"></i></button>
                <span class="workspace-location">Espace de travail <i class="ph ph-caret-right" aria-hidden="true"></i> <strong>@yield('title', 'Administration')</strong></span>

                <details class="workspace-account">
                    <summary>
                        <span class="workspace-avatar" aria-hidden="true">{{ mb_strtoupper(mb_substr($user->name, 0, 1)) }}</span>
                        <span class="workspace-account-name">{{ $user->name }}</span>
                        <i class="ph ph-caret-down" aria-hidden="true"></i>
                    </summary>
                    <div class="workspace-account-menu">
                        <a href="{{ route('workspace.account') }}"><i class="ph ph-user-gear" aria-hidden="true"></i> Modifier le compte</a>
                        <form action="{{ route('logout') }}" method="post">
                            @csrf
                            <button type="submit"><i class="ph ph-sign-out" aria-hidden="true"></i> Se déconnecter</button>
                        </form>
                    </div>
                </details>
            </header>

            <main id="main-content" class="workspace-body" tabindex="-1">
                @if (session('success')) <p class="workspace-notice" role="status">{{ session('success') }}</p> @endif
                @include('includes.workspace-errors')
                @yield('content')
            </main>
        </div>
    </div>

    <script src="{{ asset('js/libs/jquery.min.js') }}"></script>
    <script src="{{ asset('js/libs/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('js/libs/custom-dashboard.js') }}"></script>
    <script src="{{ asset('js/workspace.js') }}"></script>
    <script src="https://cdn.quilljs.com/1.3.6/quill.js"></script>
    <script>
        const editor = document.querySelector('#body-editor');
        const editorInput = document.querySelector('#hidden-body-field');

        if (editor && editorInput && typeof Quill !== 'undefined') {
            const quill = new Quill(editor, { theme: 'snow' });
            editorInput.form.addEventListener('submit', () => { editorInput.value = quill.root.innerHTML; });
        }
    </script>
    @yield('footer')
</body>
</html>
