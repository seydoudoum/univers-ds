@extends('store.layouts.app')

@section('title', $product->name . ' - ' . number_format($product->price, 0, ',', ' ') . ' FCFA | Univers DS')
@section('meta_description', $product->description ?? 'Achetez ' . $product->name . ' sur Univers DS. Livraison rapide au Mali.')
@section('og_title', $product->name . ' - ' . number_format($product->price, 0, ',', ' ') . ' FCFA')
@section('og_description', 'Commandez ' . $product->name . ' sur Univers DS. Livraison rapide et sécurisée au Mali.')
@section('og_image', asset('storage/' . $product->image))

@section('content')
<div class="container py-5">
    <div class="row">
        <!-- GALERIE D'IMAGES AVEC SLIDER AUTOMATIQUE -->
        <div class="col-md-6 mb-4">
            <div class="card border-0 shadow-sm p-3">
                <!-- Image principale avec slider automatique -->
                <div class="bg-light d-flex align-items-center justify-content-center mb-3 position-relative" 
                     style="height: 400px; border-radius: 10px; overflow: hidden;">
                    @php
                        // On prépare la liste des images (image principale + galerie)
                        $allImages = [];
                        if ($product->image) {
                            $allImages[] = asset('storage/' . $product->image);
                        }
                        foreach ($product->images as $img) {
                            $allImages[] = asset('storage/' . $img->image_path);
                        }
                    @endphp
                    
                    @if(count($allImages) > 0)
                        <!-- Images du slider -->
                        @foreach($allImages as $index => $imgUrl)
                            <img src="{{ $imgUrl }}" 
                                 alt="{{ $product->name }}" 
                                 class="slider-image {{ $index == 0 ? 'active' : '' }}"
                                 id="sliderImage{{ $index }}"
                                 style="width: 100%; height: 100%; object-fit: cover; object-position: center; position: absolute; top: 0; left: 0; opacity: 0; transition: opacity 0.5s ease;">
                        @endforeach
                    @else
                        <span class="text-muted text-center"><i class="fas fa-image fs-1"></i><br>Aucune image</span>
                    @endif
                </div>

                <!-- Miniatures (Galerie) -->
                @if(count($allImages) > 0)
                    <div class="d-flex gap-2 overflow-auto pb-2">
                        @foreach($allImages as $index => $imgUrl)
                            <img src="{{ $imgUrl }}" 
                                 class="img-thumbnail thumbnail-img {{ $index == 0 ? 'border-brand-green' : '' }}" 
                                 style="width: 70px; height: 70px; object-fit: cover; cursor: pointer; {{ $index == 0 ? 'border: 2px solid #2D6A4F;' : '' }}"
                                 onclick="changeImage({{ $index }})">
                        @endforeach
                    </div>
                @endif
            </div>
        </div>

        <!-- DÉTAILS DU PRODUIT -->
        <div class="col-md-6">
            <h1 class="fw-bold text-brand-black mb-3">{{ $product->name }}</h1>
            
            <div class="d-flex align-items-center gap-2 mb-3">
                <span class="text-warning"><i class="fas fa-star"></i></span>
                <span class="fw-bold">{{ $product->rating ?? '4.5' }}</span>
                <span class="text-muted">({{ $product->sales_count ?? '120' }} vendus)</span>
            </div>

            <h2 class="text-brand-green fw-bold mb-4">
                @if($product->is_promo && $product->promo_price)
                    {{ number_format($product->promo_price, 0, ',', ' ') }} FCFA
                    <small class="text-muted text-decoration-line-through fs-6">{{ number_format($product->price, 0, ',', ' ') }} FCFA</small>
                @else
                    {{ number_format($product->price, 0, ',', ' ') }} FCFA
                @endif
            </h2>

            <p class="text-muted mb-4">{{ $product->description ?? 'Aucune description disponible pour ce produit.' }}</p>

            <div class="mb-4">
                <span class="fw-bold">Disponibilité : </span>
                @if($product->stock > 0)
                    <span class="text-success fw-bold">En stock ({{ $product->stock }} disponibles)</span>
                @else
                    <span class="text-danger fw-bold">Rupture de stock</span>
                @endif
            </div>

            <form action="{{ route('cart.store', $product) }}" method="POST" class="mb-4">
                @csrf
                <div class="row g-3 align-items-end">
                    <div class="col-4">
                        <label class="form-label fw-bold">Quantité</label>
                        <input type="number" name="quantity" class="form-control" value="1" min="1" max="{{ $product->stock }}">
                    </div>
                    <div class="col-8">
                        <button type="submit" class="btn btn-brand-green btn-lg w-100 py-3 fw-bold">
                            <i class="fas fa-cart-plus me-2"></i> Ajouter au panier
                        </button>
                    </div>
                </div>
            </form>

            <!-- BOUTON WHATSAPP -->
            <a href="https://wa.me/{{ \App\Models\Setting::get('whatsapp', '22352229523') }}?text=Bonjour%20Univers%20DS,%20je%20souhaite%20commander%20le%20produit%20:%20{{ urlencode($product->name) }}%20au%20prix%20de%20{{ number_format($product->is_promo ? $product->promo_price : $product->price, 0, ',', ' ') }}%20FCFA." 
               target="_blank" 
               class="btn w-100 py-3 fw-bold mb-3" 
               style="background-color: #25D366; color: white; border-radius: 10px; font-size: 1.1rem;">
                <i class="fab fa-whatsapp me-2"></i> Commander sur WhatsApp
            </a>

            <a href="{{ route('products.index') }}" class="btn btn-outline-dark w-100">
                <i class="fas fa-arrow-left me-2"></i> Retour à la boutique
            </a>
        </div>
    </div>

    <!-- PRODUITS SIMILAIRES -->
    @if($relatedProducts->count() > 0)
        <div class="mt-5 pt-5 border-top">
            <h3 class="fw-bold text-brand-black mb-4">Produits similaires</h3>
            <div class="row g-4">
                @foreach($relatedProducts as $related)
                    <div class="col-6 col-md-3">
                        <div class="card h-100 shadow-sm border-0 product-card-pro">
                            <a href="{{ route('products.show', $related->slug) }}" class="text-decoration-none">
                                <div class="product-image-box p-3 bg-white d-flex align-items-center justify-content-center" style="height: 180px;">
                                    @if($related->image)
                                        <img src="{{ asset('storage/' . $related->image) }}" alt="{{ $related->name }}" class="img-fluid" style="max-height: 100%; object-fit: contain;">
                                    @else
                                        <i class="fas fa-image text-muted fs-1"></i>
                                    @endif
                                </div>
                            </a>
                            <div class="card-body p-3">
                                <a href="{{ route('products.show', $related->slug) }}" class="text-decoration-none">
                                    <h4 class="h6 fw-bold text-dark mb-2 text-truncate">{{ $related->name }}</h4>
                                </a>
                                <div class="d-flex justify-content-between align-items-center mt-2">
                                    <span class="fw-bold text-brand-green">{{ number_format($related->price, 0, ',', ' ') }} F</span>
                                    <a href="{{ route('products.show', $related->slug) }}" class="btn btn-sm bg-brand-black text-white">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif
</div>
@endsection

@push('scripts')
<script>
    // Gestion du slider d'images
    let currentImageIndex = 0;
    const images = document.querySelectorAll('.slider-image');
    const totalImages = images.length;
    let slideInterval;

    // Afficher la première image au chargement
    if (totalImages > 0) {
        images[0].style.opacity = '1';
        images[0].classList.add('active');
    }

    // Fonction pour changer d'image (appelée par les miniatures)
    function changeImage(index) {
        // Cacher toutes les images
        images.forEach(img => {
            img.style.opacity = '0';
            img.classList.remove('active');
        });
        
        // Afficher l'image sélectionnée
        images[index].style.opacity = '1';
        images[index].classList.add('active');
        currentImageIndex = index;

        // Mettre à jour la bordure des miniatures
        document.querySelectorAll('.thumbnail-img').forEach((thumb, i) => {
            if (i === index) {
                thumb.style.border = '2px solid #2D6A4F';
                thumb.classList.add('border-brand-green');
            } else {
                thumb.style.border = '1px solid #dee2e6';
                thumb.classList.remove('border-brand-green');
            }
        });

        // Réinitialiser l'intervalle automatique
        resetInterval();
    }

    // Fonction pour passer à l'image suivante automatiquement
    function nextImage() {
        if (totalImages <= 1) return;
        
        let nextIndex = (currentImageIndex + 1) % totalImages;
        changeImage(nextIndex);
    }

    // Démarrer l'intervalle automatique (3 secondes)
    function startInterval() {
        if (totalImages > 1) {
            slideInterval = setInterval(nextImage, 3000);
        }
    }

    // Réinitialiser l'intervalle (après un clic manuel)
    function resetInterval() {
        clearInterval(slideInterval);
        startInterval();
    }

    // Démarrer le slider au chargement
    document.addEventListener('DOMContentLoaded', function() {
        startInterval();
    });
</script>
@endpush