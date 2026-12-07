
@extends('admin.layouts.app')

@section('title', 'Gestion des Rôles')

@section('content')
<div class="card stat-card">
    <div class="card-header bg-white border-0 pt-3 pb-0 d-flex justify-content-between align-items-center">
        <div>
            <h5 class="fw-bold mb-1">Rôles et Permissions</h5>
            <p class="text-muted small mb-0">Gestion des accès à DS Univer</p>
        </div>

        @if($isSuperadmin)
            <a href="{{ route('admin.roles.create') }}" class="btn btn-brand-green">
                <i class="fas fa-plus me-1"></i> Nouveau rôle
            </a>
        @endif
    </div>

    <div class="card-body p-0 mt-3">
        @if(session('success'))
            <div class="alert alert-success mx-3">{{ session('success') }}</div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger mx-3">{{ session('error') }}</div>
        @endif

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">Nom</th>
                        <th>Slug</th>
                        <th>Description</th>
                        <th>Utilisateurs</th>
                        <th>Permissions</th>
                        <th class="text-end pe-4">Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($roles as $role)
                        <tr>
                            <td class="ps-4 fw-bold">
                                {{ $role->name }}

                                @if($role->slug === 'superadmin')
                                    <span class="badge bg-danger ms-1">Système</span>
                                @elseif($role->slug === 'admin')
                                    <span class="badge bg-primary ms-1">Système</span>
                                @endif
                            </td>

                            <td><code>{{ $role->slug }}</code></td>

                            <td>{{ $role->description ?: '-' }}</td>

                            <td>
                                <span class="badge bg-primary">
                                    {{ $role->users_count }}
                                </span>
                            </td>

                            <td>
                                <span class="badge bg-secondary">
                                    {{ $role->permissions_count }}
                                </span>
                            </td>

                            <td class="text-end pe-4">
                                @if($isSuperadmin && $role->slug !== 'superadmin')
                                    <a href="{{ route('admin.roles.edit', $role) }}"
                                       class="btn btn-sm btn-outline-primary"
                                       title="Modifier">
                                        <i class="fas fa-edit"></i>
                                    </a>

                                    @if(
                                        !in_array($role->slug, ['superadmin', 'admin'], true)
                                        && $role->users_count === 0
                                    )
                                        <form action="{{ route('admin.roles.destroy', $role) }}"
                                              method="POST"
                                              class="d-inline"
                                              onsubmit="return confirm('Voulez-vous vraiment supprimer ce rôle ?');">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="btn btn-sm btn-outline-danger"
                                                    title="Supprimer">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    @endif
                                @else
                                    <span class="text-muted small">
                                        {{ $role->slug === 'superadmin' ? 'Protégé' : 'Consultation' }}
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-4 text-muted">
                                Aucun rôle enregistré.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
