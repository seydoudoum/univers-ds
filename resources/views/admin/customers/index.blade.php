
@extends('admin.layouts.app')

@section('title', 'Gestion des Clients')

@section('content')

<div class="card stat-card">
    <div class="card-header bg-white border-0 pt-3 pb-0">
        <h5 class="fw-bold mb-0">Tous les utilisateurs</h5>
        <p class="text-muted small mb-0 mt-1">
            Gestion des comptes et attribution des rôles.
        </p>
    </div>

    <div class="card-body p-0 mt-3">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">Nom</th>
                        <th>Email</th>
                        <th>Commandes</th>
                        <th>Total dépensé</th>
                        <th>Rôle</th>
                        <th class="text-end pe-4">Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($customers as $customer)
                        <tr>
                            <td class="ps-4 fw-bold">
                                {{ $customer->name }}
                            </td>

                            <td>{{ $customer->email }}</td>

                            <td>
                                <span class="badge bg-primary">
                                    {{ $customer->orders_count }}
                                </span>
                            </td>

                            <td class="fw-bold text-brand-green">
                                {{ number_format($customer->orders_sum_total_amount ?? 0, 0, ',', ' ') }} F
                            </td>

                            <td>
                                @if($customer->role)
                                    <span class="badge bg-{{
                                        in_array($customer->role->slug, ['admin', 'superadmin'])
                                            ? 'success'
                                            : 'secondary'
                                    }}">
                                        {{ $customer->role->name }}
                                    </span>
                                @else
                                    <span class="badge bg-light text-dark">
                                        Client
                                    </span>
                                @endif
                            </td>

                            <td class="text-end pe-4">
                                @php
                                    $isSelf = $customer->id === auth()->id();
                                    $isProtected = $customer->role?->slug === 'superadmin';

                                    $canEdit = !$isSelf
                                        && !$isProtected
                                        && (
                                            $isSuperadmin
                                            || (
                                                $isAdmin
                                                && !$customer->is_admin
                                                && $customer->role?->slug !== 'admin'
                                            )
                                        );
                                @endphp

                                @if($canEdit)
                                    <button
                                        type="button"
                                        class="btn btn-sm btn-outline-primary"
                                        data-bs-toggle="modal"
                                        data-bs-target="#roleModal{{ $customer->id }}"
                                    >
                                        <i class="fas fa-user-tag"></i>
                                        Changer le rôle
                                    </button>
                                @else
                                    <span class="text-muted small">
                                        Protégé
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-4 text-muted">
                                Aucun utilisateur.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- Modales placées en dehors du tableau --}}
@foreach($customers as $customer)

    @php
        $isSelf = $customer->id === auth()->id();
        $isProtected = $customer->role?->slug === 'superadmin';

        $canEdit = !$isSelf
            && !$isProtected
            && (
                $isSuperadmin
                || (
                    $isAdmin
                    && !$customer->is_admin
                    && $customer->role?->slug !== 'admin'
                )
            );
    @endphp

    @if($canEdit)
        <div
            class="modal fade"
            id="roleModal{{ $customer->id }}"
            tabindex="-1"
            aria-hidden="true"
        >
            <div class="modal-dialog">
                <div class="modal-content">

                    <div class="modal-header">
                        <h5 class="modal-title fw-bold">
                            Changer le rôle de {{ $customer->name }}
                        </h5>

                        <button
                            type="button"
                            class="btn-close"
                            data-bs-dismiss="modal"
                            aria-label="Fermer"
                        ></button>
                    </div>

                    <form
                        action="{{ route('admin.customers.updateRole', $customer) }}"
                        method="POST"
                    >
                        @csrf
                        @method('PATCH')

                        <div class="modal-body">

                            <div class="mb-3">
                                <label class="form-label fw-bold">
                                    Nouveau rôle
                                </label>

                                <select name="role_id" class="form-select">
                                    <option value="">
                                        Aucun rôle — Client
                                    </option>

                                    @foreach($roles as $role)
                                        <option
                                            value="{{ $role->id }}"
                                            {{ $customer->role_id == $role->id ? 'selected' : '' }}
                                        >
                                            {{ $role->name }}
                                        </option>
                                    @endforeach
                                </select>

                                <div class="form-text">
                                    Le statut administrateur sera déterminé
                                    automatiquement selon le rôle choisi.
                                </div>
                            </div>

                        </div>

                        <div class="modal-footer">
                            <button
                                type="button"
                                class="btn btn-secondary"
                                data-bs-dismiss="modal"
                            >
                                Annuler
                            </button>

                            <button
                                type="submit"
                                class="btn btn-brand-green"
                            >
                                Enregistrer
                            </button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    @endif

@endforeach

<div class="mt-4 d-flex justify-content-center">
    {{ $customers->links() }}
</div>

@endsection
