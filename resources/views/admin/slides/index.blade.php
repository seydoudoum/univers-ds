@extends('admin.layouts.app')

@section('title', 'Gestion du Carrousel')

@section('content')
<div class="card stat-card">
    <div class="card-header bg-white border-0 pt-3 pb-0 d-flex justify-content-between align-items-center">
        <h5 class="fw-bold mb-0">Slides du Carrousel</h5>
        <a href="{{ route('admin.slides.create') }}" class="btn btn-brand-green">
            <i class="fas fa-plus me-1"></i> Nouveau Slide
        </a>
    </div>
    <div class="card-body p-0 mt-3">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">Aperçu</th>
                        <th>Titre</th>
                        <th>Type</th>
                        <th>Ordre</th>
                        <th class="text-end pe-4">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($slides as $slide)
                        <tr>
                            <td class="ps-4">
                                <div class="bg-light rounded d-flex align-items-center justify-content-center" style="width: 80px; height: 50px; overflow: hidden;">
                                    @if($slide->media_type == 'video')
                                        <video src="{{ asset('storage/' . $slide->media_path) }}" muted style="width: 100%; height: 100%; object-fit: cover;"></video>
                                    @else
                                        <img src="{{ Str::startsWith($slide->media_path, 'http') ? $slide->media_path : asset('storage/' . $slide->media_path) }}" style="width: 100%; height: 100%; object-fit: cover;">
                                    @endif
                                </div>
                            </td>
                            <td class="fw-bold">{{ $slide->title ?? 'Sans titre' }}</td>
                            <td>
                                @if($slide->media_type == 'video')
                                    <span class="badge bg-danger">Vidéo</span>
                                @else
                                    <span class="badge bg-primary">Image</span>
                                @endif
                            </td>
                            <td>{{ $slide->order }}</td>
                            <td class="text-end pe-4">
                                <a href="{{ route('admin.slides.edit', $slide) }}" class="btn btn-sm btn-outline-primary"><i class="fas fa-edit"></i></a>
                                <form action="{{ route('admin.slides.destroy', $slide) }}" method="POST" class="d-inline" onsubmit="return confirm('Supprimer ce slide ?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger"><i class="fas fa-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-center py-4 text-muted">Aucun slide pour le moment.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection