<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Administration — Univers DS')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Archivo+Black&family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
</head>
<body class="admin-body">
    <div class="admin-shell">
        <aside class="admin-sidebar">
            <a class="brand brand--admin" href="{{ route('admin.dashboard') }}">
                <span class="brand__mark"><i class="bi bi-globe2"></i></span>
                <span class="brand__name">UNIVERS <b>DS</b><small>Administration</small></span>
            </a>
            <nav class="admin-nav" aria-label="Administration">
                <a class="{{ request()->routeIs('admin.dashboard') ? 'is-active' : '' }}" href="{{ route('admin.dashboard') }}"><i class="bi bi-grid-1x2"></i> Vue d’ensemble</a>
                <a class="{{ request()->routeIs('admin.products.*') ? 'is-active' : '' }}" href="{{ route('admin.products.index') }}"><i class="bi bi-box-seam"></i> Produits</a>
                <a class="{{ request()->routeIs('admin.orders.*') ? 'is-active' : '' }}" href="{{ route('admin.orders.index') }}"><i class="bi bi-receipt"></i> Commandes</a>
                <a href="{{ route('home') }}"><i class="bi bi-shop"></i> Voir la boutique</a>
            </nav>
            <form method="POST" action="{{ route('admin.logout') }}" class="admin-logout">@csrf
                <button type="submit"><i class="bi bi-box-arrow-left"></i> Déconnexion</button>
            </form>
        </aside>
        <main class="admin-main">
            <header class="admin-topbar">
                <div><span class="eyebrow">Espace sécurisé</span><strong>@yield('page_heading', 'Administration')</strong></div>
                <span class="admin-user"><i class="bi bi-person-circle"></i> {{ auth()->user()->name }}</span>
            </header>
            @if (session('success'))<div class="store-alert store-alert--success" role="status">{{ session('success') }}</div>@endif
            @if ($errors->any())
                <div class="store-alert store-alert--error" role="alert">
                    <strong>Vérifiez les informations saisies.</strong>
                    <ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
                </div>
            @endif
            @yield('content')
        </main>
    </div>
</body>
</html>
