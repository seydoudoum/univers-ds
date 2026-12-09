@php use Illuminate\Support\Str; @endphp
@extends('store.layouts.app')

@section('title', 'Univers DS - La boutique en ligne N°1 au Mali')
@section('meta_description', 'Univers DS - Achetez en ligne au Mali. Smartphones, vêtements, maison, beauté. Livraison rapide à Bamako et partout au Mali.')
@section('og_title', 'Univers DS - La boutique en ligne N°1 au Mali')
@section('og_description', 'Découvrez des milliers de produits à prix imbattables. Livraison rapide et sécurisée.')

@section('content')
<!-- CARROUSEL PRINCIPAL -->
<div id="heroCarousel" class="carousel slide carousel-fade" data-bs-ride="carousel">
    <div class="carousel-inner">
        @forelse($slides as $key => $slide)
            <div class="carousel-item {{ $key == 0 ? 'active' : '' }}" data-bs-interval="5000">
                @if($slide->media_type == 'video')
                    <video class="d-block w-100" autoplay muted loop style="height: 400px; object-fit: cover;">
                        <source src="{{ Str::startsWith($slide->media_path, 'http') ? $slide->media_path : asset('storage/' . $slide->media_path) }}" type="video/mp4">
                    </video>
                @else
                    <img src="{{ Str::startsWith($slide->media_path, 'http') ? $slide->media_path : asset('storage/' . $slide->media_path) }}" class="d-block w-100" style="height: 400px; object-fit: cover; object-position: center 50%;" alt="{{ $slide->title }}">
                @endif
                <div class="carousel-caption d-flex flex-column justify-content-center align-items-center h-100 caption-container" style="background: rgba(0,0,0,0.45); top: 0; left: 0; right: 0; bottom: 0;">
                    <h1 class="display-5 fw-bold mb-3 text-white">{{ $slide->title }}</h1>
                    <p class="lead mb-4 text-white">{{ $slide->subtitle }}</p>
                    @if($slide->button_text)
                        <a href="{{ $slide->button_link }}" class="btn btn-brand-green btn-lg px-5 py-3 fw-bold">{{ $slide->button_text }}</a>
                    @endif
                </div>
            </div>
        @empty
            <div class="carousel-item active">
                <div class="bg-brand-black d-flex align-items-center justify-content-center" style="height: 400px;">
                    <div class="text-center text-white"><h1 class="display-5 fw-bold">Bienvenue sur Univers DS</h1></div>
                </div>
            </div>
        @endforelse
    </div>
    <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev"><span class="carousel-control-prev-icon"></span></button>
    <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next"><span class="carousel-control-next-icon"></span></button>
</div>

<!-- BANNIÈRE PROMOTIONS ANIMÉE -->
@if($promoProducts->count() > 0)
<section class="py-4 bg-brand-black">
    <div class="container">
        <div class="d-flex align-items-center justify-content-between mb-3">
            <h3 class="fw-bold text-white mb-0"><i class="fas fa-fire text-warning me-2"></i> Promotions du Moment</h3>
            <a href="{{ route('products.index') }}" class="text-warning fw-semibold text-decoration-none">Voir tout &rarr;</a>
        </div>
        
        <div class="promo-scroll-wrapper">
            <div class="promo-scroll-track">
                @foreach($promoProducts as $product)
                    <div class="promo-card">
                        <a href="{{ route('products.show', $product->slug) }}" class="text-decoration-none">
                            <div class="promo-image">
                                @if($product->image)
                                    <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}">
                                @else
                                    <i class="fas fa-image text-muted fs-1"></i>
                                @endif
                            </div>
                            <div class="p-3">
                                <h6 class="fw-bold text-white mb-1 text-truncate">{{ $product->name }}</h6>
                                <div class="d-flex align-items-center gap-2">
                                    <span class="text-warning fw-bold">{{ number_format($product->promo_price, 0, ',', ' ') }} F</span>
                                    <small class="text-muted text-decoration-line-through">{{ number_format($product->price, 0, ',', ' ') }} F</small>
                                </div>
                                <form action="{{ route('cart.store', $product) }}" method="POST" class="mt-2">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-warning w-100 fw-bold">
                                        <i class="fas fa-cart-plus me-1"></i> Ajouter
                                    </button>
                                </form>
                            </div>
                        </a>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</section>
@endif

<!-- BANNIÈRES DE CONFIANCE (4 COLONNES SUR MOBILE) -->
<section class="py-3 bg-white border-bottom">
    <div class="container">
        <div class="row text-center g-2">
            <div class="col-3">
                <div class="d-flex flex-column align-items-center">
                    <i class="fas fa-truck text-brand-green" style="font-size: 1.5rem;"></i>
                    <h6 class="fw-bold mb-0 mt-1" style="font-size: 0.7rem;">Livraison</h6>
                    <small class="text-muted" style="font-size: 0.6rem;">Partout au Mali</small>
                </div>
            </div>
            <div class="col-3">
                <div class="d-flex flex-column align-items-center">
                    <i class="fas fa-shield-alt text-brand-green" style="font-size: 1.5rem;"></i>
                    <h6 class="fw-bold mb-0 mt-1" style="font-size: 0.7rem;">Paiement</h6>
                    <small class="text-muted" style="font-size: 0.6rem;">Sécurisé</small>
                </div>
            </div>
            <div class="col-3">
                <div class="d-flex flex-column align-items-center">
                    <i class="fas fa-headset text-brand-green" style="font-size: 1.5rem;"></i>
                    <h6 class="fw-bold mb-0 mt-1" style="font-size: 0.7rem;">Support</h6>
                    <small class="text-muted" style="font-size: 0.6rem;">7j/7</small>
                </div>
            </div>
            <div class="col-3">
                <div class="d-flex flex-column align-items-center">
                    <i class="fas fa-undo text-brand-green" style="font-size: 1.5rem;"></i>
                    <h6 class="fw-bold mb-0 mt-1" style="font-size: 0.7rem;">Remboursé</h6>
                    <small class="text-muted" style="font-size: 0.6rem;">Sous 7 jours</small>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CATÉGORIES -->
<section class="py-5 bg-white">
    <div class="container">
        <div class="d-flex align-items-center gap-2 mb-4">
            <h2 class="fw-bold text-brand-black mb-0">Catégories Populaires</h2>
            <div class="bg-brand-green rounded" style="width: 50px; height: 4px;"></div>
        </div>
        <div class="row g-3">
            @forelse($categories as $category)
                <div class="col-6 col-md-4 col-lg-2">
                    <a href="{{ route('products.index', ['category' => $category->slug]) }}" class="card category-card h-100 text-decoration-none text-center p-4 shadow-sm">
                        @php
                            $icon = 'fa-box';
                            $name = strtolower($category->name);
                            if (str_contains($name, 'auto') || str_contains($name, 'moto')) $icon = 'fa-car';
                            elseif (str_contains($name, 'beauté') || str_contains($name, 'santé')) $icon = 'fa-heart';
                            elseif (str_contains($name, 'bébé') || str_contains($name, 'enfant')) $icon = 'fa-baby';
                            elseif (str_contains($name, 'électronique')) $icon = 'fa-tv';
                            elseif (str_contains($name, 'maison') || str_contains($name, 'cuisine')) $icon = 'fa-home';
                            elseif (str_contains($name, 'mode') || str_contains($name, 'vêtement')) $icon = 'fa-tshirt';
                        @endphp
                        <i class="fas {{ $icon }} category-icon text-brand-black fs-1 mb-3"></i>
                        <span class="fw-semibold text-brand-black">{{ $category->name }}</span>
                    </a>
                </div>
            @empty
                <div class="col-12 text-center text-muted py-4">Aucune catégorie.</div>
            @endforelse
        </div>
    </div>
</section>

