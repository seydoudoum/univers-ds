<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Connexion administrateur — Univers DS</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Archivo+Black&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
</head>
<body class="admin-login-page">
    <main class="admin-login-card">
        <a class="brand" href="{{ route('home') }}">
            <span class="brand__mark"><i class="bi bi-globe2"></i></span>
            <span class="brand__name">UNIVERS <b>DS</b><small>Administration</small></span>
        </a>
        <span class="eyebrow">Espace réservé</span>
        <h1>Connexion administrateur</h1>
        <p>Connectez-vous avec un compte disposant des droits d’administration.</p>
        @if ($errors->any())
            <div class="store-alert store-alert--error" role="alert">{{ $errors->first() }}</div>
        @endif
        <form method="POST" action="{{ route('admin.login.store') }}" class="admin-login-form">
            @csrf
            <label for="email">Adresse e-mail</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="username" required autofocus>
            @error('email')<span class="field-error">{{ $message }}</span>@enderror
            <label for="password">Mot de passe</label>
            <input id="password" name="password" type="password" autocomplete="current-password" required>
            <label class="remember-option"><input type="checkbox" name="remember" value="1"> Rester connecté</label>
            <button type="submit" class="button button--primary button--wide">Se connecter</button>
        </form>
        <a class="text-link login-back" href="{{ route('home') }}"><i class="bi bi-arrow-left"></i> Retour à la boutique</a>
    </main>
</body>
</html>
