
@extends('admin.layouts.app')

@section('title', 'Modifier un rôle')

@section('content')
<div class="card stat-card">
    <div class="card-header bg-white border-0 pt-3">
        <h5 class="fw-bold mb-0">Modifier le rôle : {{ $role->name }}</h5>
    </div>

    <div class="card-body p-4">

        @if($errors->any())
            <div class="alert alert-danger">
                <strong>Veuillez corriger les erreurs suivantes :</strong>
                <ul class="mb-0 mt-2">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @php
            $selectedPermissions = array_map(
                'intval',
                old('permissions', $rolePermissions)
            );
        @endphp

        <form action="{{ route('admin.roles.update', $role) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label fw-bold">Nom du rôle</label>
                    <input type="text"
                           name="name"
                           class="form-control"
                           value="{{ old('name', $role->name) }}"
                           maxlength="255"
                           required>
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-bold">Slug</label>
                    <input type="text"
                           class="form-control"
                           value="{{ $role->slug }}"
                           disabled>
                    <small class="text-muted">
                        Le slug ne peut pas être modifié ici.
                    </small>
                </div>

                <div class="col-12">
                    <label class="form-label fw-bold">Description</label>
                    <textarea name="description"
                              class="form-control"
                              rows="2"
                              maxlength="1000">{{ old('description', $role->description) }}</textarea>
                </div>

                <div class="col-12 mt-4">
                    <h5 class="fw-bold mb-3">Permissions du rôle</h5>

                    @foreach($permissions as $group => $perms)
                        <div class="card mb-3 border">
                            <div class="card-header bg-light fw-bold">
                                {{ $group ?: 'Autres permissions' }}
                            </div>

                            <div class="card-body">
                                <div class="row">
                                    @foreach($perms as $perm)
                                        <div class="col-md-4 mb-2">
                                            <div class="form-check">
                                                <input class="form-check-input"
                                                       type="checkbox"
                                                       name="permissions[]"
                                                       value="{{ $perm->id }}"
                                                       id="perm_{{ $perm->id }}"
                                                       @checked(in_array($perm->id, $selectedPermissions))>

                                                <label class="form-check-label"
                                                       for="perm_{{ $perm->id }}">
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
                    <button type="submit" class="btn btn-brand-green px-4 py-2">
                        <i class="fas fa-save me-1"></i> Mettre à jour
                    </button>

                    <a href="{{ route('admin.roles.index') }}"
                       class="btn btn-light px-4 py-2">
                        Annuler
                    </a>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
