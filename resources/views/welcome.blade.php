@extends('layouts.app')

@section('content')
<!-- HERO SECTION -->
<section class="bg-brand-black text-white py-20">
    <div class="max-w-7xl mx-auto px-4 text-center">
        <h1 class="text-4xl md:text-5xl font-extrabold mb-6">Bienvenue sur Univers DS</h1>
        <p class="text-lg md:text-xl text-gray-300 mb-8 max-w-2xl mx-auto">
            Votre boutique multi-produits au Mali. Livraison rapide et sécurisée.
        </p>
        <a href="{{ route('products.index') }}" class="inline-block bg-brand-green hover:bg-brand-green-hover text-white font-bold py-3 px-8 rounded-lg transition text-lg">
            Découvrir la boutique
        </a>
    </div>
</section>

<!-- CATÉGORIES POPULAIRES -->
<section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4">
        <div class="flex items-center gap-2 mb-8">
            <h2 class="text-2xl font-bold text-brand-black">Catégories Populaires</h2>
            <div class="w-12 h-1 bg-brand-green rounded mt-1"></div>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-6 gap-4">
            @forelse($categories as $category)
                <a href="{{ route('products.index', ['category' => $category->slug]) }}" class="border border-gray-200 rounded-xl p-6 flex flex-col items-center justify-center gap-3 hover:border-brand-green hover:shadow-md transition group bg-white">
                    <svg class="w-8 h-8 text-brand-black group-hover:text-brand-green transition" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                    <span class="text-sm font-semibold text-brand-black text-center">{{ $category->name }}</span>
                </a>
            @empty
                <div class="col-span-full text-center py-8 text-gray-500">
                    Aucune catégorie populaire pour le moment.
                </div>
            @endforelse
        </div>
    </div>
</section>

<!-- NOUVEAUTÉS -->
<section class="py-16 bg-brand-light">
    <div class="max-w-7xl mx-auto px-4">
        <div class="flex items-center justify-between mb-8">
            <div class="flex items-center gap-2">
                <h2 class="text-2xl font-bold text-brand-black">Nouveautés</h2>
                <div class="w-12 h-1 bg-brand-green rounded mt-1"></div>
            </div>
            <a href="{{ route('products.index') }}" class="text-brand-green font-semibold hover:underline">Voir tout &rarr;</a>
        </div>
        
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @forelse($products as $product)
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-md transition">
                    <div class="h-48 bg-gray-100 flex items-center justify-center">
                        @if($product->image)
                            <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="object-cover w-full h-full">
                        @else
                            <span class="text-gray-400">Image</span>
                        @endif
                    </div>
                    <div class="p-4">
                        <h3 class="font-bold text-brand-black mb-1 truncate">{{ $product->name }}</h3>
                        <div class="flex items-center gap-1 text-sm text-gray-500 mb-2">
                            <span class="text-yellow-400">★</span> {{ $product->rating }} 
                            <span>({{ $product->sales_count }} vendus)</span>
                        </div>
                        <div class="flex justify-between items-center mt-4">
                            <span class="text-lg font-bold text-brand-green">{{ number_format($product->price, 0, ',', ' ') }} FCFA</span>
                            <form action="{{ route('cart.store', $product) }}" method="POST">
                                @csrf
                                <button type="submit" class="bg-brand-black hover:bg-gray-800 text-white p-2 rounded-lg transition">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-full text-center py-8 text-gray-500">
                    Aucun produit pour le moment.
                </div>
            @endforelse
        </div>
    </div>
</section>
@endsection