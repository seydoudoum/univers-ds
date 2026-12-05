@extends('store.layouts.app')

@section('title', 'Tous nos produits - Univers DS')
@section('meta_description', 'Découvrez tous nos produits sur Univers DS. Électronique, mode, maison, beauté. Livraison rapide au Mali.')
@section('og_title', 'Tous nos produits - Univers DS')
@section('og_description', 'Découvrez notre catalogue de produits à prix imbattables.')

@section('content')
<section class="py-5 bg-white">
    <div class="container">
        <div class="row">
            <div class="col-lg-3 d-none d-lg-block">
                <div class="card border-0 shadow-sm p-3 mb-4">
                    <h5 class="fw-bold text-brand-black mb-3">Catégories</h5>
                    <ul class="list-unstyled mb-0">
                        <li class="mb-2">
                            <a href="{{ route('products.index') }}" class="text-decoration-none text-brand-black hover-text-brand-green d-flex justify-content-between">Toutes les catégories</a>
                        </li>
                        @foreach($categories as $category)
                            <li class="mb-2">
                                <a href="{{ route('products.index', ['category' => $category->slug]) }}" class="text-decoration-none d-flex justify-content-between {{ request('category') == $category->slug ? 'fw-bold text-brand-green' : 'text-brand-black hover-text-brand-green' }}">{{ $category->name }}</a>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>

            <div class="col-lg-9">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div class="d-flex align-items-center gap-2">
                        <h1 class="fw-bold text-brand-black mb-0">Nos produits</h1>
                        <div class="bg-brand-green rounded" style="width: 50px; height: 4px;"></div>
                    </div>
                    
                    <form action="{{ route('products.index') }}" method="GET" class="d-flex align-items-center gap-2">
                        @if(request('category')) <input type="hidden" name="category" value="{{ request('category') }}"> @endif
                        @if(request('search')) <input type="hidden" name="search" value="{{ request('search') }}"> @endif
                        <label class="fw-bold small text-muted">Trier par :</label>
                        <select name="sort" class="form-select form-select-sm" onchange="this.form.submit()" style="width: 200px;">
                            <option value="latest" {{ request('sort') == 'latest' ? 'selected' : '' }}>Nouveautés</option>
                            <option value="price_asc" {{ request('sort') == 'price_asc' ? 'selected' : '' }}>Prix croissant</option>
                            <option value="price_desc" {{ request('sort') == 'price_desc' ? 'selected' : '' }}>Prix décroissant</option>
                            <option value="name_asc" {{ request('sort') == 'name_asc' ? 'selected' : '' }}>Nom (A-Z)</option>
                        </select>
                    </form>
                </div>

                @if(request('search'))
                    <div class="alert alert-info mb-4">
                        Résultats pour : <strong>"{{ request('search') }}"</strong>
                        <a href="{{ route('products.index') }}" class="float-end text-decoration-none">Effacer</a>
                    </div>
                @endif

                <div class="row g-4">
                    @forelse($products as $product)
                        <div class="col-6 col-md-4">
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
                                    @auth
                                        @php
                                            $isFavorite = \App\Models\Wishlist::where('user_id', Auth::id())->where('product_id', $product->id)->exists();
                                        @endphp
                                        <form action="{{ route('wishlist.toggle', $product) }}" method="POST" class="position-absolute" style="top: 10px; right: 10px;">
                                            @csrf
                                            <button type="submit" class="btn btn-light rounded-circle p-2 shadow-sm" style="width: 40px; height: 40px;">
                                                <i class="fas fa-heart {{ $isFavorite ? 'text-danger' : 'text-muted' }}"></i>
                                            </button>
                                        </form>
                                    @endauth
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
                        <div class="col-12 text-center py-5">
                            <i class="fas fa-search text-muted mb-3" style="font-size: 3rem;"></i>
                            <h4 class="text-muted">Aucun produit trouvé</h4>
                            <a href="{{ route('products.index') }}" class="btn btn-brand-green mt-3">Voir tous les produits</a>
                        </div>
                    @endforelse
                </div>
                
                <div class="mt-4 d-flex justify-content-center">
                    {{ $products->links() }}
                </div>
            </div>
        </div>
    </div>
</section>
@endsection