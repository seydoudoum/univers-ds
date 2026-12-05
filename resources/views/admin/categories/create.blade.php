@extends('admin.layouts.app')

@section('title', 'Créer une Catégorie')

@section('content')
<div class="card stat-card">
    <div class="card-body p-4">
        <form action="{{ route('admin.categories.store') }}" method="POST">
            @csrf
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label fw-bold">Nom de la catégorie</label>
                    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" required>
                    @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-bold">Icône (Font Awesome)</label>
                    <input type="text" name="icon" class="form-control" value="{{ old('icon') }}" placeholder="Ex: fa-car, fa-heart">
                    <small class="text-muted">Liste des icônes sur fontawesome.com</small>
                </div>
                <div class="col-12">
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" name="is_popular" id="is_popular" value="1" {{ old('is_popular') ? 'checked' : '' }}>
                        <label class="form-check-label fw-bold" for="is_popular">Afficher dans les catégories populaires (accueil)</label>
                    </div>
                </div>
                <div class="col-12 mt-4">
                    <button type="submit" class="btn btn-brand-green px-4 py-2">Enregistrer</button>
                    <a href="{{ route('admin.categories.index') }}" class="btn btn-light px-4 py-2">Annuler</a>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection