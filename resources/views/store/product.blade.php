@extends('store.layouts.app')

@section('content')
<section class="py-5 bg-white">
    <div class="container">
        <div class="row">
            <!-- BARRE LATÉRALE (Filtres) -->
            <div class="col-lg-3 d-none d-lg-block">
                <div class="card border-0 shadow-sm p-3 mb-4">
                    <h5 class="fw-bold text-brand-black mb-3">Catégories</h5>
                    <ul class="list-unstyled mb-0">
                        @foreach($categories as $category)
                            <li class="mb-2">
                                <a href="{{ route('products.index', ['category' => $category->slug]) }}" class="text-decoration-none text-brand-black hover-text-brand-green d-flex justify-content-between align-items-center">
                                    {{ $category->name }}
                                    <span class="badge bg-light text-dark rounded-pill">0</span>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>

            <!-- LISTE DES PRODUITS -->
            <div class="col-lg-9">
                <div class="d-flex align-items-center gap-2 mb-4">
                    <h1 class="fw-bold text-brand-black mb-0">Tous nos produits</h1>
                    <div class="bg-brand-green rounded" style="width: 50px; height: 4px;"></div>
                </div>

                <div class="row g-4">
                    @forelse($products as $product)
                        <div class="col-6 col-md-4">
                            <div class="card h-100 shadow-sm border-0">
                                <div class="bg-light d-flex align-items-center justify-content-center" style="height: 180px;">
                                    @if($product->image)
                                        <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="img-fluid" style="max-height: 100%; object-fit: cover;">
                                    @else
                                        <span class="text-muted">Image</span>
                                    @endif
                                </div>
                                <div class="card-body p-3">
                                    <h3 class="h6 fw-bold text-brand-black mb-2 text-truncate">{{ $product->name }}</h3>
                                    <div class="d-flex justify-content-between align-items-center mt-2">
                                        <span class="fw-bold text-brand-green">{{ number_format($product->price, 0, ',', ' ') }} FCFA</span>
                                        <form action="{{ route('cart.store', $product) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="btn btn-sm bg-brand-black text-white">
                                                <i class="fas fa-cart-plus"></i>
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="col-12 text-center text-muted py-4">Aucun produit pour le moment.</div>
                    @endforelse
                </div>
                
                <!-- Pagination -->
                <div class="mt-4 d-flex justify-content-center">
                    {{ $products->links() }}
                </div>
            </div>
        </div>
    </div>
</section>
@endsection