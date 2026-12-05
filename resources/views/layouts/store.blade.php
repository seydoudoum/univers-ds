<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Univers DS — La marketplace qui vous rapproche')</title>
    <meta name="description" content="@yield('meta_description', 'Découvrez les produits Univers DS et commandez en toute simplicité.')">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Archivo+Black&family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
    @stack('styles')
</head>
<body>
    @include('store.partials.header')
    <main>
        @if (session('success'))
            <div class="container-store flash-wrap">
                <div class="store-alert store-alert--success" role="status">{{ session('success') }}</div>
            </div>
        @endif
        @if ($errors->has('cart'))
            <div class="container-store flash-wrap">
                <div class="store-alert store-alert--error" role="alert">{{ $errors->first('cart') }}</div>
            </div>
        @endif
        @yield('content')
    </main>
    @include('store.partials.footer')
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" defer></script>
    @stack('scripts')
</body>
</html>
