@extends('layouts.admin')

@section('title', ($product->exists ? 'Modifier' : 'Ajouter').' un produit — Univers DS')
@section('page_heading', $product->exists ? 'Modifier un produit' : 'Ajouter un produit')

@section('content')
    <div class="admin-content admin-content--narrow">
        <div class="admin-page-heading"><div><span class="eyebrow">Catalogue</span><h1>{{ $product->exists ? 'Modifier le produit' : 'Nouveau produit' }}</h1><p>Renseignez les informations qui seront affichées en boutique.</p></div><a class="text-link" href="{{ route('admin.products.index') }}"><i class="bi bi-arrow-left"></i> Retour aux produits</a></div>
        <form class="admin-panel product-form" method="POST" action="{{ $product->exists ? route('admin.products.update', $product) : route('admin.products.store') }}" enctype="multipart/form-data">
            @csrf
            @if ($product->exists) @method('PUT') @endif
            <div class="form-grid">
                <label class="form-field form-field--full">Nom du produit
                    <input type="text" name="name" value="{{ old('name', $product->name) }}" maxlength="255" required>
                    @error('name')<small class="field-error">{{ $message }}</small>@enderror
                </label>
                <label class="form-field">Catégorie
                    <select name="category_id" required>
                        <option value="">Choisir une catégorie</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" @selected(old('category_id', $product->category_id) == $category->id)>{{ $category->name }}</option>
                        @endforeach
                    </select>
                    @error('category_id')<small class="field-error">{{ $message }}</small>@enderror
                </label>
                <label class="form-field">Stock disponible
                    <input type="number" name="stock" min="0" max="1000000" value="{{ old('stock', $product->stock ?? 0) }}" required>
                    @error('stock')<small class="field-error">{{ $message }}</small>@enderror
                </label>
                <label class="form-field">Prix (FCFA)
                    <input type="number" name="price" min="0" step="1" value="{{ old('price', $product->price) }}" required>
                    @error('price')<small class="field-error">{{ $message }}</small>@enderror
                </label>
                <label class="form-field">Ancien prix (facultatif)
                    <input type="number" name="old_price" min="0" step="1" value="{{ old('old_price', $product->old_price) }}">
                    @error('old_price')<small class="field-error">{{ $message }}</small>@enderror
                </label>
                <label class="form-field">Note affichée (0 à 5)
                    <input type="number" name="rating" min="0" max="5" step="0.1" value="{{ old('rating', $product->rating ?? 0) }}">
                    @error('rating')<small class="field-error">{{ $message }}</small>@enderror
                </label>
                <label class="form-field">Nombre d’avis
                    <input type="number" name="review_count" min="0" value="{{ old('review_count', $product->review_count ?? 0) }}">
                    @error('review_count')<small class="field-error">{{ $message }}</small>@enderror
                </label>
                <label class="form-field form-field--full">Description
                    <textarea name="description" rows="5" maxlength="10000">{{ old('description', $product->description) }}</textarea>
                    @error('description')<small class="field-error">{{ $message }}</small>@enderror
                </label>
                <label class="form-field form-field--full">Image du produit
                    <input type="file" name="image_file" accept="image/*">
                    <small>JPG, PNG, GIF ou WebP, 4 Mo maximum. L’image est stockée sur le disque public.</small>
                    @error('image_file')<small class="field-error">{{ $message }}</small>@enderror
                </label>
                <label class="form-field form-field--full">Ou URL d’image {{ $product->exists ? '(laisser vide pour conserver l’image actuelle)' : '' }}
                    <input type="url" name="image_url" value="{{ old('image_url', \Illuminate\Support\Str::startsWith($product->image_url ?? '', ['http://', 'https://']) ? $product->image_url : '') }}" placeholder="https://…">
                    @error('image_url')<small class="field-error">{{ $message }}</small>@enderror
                </label>
            </div>
            <div class="form-check-row">
                <label><input type="checkbox" name="is_popular" value="1" @checked(old('is_popular', $product->is_popular))> Mettre en avant comme meilleure vente</label>
                <label><input type="checkbox" name="is_new" value="1" @checked(old('is_new', $product->is_new))> Marquer comme nouveauté</label>
            </div>
            <div class="form-actions"><a class="button button--subtle" href="{{ route('admin.products.index') }}">Annuler</a><button type="submit" class="button button--primary">{{ $product->exists ? 'Enregistrer les modifications' : 'Créer le produit' }}</button></div>
        </form>
    </div>
@endsection
