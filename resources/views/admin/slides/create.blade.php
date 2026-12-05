@extends('admin.layouts.app')

@section('title', 'Ajouter un Slide')

@section('content')
<div class="card stat-card">
    <div class="card-body p-4">
        <form action="{{ route('admin.slides.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label fw-bold">Titre</label>
                    <input type="text" name="title" class="form-control" value="{{ old('title') }}">
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-bold">Sous-titre</label>
                    <input type="text" name="subtitle" class="form-control" value="{{ old('subtitle') }}">
                </div>
                <div class="col-12">
                    <label class="form-label fw-bold">Média (Image ou Vidéo MP4, max 10Mo)</label>
                    <input type="file" name="media" class="form-control" required>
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