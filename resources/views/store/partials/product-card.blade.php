@php
    $imageUrl = \Illuminate\Support\Str::startsWith($product->image_url ?? '', ['http://', 'https://', '/'])
        ? $product->image_url
        : \Illuminate\Support\Facades\Storage::url($product->image_url);
    $shareText = $product->name.' — '.route('products.show', $product->slug);
@endphp
<article class="product-card">
    <a class="product-card__image" href="{{ route('products.show', $product->slug) }}">
        <img src="{{ $imageUrl }}" alt="{{ $product->name }}" loading="lazy">
        <span class="product-badges">
            <span class="product-badge product-badge--verified"><i class="bi bi-patch-check-fill"></i> Vérifié</span>
            @if ($product->is_popular)
                <span class="product-badge product-badge--hot"><i class="bi bi-fire"></i> Top vente</span>
            @elseif (!empty($product->old_price) && $product->old_price > $product->price)
                <span class="product-badge product-badge--sale">Promo</span>
            @endif
        </span>
    </a>
    <div class="product-card__body">
        <a class="product-card__title" href="{{ route('products.show', $product->slug) }}">{{ $product->name }}</a>
        @if ($product->category)
            <span class="product-card__category">{{ $product->category->name }}</span>
        @endif
        <div class="product-rating">
            @if (($product->rating ?? 0) > 0)
                <span class="product-rating__stars" aria-label="Note {{ number_format($product->rating, 1, ',', '') }} sur 5">
                    <i class="bi bi-star-fill"></i> {{ number_format($product->rating, 1, ',', '') }}
                </span>
                <span>({{ number_format($product->review_count ?? 0, 0, ',', ' ') }} avis)</span>
            @else
                <span class="product-rating__stars"><i class="bi bi-star"></i> Nouveau</span>
            @endif
            @if (($product->units_sold ?? 0) > 0)
                <span class="product-rating__sales">{{ number_format($product->units_sold, 0, ',', ' ') }} vendu(s)</span>
            @endif
        </div>
        <div class="product-card__price">
            <strong>{{ number_format($product->price, 0, ',', ' ') }} FCFA</strong>
            @if ($product->old_price && $product->old_price > $product->price)
                <del>{{ number_format($product->old_price, 0, ',', ' ') }} FCFA</del>
            @endif
        </div>
        <div class="product-card__actions">
            <form method="POST" action="{{ route('cart.store', $product) }}">
                @csrf
                <input type="hidden" name="quantity" value="1">
                <button class="button button--add" type="submit" @disabled($product->stock < 1)>
                    <i class="bi bi-bag-plus"></i><span>Ajouter</span>
                </button>
            </form>
            <a class="button button--whatsapp" href="https://wa.me/?text={{ rawurlencode($shareText) }}" target="_blank" rel="noopener noreferrer" aria-label="Partager {{ $product->name }} sur WhatsApp">
                <i class="bi bi-whatsapp"></i>
            </a>
        </div>
    </div>
</article>