<!-- NOUVEAUTÉS -->
<section class="py-5" style="background-color: var(--brand-light);">
    <div class="container">
        <div class="d-flex align-items-center justify-content-between mb-4">
            <div class="d-flex align-items-center gap-2">
                <h2 class="fw-bold text-brand-black mb-0">Nouveautés</h2>
                <div class="bg-brand-green rounded" style="width: 50px; height: 4px;"></div>
            </div>
            <a href="{{ route('products.index') }}" class="text-brand-green fw-semibold text-decoration-none">Voir tout &rarr;</a>
        </div>
        <div class="row g-4">
            @forelse($products as $product)
                <div class="col-6 col-md-4 col-lg-3">
                    <div class="card h-100 border-0 shadow-sm product-card-pro">
                        <div class="product-image-box position-relative">
                            <a href="{{ route('products.show', $product->slug) }}" class="text-decoration-none">
                                @if($product->image)
                                    <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}">
                                @else
                                    <div class="d-flex flex-column align-items-center justify-content-center h-100 text-muted">
                                        <i class="fas fa-image fs-1 mb-2"></i>
                                        <span class="small">Image non disponible</span>
                                    </div>
                                @endif
                            </a>
                        </div>
                        <div class="card-body p-3 d-flex flex-column">
                            <a href="{{ route('products.show', $product->slug) }}" class="text-decoration-none">
                                <h3 class="h6 fw-bold text-dark mb-2 text-truncate">{{ $product->name }}</h3>
                            </a>
                            <div class="d-flex align-items-center gap-1 mb-3">
                                <span class="text-warning small"><i class="fas fa-star"></i> {{ $product->rating ?? '4.5' }}</span>
                                <small class="text-muted">({{ $product->sales_count ?? '120' }})</small>
                            </div>
                            <div class="mt-auto d-flex justify-content-between align-items-center">
                                <span class="fs-5 fw-bold text-brand-green">{{ number_format($product->price, 0, ',', ' ') }} F</span>
                                <form action="{{ route('cart.store', $product) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn btn-dark rounded-circle p-2 btn-cart-anim" style="width: 40px; height: 40px;">
                                        <i class="fas fa-cart-plus"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center text-muted py-4">Aucun produit.</div>
            @endforelse
        </div>
    </div>
</section>

<!-- MEILLEURES VENTES -->
<section class="py-5 bg-white">
    <div class="container">
        <div class="d-flex align-items-center justify-content-between mb-4">
            <div class="d-flex align-items-center gap-2">
                <h2 class="fw-bold text-brand-black mb-0">Meilleures Ventes</h2>
                <div class="bg-brand-green rounded" style="width: 50px; height: 4px;"></div>
            </div>
            <a href="{{ route('products.index', ['sort' => 'sales']) }}" class="text-brand-green fw-semibold text-decoration-none">Voir tout &rarr;</a>
        </div>
        <div class="row g-4">
            @forelse($popularProducts as $product)
                <div class="col-6 col-md-4 col-lg-3">
                    <div class="card h-100 border-0 shadow-sm product-card-pro">
                        <div class="product-image-box position-relative">
                            <a href="{{ route('products.show', $product->slug) }}" class="text-decoration-none">
                                @if($product->image)
                                    <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}">
                                @else
                                    <div class="d-flex flex-column align-items-center justify-content-center h-100 text-muted">
                                        <i class="fas fa-image fs-1 mb-2"></i>
                                    </div>
                                @endif
                            </a>
                            <span class="badge bg-danger position-absolute" style="top: 10px; left: 10px;">Top Vente</span>
                        </div>
                        <div class="card-body p-3 d-flex flex-column">
                            <a href="{{ route('products.show', $product->slug) }}" class="text-decoration-none">
                                <h3 class="h6 fw-bold text-dark mb-2 text-truncate">{{ $product->name }}</h3>
                            </a>
                            <div class="mt-auto d-flex justify-content-between align-items-center">
                                <span class="fs-5 fw-bold text-brand-green">{{ number_format($product->price, 0, ',', ' ') }} F</span>
                                <form action="{{ route('cart.store', $product) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn btn-dark rounded-circle p-2 btn-cart-anim" style="width: 40px; height: 40px;">
                                        <i class="fas fa-cart-plus"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center text-muted py-4">Aucun produit populaire.</div>
            @endforelse
        </div>
    </div>
</section>
@endsection