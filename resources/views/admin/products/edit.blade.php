@extends('admin.layouts.app')

@section('title', 'Modifier le Produit')

@section('content')
<div class="card stat-card">
    <div class="card-body p-4">
        <form action="{{ route('admin.products.update', $product) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="row g-3">
                <div class="col-md-8">
                    <label class="form-label fw-bold">Nom du produit</label>
                    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $product->name) }}" required>
                    @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-bold">Catégorie</label>
                    <select name="category_id" class="form-select @error('category_id') is-invalid @enderror" required>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ old('category_id', $product->category_id) == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                        @endforeach
                    </select>
                    @error('category_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-bold">Prix (FCFA)</label>
                    <input type="number" name="price" class="form-control @error('price') is-invalid @enderror" value="{{ old('price', $product->price) }}" required>
                    @error('price') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-bold">Stock</label>
                    <input type="number" name="stock" class="form-control @error('stock') is-invalid @enderror" value="{{ old('stock', $product->stock) }}" required>
                    @error('stock') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-12">
                    <label class="form-label fw-bold">Description</label>
                    <textarea name="description" class="form-control" rows="4">{{ old('description', $product->description) }}</textarea>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-bold">Image principale actuelle</label><br>
                    @if($product->image)
                        <img src="{{ asset('storage/' . $product->image) }}" class="img-thumbnail mb-2" style="max-height: 150px;">
                    @else
                        <p class="text-muted">Aucune image</p>
                    @endif
                    <label class="form-label fw-bold">Nouvelle image principale (optionnel)</label>
                    <input type="file" name="image" class="form-control @error('image') is-invalid @enderror">
                    @error('image') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-bold">Galerie actuelle</label>
                    <div class="d-flex gap-2 flex-wrap">
                        @foreach($product->images as $img)
                            <img src="{{ asset('storage/' . $img->image_path) }}" class="img-thumbnail" style="width: 80px; height: 80px; object-fit: cover;">
                        @endforeach
                    </div>
                    <label class="form-label fw-bold mt-2">Ajouter des images à la galerie</label>
                    <input type="file" name="gallery[]" class="form-control" multiple>
                </div>
                
                <!-- CHAMPS PROMOTION -->
                <div class="col-md-6">
                    <div class="form-check form-switch mt-3">
                        <input class="form-check-input" type="checkbox" name="is_promo" id="is_promo" value="1" {{ $product->is_promo ? 'checked' : '' }}>
                        <label class="form-check-label fw-bold" for="is_promo">Mettre en promotion</label>
                    </div>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-bold">Prix promotionnel (FCFA)</label>
                    <input type="number" name="promo_price" class="form-control" value="{{ $product->promo_price }}" placeholder="Ex: 350000">
                    <small class="text-muted">Laissez vide si pas de promo.</small>
                </div>

                <div class="col-12 mt-4">
                    <button type="submit" class="btn btn-brand-green px-4 py-2"><i class="fas fa-save me-2"></i>Mettre à jour</button>
                    <a href="{{ route('admin.products.index') }}" class="btn btn-light px-4 py-2">Annuler</a>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection