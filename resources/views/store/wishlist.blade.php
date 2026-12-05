@extends('store.layouts.app')

@section('content')
<section class="py-5 bg-white">
    <div class="container">
        <div class="d-flex align-items-center gap-2 mb-4">
            <h1 class="fw-bold text-brand-black mb-0">Mes Favoris</h1>
            <div class="bg-brand-green rounded" style="width: 50px; height: 4px;"></div>
        </div>

        @if($wishlists->count() > 0)
            <div class="row g-4">
                @foreach($wishlists as $wishlist)
                    @if($wishlist->product)
                        <div class="col-6 col-md-4 col-lg-3">
                            <div class="card h-100 border-0 shadow-sm product-card-pro">
                                <a href="{{ route('products.show', $wishlist->product->slug) }}" class="text-decoration-none">
                                    <div class="product-image-box">
                                        @if($wishlist->product->image)
                                            <img src="{{ asset('storage/' . $wishlist->product->image) }}" alt="{{ $wishlist->product->name }}">
                                        @else
                                            <div class="d-flex flex-column align-items-center justify-content-center h-100 text-muted">
                                                <i class="fas fa-image fs-1 mb-2"></i>
                                            </div>
                                        @endif
                                    </div>
                                </a>
                                <div class="card-body p-3">
                                    <h3 class="h6 fw-bold text-dark mb-2 text-truncate">{{ $wishlist->product->name }}</h3>
                                    <div class="d-flex justify-content-between align-items-center mt-2">
                                        <span class="fw-bold text-brand-green">{{ number_format($wishlist->product->price, 0, ',', ' ') }} F</span>
                                        <form action="{{ route('wishlist.toggle', $wishlist->product) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-outline-danger">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif
                @endforeach
            </div>
        @else
            <div class="text-center py-5">
                <i class="fas fa-heart text-muted mb-3" style="font-size: 4rem;"></i>
                <h3 class="fw-bold text-brand-black">Votre liste de favoris est vide</h3>
                <p class="text-muted mb-4">Ajoutez des produits à vos favoris en cliquant sur le cœur.</p>
                <a href="{{ route('products.index') }}" class="btn btn-brand-green px-4 py-2 fw-bold">Voir la boutique</a>
            </div>
        @endif
    </div>
</section>
@endsection