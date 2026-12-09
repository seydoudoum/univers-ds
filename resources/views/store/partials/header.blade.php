<header class="bg-white shadow-sm sticky-top">
    <!-- Barre supérieure ROUGE -->
    <div class="bg-brand-red text-white py-2" style="font-size: 0.8rem;">
        <div class="container d-flex justify-content-between align-items-center">
            <div class="d-flex align-items-center gap-2">
                <i class="fas fa-map-marker-alt"></i>
                Livraison partout au Mali
            </div>
            <div class="d-flex align-items-center gap-4">
                <span>{{ \App\Models\Setting::get('phone', '+223 83 68 03 19') }}</span>
                <span class="d-none d-sm-inline">Livraison rapide</span>
            </div>
        </div>
    </div>

    <div class="container py-3 d-flex align-items-center justify-content-between gap-3">
        <button class="btn btn-light d-md-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileMenu">
            <i class="fas fa-bars fs-4"></i>
        </button>

        <!-- LOGO IMAGE -->
        <a href="{{ route('home') }}" class="text-decoration-none">
            <img src="{{ asset('images/logo-univers-ds.png') }}" alt="Univers DS" style="height: 50px; object-fit: contain;">
        </a>

        <nav class="d-none d-md-flex gap-4 fw-medium">
            <a href="{{ route('home') }}" class="text-brand-black text-decoration-none hover-text-brand-red">Accueil</a>
            <a href="{{ route('products.index') }}" class="text-brand-black text-decoration-none hover-text-brand-red">Boutique</a>
            <a href="{{ route('track.index') }}" class="text-brand-black text-decoration-none hover-text-brand-red">Suivi commande</a>
            <a href="#" class="text-brand-black text-decoration-none hover-text-brand-red">Contact</a>
        </nav>

        <div class="d-none d-lg-block flex-grow-1" style="max-width: 400px;">
            <form action="{{ route('products.index') }}" method="GET" class="d-flex">
                <input type="text" name="search" placeholder="Que cherchez-vous ?" class="form-control rounded-start">
                <button type="submit" class="btn btn-brand-red rounded-end">
                    <i class="fas fa-search"></i>
                </button>
            </form>
        </div>

        <div class="d-flex align-items-center gap-2">
            @auth
                <a href="{{ route('account.index') }}" class="btn btn-light rounded-circle p-2" title="Mon compte">
                    <i class="fas fa-user text-brand-black"></i>
                </a>
                <a href="{{ route('wishlist.index') }}" class="btn btn-light rounded-circle p-2" title="Mes favoris">
                    <i class="fas fa-heart text-danger"></i>
                </a>
            @endauth

            <a href="{{ route('cart.index') }}" class="btn bg-brand-black text-white rounded-pill d-flex align-items-center gap-2 px-3 px-md-4">
                <i class="fas fa-shopping-cart"></i>
                <span class="d-none d-sm-inline">Panier</span>
                <span class="badge bg-brand-red rounded-pill">{{ count((array) session('cart', [])) }}</span>
            </a>
        </div>
    </div>

    <!-- Menu mobile (offcanvas) PROFESSIONNEL -->
    <div class="offcanvas offcanvas-start" tabindex="-1" id="mobileMenu" style="width: 300px;">
        <div class="offcanvas-header border-bottom bg-light">
            <a href="{{ route('home') }}" class="text-decoration-none">
                <img src="{{ asset('images/logo-univers-ds.png') }}" alt="Univers DS" style="height: 50px; object-fit: contain;">
            </a>
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
        </div>
        <div class="offcanvas-body p-0">
            
            <!-- Liens principaux -->
            <ul class="list-unstyled mb-0">
                <li><a href="{{ route('home') }}" class="d-block px-4 py-3 text-decoration-none text-brand-black fw-bold border-bottom">Accueil</a></li>
                <li><a href="{{ route('products.index') }}" class="d-block px-4 py-3 text-decoration-none text-brand-black fw-bold border-bottom">Boutique</a></li>
                <li><a href="{{ route('track.index') }}" class="d-block px-4 py-3 text-decoration-none text-brand-black fw-bold border-bottom">Suivi commande</a></li>
                <li><a href="#" class="d-block px-4 py-3 text-decoration-none text-brand-black fw-bold border-bottom">Contact</a></li>
            </ul>

            <!-- Catégories -->
            <div class="px-4 py-3 bg-light border-bottom">
                <h6 class="fw-bold text-muted small text-uppercase mb-3">Catégories</h6>
                @foreach(\App\Models\Category::take(6)->get() as $cat)
                    <a href="{{ route('products.index', ['category' => $cat->slug]) }}" class="d-block text-decoration-none text-brand-black mb-2">
                        <i class="fas fa-chevron-right text-brand-red me-2" style="font-size: 0.7rem;"></i> {{ $cat->name }}
                    </a>
                @endforeach
            </div>

            <!-- Compte / Connexion -->
            <div class="p-4">
                @auth
                    <a href="{{ route('account.index') }}" class="btn btn-outline-dark w-100 mb-2">Mon compte</a>
                    <a href="{{ route('wishlist.index') }}" class="btn btn-outline-danger w-100 mb-2">Mes favoris</a>
                @else
                    <a href="{{ route('login') }}" class="btn btn-brand-red w-100 mb-2">Se connecter</a>
                    <a href="{{ route('register') }}" class="btn btn-outline-dark w-100">S'inscrire</a>
                @endauth
            </div>

        </div>
    </div>
</header>