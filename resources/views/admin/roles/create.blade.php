@extends('admin.layouts.app')

@section('title', 'Créer un Rôle')

@section('content')
<div class="card stat-card">
    <div class="card-body p-4">
        <form action="{{ route('admin.roles.store') }}" method="POST">
            @csrf
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label fw-bold">Nom du rôle</label>
                    <input type="text" name="name" class="form-control" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-bold">Slug (unique)</label>
                    <input type="text" name="slug" class="form-control" required>
                </div>
                <div class="col-12">
                    <label class="form-label fw-bold">Description</label>
                    <textarea name="description" class="form-control" rows="2"></textarea>
                </div>
                
                <div class="col-12 mt-4">
                    <h5 class="fw-bold mb-3">Permissions</h5>
                    @foreach($permissions as $group => $perms)
                        <div class="card mb-3 border">
                            <div class="card-header bg-light fw-bold">{{ $group }}</div>
                            <div class="card-body">
                                <div class="row">
                                    @foreach($perms as $perm)
                                        <div class="col-md-4">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" name="permissions[]" value="{{ $perm->id }}" id="perm_{{ $perm->id }}">
                                                <label class="form-check-label" for="perm_{{ $perm->id }}">
                                                    {{ $perm->name }}
                                                </label>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="col-12 mt-4">
                    <button type="submit" class="btn btn-brand-green px-4 py-2">Enregistrer</button>
                    <a href="{{ route('admin.roles.index') }}" class="btn btn-light px-4 py-2">Annuler</a>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection