@extends('admin.layouts.app')

@section('title', 'Ajouter un Slide')

@section('content')
<div class="card stat-card">
    <div class="card-body p-4">

        <!-- AFFICHAGE DES ERREURS DE VALIDATION -->
        @if ($errors->any())
            <div class="alert alert-danger">
                <strong>Erreur :</strong>
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.slides.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label fw-bold">Titre</label>
                    <input type="text" name="title" class="form-control @error('title') is-invalid @enderror" value="{{ old('title') }}">
                    @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-bold">Sous-titre</label>
                    <input type="text" name="subtitle" class="form-control @error('subtitle') is-invalid @enderror" value="{{ old('subtitle') }}">
                    @error('subtitle') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-12">
                    <label class="form-label fw-bold">Média (Image ou Vidéo MP4, max 10Mo)</label>
                    <input type="file" name="media" class="form-control @error('media') is-invalid @enderror" required>
                    @error('media') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-bold">Texte du bouton</label>
                    <input type="text" name="button_text" class="form-control" value="{{ old('button_text') }}">
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-bold">Lien du bouton (ex: /produits)</label>
                    <input type="text" name="button_link" class="form-control" value="{{ old('button_link') }}">
                </div>
                <div class="col-12 mt-4">
                    <button type="submit" class="btn btn-brand-green px-4 py-2">Enregistrer</button>
                    <a href="{{ route('admin.slides.index') }}" class="btn btn-light px-4 py-2">Annuler</a>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection