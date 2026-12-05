<header class="bg-white shadow-sm sticky-top">
    <div class="bg-brand-black text-white py-2" style="font-size: 0.8rem;">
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
        <a href="{{ route('home') }}" class="text-decoration-none fs-3 fw-bold">
            <span class="text-brand-black">UNIVERS</span> <span class="text-brand-green">DS</span>
        </a>

        <nav class="d-none d-md-flex gap-4 fw-medium">
            <a href="{{ route('home') }}" class="text-brand-black text-decoration-none hover-text-brand-green">Accueil</a>
            <a href="{{ route('products.index') }}" class="text-brand-black text-decoration-none hover-text-brand-green">Boutique</a>
            <a href="{{ route('track.index') }}" class="text-brand-black text-decoration-none hover-text-brand-green">Suivi commande</a>
            <a href="#" class="text-brand-black text-decoration-none hover-text-brand-green">Contact</a>
        </nav>

        <div class="d-none d-lg-block flex-grow-1" style="max-width: 400px;">
            <form action="{{ route('products.index') }}" method="GET" class="d-flex">
                <input type="text" name="search" placeholder="Que cherchez-vous ?" class="form-control rounded-start">
                <button type="submit" class="btn btn-brand-green rounded-end">
                    <i class="fas fa-search"></i>
                </button>
            </form>
        </div>

        <div class="d-flex align-items-center gap-2">
            <!-- Mon Compte -->
            @auth
                <a href="{{ route('account.index') }}" class="btn btn-light rounded-circle p-2" title="Mon compte">
                    <i class="fas fa-user text-brand-black"></i>
                </a>
            @endauth

            <!-- Favoris -->
            @auth
                <a href="{{ route('wishlist.index') }}" class="btn btn-light rounded-circle p-2" title="Mes favoris">
                    <i class="fas fa-heart text-danger"></i>
                </a>
            @endauth

            <!-- Panier -->
            <a href="{{ route('cart.index') }}" class="btn bg-brand-black text-white rounded-pill d-flex align-items-center gap-2 px-4">
                <i class="fas fa-shopping-cart"></i>
                Panier <span class="badge bg-brand-green rounded-pill">{{ count((array) session('cart', [])) }}</span>
            </a>
        </div>
    </div>
</header>