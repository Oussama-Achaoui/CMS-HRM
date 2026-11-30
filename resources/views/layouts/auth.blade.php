<!doctype html>
<html lang="fr">
<head>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <title>@yield('title', 'Accès à l’espace de travail') · CodeUp</title>
    <link rel="icon" href="{{ asset('images/codeup-favicon.png') }}" type="image/png" sizes="32x32">

    <link href="{{asset('css/libs/bootstrap4.min.css')}}" rel="stylesheet">
    <link href="{{asset('css/libs/fontawesome.min.css')}}" rel="stylesheet">
    <link href="{{ asset('css/workspace.css') }}" rel="stylesheet">
    <link href="{{ asset('css/modules.css') }}" rel="stylesheet">


    @yield('styles')

</head>
<body class="workspace workspace-auth">
    <a class="workspace-skip" href="#main-content">Aller au contenu</a>
    <main id="main-content" tabindex="-1">
        @yield('content')
    </main>

    <!-- Scripts -->
    <script src="{{ asset('js/libs/jquery.min.js') }}"></script>
    <script src="{{ asset('js/libs/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('js/libs/sb-admin-2.min.js') }}"></script>

    @yield('footer')
</body>
</html>
