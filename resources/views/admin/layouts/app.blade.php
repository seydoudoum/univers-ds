<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Admin - {{ config('app.name') }}</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root {
            --sidebar-width: 260px;
            --brand-black: #2D6A4F;
            --brand-green: #111111;
            --brand-light: #F4F7F6;
        }
        body { background-color: var(--brand-light); font-family: 'Inter', sans-serif; overflow-x: hidden; }
        
        /* Sidebar */
        .sidebar {
            width: var(--sidebar-width);
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            background-color: var(--brand-green);
            color: #fff;
            padding-top: 20px;
            z-index: 1000;
            transition: all 0.3s;
            overflow-y: auto;
        }
        .sidebar a {
            color: #a0a0a0;
            text-decoration: none;
            padding: 12px 20px;
            display: block;
            font-weight: 500;
            transition: 0.2s;
            border-left: 3px solid transparent;
        }
        .sidebar a:hover, .sidebar a.active {
            background-color: rgba(255,255,255,0.05);
            color: #fff;
            border-left-color: var(--brand-black);
        }
        .sidebar a i { width: 25px; text-align: center; margin-right: 8px; }
        .sidebar .brand {
            font-size: 1.5rem;
            font-weight: 800;
            text-align: center;
            margin-bottom: 30px;
            color: #fff;
            display: block;
            text-decoration: none;
        }
        .sidebar hr { border-color: rgba(255,255,255,0.1); margin: 15px 20px; }

        /* Main Content */
        .main-content {
            margin-left: var(--sidebar-width);
            padding: 30px;
            min-height: 100vh;
            transition: all 0.3s;
        }

        /* Topbar */
        .topbar {
            background: #fff;
            padding: 15px 30px;
            border-radius: 10px;
            margin-bottom: 30px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.02);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .topbar .user-info { display: flex; align-items: center; gap: 12px; }
        .topbar .avatar {
            width: 45px; height: 45px; border-radius: 50%;
            background-color: var(--brand-black); color: #fff;
            display: flex; align-items: center; justify-content: center; 
            font-weight: bold; font-size: 1.2rem;
        }

        /* Cartes */
        .stat-card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.03);
            transition: 0.3s;
            background: #fff;
        }
        .stat-card:hover { transform: translateY(-5px); box-shadow: 0 8px 25px rgba(0,0,0,0.08); }
        .stat-icon {
            width: 55px; height: 55px; border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.5rem;
        }

        /* Boutons */
        .btn-brand-green { background-color: var(--brand-green); color: white; border: none; font-weight: 500; }
        .btn-brand-green:hover { background-color: #000; color: white; }

        /* Tables */
        .table th { font-weight: 600; text-transform: uppercase; font-size: 0.8rem; letter-spacing: 0.5px; color: #666; }

        @media (max-width: 991px) {
            .sidebar { transform: translateX(-100%); }
            .main-content { margin-left: 0; }
            .sidebar.active { transform: translateX(0); }
        }
    </style>
</head>
<body>

    <!-- SIDEBAR -->
    <div class="sidebar" id="sidebar">
        <a href="{{ route('admin.dashboard') }}" class="brand">
            UNIVERS <span style="color: var(--brand-black);">DS</span>
        </a>
        
        <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            <i class="fas fa-chart-pie"></i> Tableau de bord
        </a>
        
        <!-- PRODUITS -->
        <a href="{{ route('admin.products.index') }}" class="{{ request()->routeIs('admin.products.*') ? 'active' : '' }}">
            <i class="fas fa-box"></i> Produits
        </a>
        
        <!-- CATÉGORIES (NOUVEAU) -->
        <a href="{{ route('admin.categories.index') }}" class="{{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">
            <i class="fas fa-tags"></i> Catégories
        </a>
        
        <!-- COMMANDES -->
        <a href="{{ route('admin.orders.index') }}" class="{{ request()->routeIs('admin.orders.*') ? 'active' : '' }}">
            <i class="fas fa-shopping-bag"></i> Commandes
        </a>
        
        <!-- CLIENTS -->
        <a href="{{ route('admin.customers.index') }}" class="{{ request()->routeIs('admin.customers.*') ? 'active' : '' }}">
            <i class="fas fa-users"></i> Clients
        </a>

        <!-- RÔLES -->
        <a href="{{ route('admin.roles.index') }}" class="{{ request()->routeIs('admin.roles.*') ? 'active' : '' }}">
            <i class="fas fa-user-tag"></i> Rôles & Permissions
        </a>
        
        <!-- CARROUSEL -->
        <a href="{{ route('admin.slides.index') }}" class="{{ request()->routeIs('admin.slides.*') ? 'active' : '' }}">
            <i class="fas fa-images"></i> Carrousel
        </a>
        
        <!-- PARAMÈTRES -->
        <a href="{{ route('admin.settings') }}" class="{{ request()->routeIs('admin.settings') ? 'active' : '' }}">
            <i class="fas fa-cog"></i> Paramètres
        </a>
        
        <!-- SÉCURITÉ -->
        <a href="{{ route('admin.logs') }}" class="{{ request()->routeIs('admin.logs') ? 'active' : '' }}">
            <i class="fas fa-shield-alt"></i> Sécurité & Logs
        </a>
        
        <hr class="text-secondary mx-3">
        
        <a href="{{ route('home') }}" target="_blank"><i class="fas fa-external-link-alt"></i> Voir le site</a>
        
        <form method="POST" action="{{ route('admin.logout') }}">
            @csrf
            <button type="submit" class="btn btn-link text-danger w-100 text-start text-decoration-none" style="padding: 12px 20px;">
                <i class="fas fa-sign-out-alt"></i> Déconnexion
            </button>
        </form>
    </div>

    <!-- MAIN CONTENT -->
    <div class="main-content">
        
        <!-- TOPBAR -->
        <div class="topbar">
            <div class="d-flex align-items-center">
                <button class="btn btn-light d-lg-none me-3" onclick="document.getElementById('sidebar').classList.toggle('active')">
                    <i class="fas fa-bars"></i>
                </button>
                <h4 class="mb-0 fw-bold">@yield('title', 'Tableau de bord')</h4>
            </div>
            
            <div class="user-info">
                <div class="text-end d-none d-md-block">
                    <div class="fw-bold small">{{ Auth::user()->name ?? 'Admin' }}</div>
                    <div class="text-muted small">{{ Auth::user()->role->name ?? 'Administrateur' }}</div>
                </div>
                <div class="avatar">{{ substr(Auth::user()->name ?? 'A', 0, 1) }}</div>
            </div>
        </div>

        <!-- Messages Flash -->
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show">
                <i class="fas fa-exclamation-circle me-2"></i> {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <!-- Contenu de la page -->
        @yield('content')
        
    </div>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
        var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) { return new bootstrap.Tooltip(tooltipTriggerEl) })
    </script>
</body>
</html>