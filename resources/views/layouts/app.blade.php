<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Labomajara')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light d-flex flex-column min-vh-100">
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm">
        <div class="container">
            <span class="navbar-brand fw-bold mb-0">Labomajara</span>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="mainNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('dashboard') ? 'active fw-semibold' : '' }}" href="{{ route('dashboard') }}">Accueil</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('patients.*') ? 'active fw-semibold' : '' }}" href="{{ route('patients.index') }}">Patients</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('medecins.*') ? 'active fw-semibold' : '' }}" href="{{ route('medecins.index') }}">Medecins</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('analyses.*') ? 'active fw-semibold' : '' }}" href="{{ route('analyses.index') }}">Analyses</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('demandes.*') ? 'active fw-semibold' : '' }}" href="{{ route('demandes.index') }}">Demandes</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('prelevements.*') ? 'active fw-semibold' : '' }}" href="{{ route('prelevements.index') }}">Prelevements</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('resultats.*') ? 'active fw-semibold' : '' }}" href="{{ route('resultats.index') }}">Resultats</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('factures.*') ? 'active fw-semibold' : '' }}" href="{{ route('factures.index') }}">Factures</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <main class="container py-4 flex-grow-1">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="text-center text-muted py-3 border-top bg-white mt-auto">
        <small>Projet 01 &mdash; Gestion d'un laboratoire | EMSI Rabat (Laravel MVC)</small>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function confirmDelete() {
            return confirm('Voulez-vous vraiment supprimer cet enregistrement ?');
        }
    </script>
    @yield('scripts')
</body>
</html>
