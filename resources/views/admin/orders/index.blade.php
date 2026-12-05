@extends('admin.layouts.app')

@section('title', 'Gestion des Commandes')

@section('content')
<div class="card stat-card">
    <div class="card-header bg-white border-0 pt-3 pb-0 d-flex justify-content-between align-items-center">
        <h5 class="fw-bold mb-0">Toutes les commandes</h5>
        
        <!-- Filtres -->
        <form action="{{ route('admin.orders.index') }}" method="GET" class="d-flex gap-2">
            <select name="status" class="form-select form-select-sm" style="width: 150px;" onchange="this.form.submit()">
                <option value="">Tous les statuts</option>
                <option value="en_attente" {{ request('status') == 'en_attente' ? 'selected' : '' }}>En attente</option>
                <option value="expédié" {{ request('status') == 'expédié' ? 'selected' : '' }}>Expédié</option>
                <option value="livré" {{ request('status') == 'livré' ? 'selected' : '' }}>Livré</option>
                <option value="annulé" {{ request('status') == 'annulé' ? 'selected' : '' }}>Annulé</option>
            </select>
            
            <input type="text" name="search" class="form-control form-control-sm" placeholder="Rechercher (ID, téléphone)" value="{{ request('search') }}" style="width: 200px;">
            <button type="submit" class="btn btn-sm btn-brand-green"><i class="fas fa-search"></i></button>
            @if(request('search') || request('status'))
                <a href="{{ route('admin.orders.index') }}" class="btn btn-sm btn-light"><i class="fas fa-times"></i></a>
            @endif
        </form>
    </div>
    <div class="card-body p-0 mt-3">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">ID</th>
                        <th>Client</th>
                        <th>Téléphone</th>
                        <th>Total</th>
                        <th>Statut</th>
                        <th>Date</th>
                        <th class="text-end pe-4">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($orders as $order)
                        <tr>
                            <td class="ps-4 fw-bold">#{{ $order->id }}</td>
                            <td>{{ $order->guest_name ?? ($order->user->name ?? 'Invité') }}</td>
                            <td>{{ $order->phone }}</td>
                            <td class="fw-bold">{{ number_format($order->total_amount, 0, ',', ' ') }} F</td>
                            <td>
                                @php
                                    $statusColors = [
                                        'en_attente' => 'bg-warning text-dark',
                                        'expédié' => 'bg-info text-dark',
                                        'livré' => 'bg-success',
                                        'annulé' => 'bg-danger',
                                    ];
                                    $color = $statusColors[$order->status] ?? 'bg-secondary';
                                @endphp
                                <span class="badge {{ $color }}">{{ ucfirst(str_replace('_', ' ', $order->status)) }}</span>
                            </td>
                            <td class="text-muted small">{{ $order->created_at->format('d/m/Y H:i') }}</td>
                            <td class="text-end pe-4">
                                <button type="button" class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#orderModal{{ $order->id }}">
                                    <i class="fas fa-eye"></i> Détails
                                </button>
                            </td>
                        </tr>

                        <!-- Modal Détails Commande -->
                        <div class="modal fade" id="orderModal{{ $order->id }}" tabindex="-1">
                            <div class="modal-dialog modal-lg">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title fw-bold">Commande #{{ $order->id }}</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body">
                                        <div class="row mb-4">
                                            <div class="col-md-6">
                                                <h6 class="fw-bold text-muted">Informations Client</h6>
                                                <p class="mb-1"><strong>Nom :</strong> {{ $order->guest_name ?? ($order->user->name ?? 'Invité') }}</p>
                                                <p class="mb-1"><strong>Téléphone :</strong> {{ $order->phone }}</p>
                                                <p class="mb-1"><strong>Adresse :</strong> {{ $order->address }}</p>
                                            </div>
                                            <div class="col-md-6 text-md-end">
                                                <h6 class="fw-bold text-muted">Changer le statut</h6>
                                                <form action="{{ route('admin.orders.update', $order) }}" method="POST" class="d-flex justify-content-md-end gap-2">
                                                    @csrf
                                                    @method('PATCH')
                                                    <select name="status" class="form-select w-auto">
                                                        <option value="en_attente" {{ $order->status == 'en_attente' ? 'selected' : '' }}>En attente</option>
                                                        <option value="expédié" {{ $order->status == 'expédié' ? 'selected' : '' }}>Expédié</option>
                                                        <option value="livré" {{ $order->status == 'livré' ? 'selected' : '' }}>Livré</option>
                                                        <option value="annulé" {{ $order->status == 'annulé' ? 'selected' : '' }}>Annulé</option>
                                                    </select>
                                                    <button type="submit" class="btn btn-brand-green btn-sm">Mettre à jour</button>
                                                </form>
                                            </div>
                                        </div>

                                        <h6 class="fw-bold text-muted mb-3">Produits commandés</h6>
                                        <table class="table table-bordered">
                                            <thead class="table-light">
                                                <tr>
                                                    <th>Produit</th>
                                                    <th>Prix Unitaire</th>
                                                    <th>Quantité</th>
                                                    <th>Total</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach($order->items as $item)
                                                    <tr>
                                                        <td>{{ $item->product->name ?? 'Produit supprimé' }}</td>
                                                        <td>{{ number_format($item->price, 0, ',', ' ') }} F</td>
                                                        <td>{{ $item->quantity }}</td>
                                                        <td class="fw-bold">{{ number_format($item->price * $item->quantity, 0, ',', ' ') }} F</td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                            <tfoot>
                                                <tr>
                                                    <td colspan="3" class="text-end fw-bold">Total Général</td>
                                                    <td class="fw-bold text-brand-green">{{ number_format($order->total_amount, 0, ',', ' ') }} F</td>
                                                </tr>
                                            </tfoot>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @empty
                        <tr><td colspan="7" class="text-center py-4 text-muted">Aucune commande trouvée.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
<div class="mt-4 d-flex justify-content-center">
    {{ $orders->links() }}
</div>
@endsection