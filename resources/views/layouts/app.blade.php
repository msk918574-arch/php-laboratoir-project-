<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8"><link rel="icon" type="image/png" href="{{ asset('images/logo-icon.png') }}">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Labomajara')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('css/style.css') }}" rel="stylesheet">
</head>
<body>
    <header class="barre-mobile d-lg-none">
        <span class="marque">Labomajara</span>
        <button class="btn btn-outline-light btn-sm" type="button" data-bs-toggle="offcanvas" data-bs-target="#menu">Menu</button>
    </header>

    <aside class="offcanvas-lg offcanvas-start menu" tabindex="-1" id="menu" aria-label="Menu principal">
        <div class="offcanvas-header">
            <img src="{{ asset('images/logo-clair.png') }}" alt="Labomajara" class="logo-menu">
            <button type="button" class="btn-close btn-close-white d-lg-none" data-bs-dismiss="offcanvas" data-bs-target="#menu" aria-label="Fermer"></button>
        </div>
        <div class="offcanvas-body">
            <nav class="nav flex-column w-100">
                @foreach ([
                    'dashboard' => 'Accueil', 'patients.index' => 'Patients', 'medecins.index' => 'Medecins',
                    'analyses.index' => 'Analyses', 'demandes.index' => 'Demandes', 'prelevements.index' => 'Prelevements',
                    'resultats.index' => 'Resultats', 'factures.index' => 'Factures',
                ] as $route => $texte)
                    <a class="nav-link {{ request()->routeIs(str_replace('.index', '.*', $route)) ? 'active' : '' }}" href="{{ route($route) }}">{{ $texte }}</a>
                @endforeach
            </nav>
        </div>
    </aside>

    <div class="page">
        <main class="container-fluid contenu">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fermer"></button>
                </div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fermer"></button>
                </div>
            @endif

            @yield('content')
        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('js/app.js') }}"></script>
    @yield('scripts')
</body>
</html>
