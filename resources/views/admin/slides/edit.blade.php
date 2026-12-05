@extends('admin.layouts.app')

@section('title', 'Modifier le Slide')

@section('content')
<div class="card stat-card">
    <div class="card-body p-4">
        <form action="{{ route('admin.slides.update', $slide) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label fw-bold">Titre</label>
                    <input type="text" name="title" class="form-control" value="{{ old('title', $slide->title) }}">
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-bold">Sous-titre</label>
                    <input type="text" name="subtitle" class="form-control" value="{{ old('subtitle', $slide->subtitle) }}">
                </div>
                <div class="col-12">
                    <label class="form-label fw-bold">Média actuel</label><br>
                    @if($slide->media_type == 'video')
                        <video src="{{ asset('storage/' . $slide->media_path) }}" style="height: 100px;" controls></video>
                    @else
                        <img src="{{ Str::startsWith($slide->media_path, 'http') ? $slide->media_path : asset('storage/' . $slide->media_path) }}" style="height: 100px;">
                    @endif
                    <br><br>
                    <label class="form-label fw-bold">Nouveau média (optionnel)</label>
                    <input type="file" name="media" class="form-control">
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-bold">Texte du bouton</label>
                    <input type="text" name="button_text" class="form-control" value="{{ old('button_text', $slide->button_text) }}">
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-bold">Lien du bouton</label>
                    <input type="text" name="button_link" class="form-control" value="{{ old('button_link', $slide->button_link) }}">
                </div>
                <div class="col-12 mt-4">
                    <button type="submit" class="btn btn-brand-green px-4 py-2">Mettre à jour</button>
                    <a href="{{ route('admin.slides.index') }}" class="btn btn-light px-4 py-2">Annuler</a>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection