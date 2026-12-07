@extends('admin.layouts.app')

@section('title', 'Gestion des Clients')

@section('content')
<div class="card stat-card">
    <div class="card-header bg-white border-0 pt-3 pb-0 d-flex justify-content-between align-items-center">
        <h5 class="fw-bold mb-0">Tous les utilisateurs</h5>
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
                            <td class="ps-4 fw-bold">{{ $customer->name }}</td>
                            <td>{{ $customer->email }}</td>
                            <td><span class="badge bg-primary">{{ $customer->orders_count }}</span></td>
                            <td class="fw-bold text-brand-green">{{ number_format($customer->orders_sum_total_amount ?? 0, 0, ',', ' ') }} F</td>
                            <td>
                                @if($customer->role)
                                    <span class="badge bg-{{ $customer->is_admin ? 'success' : 'secondary' }}">
                                        {{ $customer->role->name }}
                                    </span>
                                @else
                                    <span class="badge bg-light text-dark">Aucun rôle</span>
                                @endif
                            </td>
                            <td class="text-end pe-4">
                                <button type="button" class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#roleModal{{ $customer->id }}">
                                    <i class="fas fa-user-tag"></i> Changer Rôle
                                </button>
                            </td>
                        </tr>

                        <!-- Modal pour changer le rôle -->
                        <div class="modal fade" id="roleModal{{ $customer->id }}" tabindex="-1">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title fw-bold">Changer le rôle de {{ $customer->name }}</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <form action="{{ route('admin.customers.updateRole', $customer) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <div class="modal-body">
                                            <div class="mb-3">
                                                <label class="form-label fw-bold">Rôle</label>
                                                <select name="role_id" class="form-select" required>
                                                    @foreach($roles as $role)
                                                        <option value="{{ $role->id }}" {{ $customer->role_id == $role->id ? 'selected' : '' }}>
                                                            {{ $role->name }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label fw-bold">Est administrateur ?</label>
                                                <select name="is_admin" class="form-select" required>
                                                    <option value="0" {{ !$customer->is_admin ? 'selected' : '' }}>Non (Client)</option>
                                                    <option value="1" {{ $customer->is_admin ? 'selected' : '' }}>Oui (Admin)</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                                            <button type="submit" class="btn btn-brand-green">Enregistrer</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @empty
                        <tr><td colspan="6" class="text-center py-4 text-muted">Aucun utilisateur.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
<div class="mt-4 d-flex justify-content-center">
    {{ $customers->links() }}
</div>
@endsection