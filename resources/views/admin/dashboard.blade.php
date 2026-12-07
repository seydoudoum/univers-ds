
@extends('admin.layouts.app')

@section('title', 'Vue d\'ensemble')

@section('content')

{{-- Statistiques --}}
<div class="row g-4 mb-4">

    <div class="col-md-3">
        <div class="card stat-card p-3 h-100">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <p class="text-muted mb-1 fw-semibold small">
                        Montant des commandes non annulées
                    </p>
                    <h3 class="fw-bold mb-0">
                        {{ number_format($stats['total_revenue'], 0, ',', ' ') }} FCFA
                    </h3>
                </div>
                <div class="stat-icon bg-success bg-opacity-10 text-success">
                    <i class="fas fa-wallet"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card stat-card p-3 h-100">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <p class="text-muted mb-1 fw-semibold small">Commandes</p>
                    <h3 class="fw-bold mb-0">{{ $stats['total_orders'] }}</h3>
                </div>
                <div class="stat-icon bg-primary bg-opacity-10 text-primary">
                    <i class="fas fa-shopping-cart"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card stat-card p-3 h-100">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <p class="text-muted mb-1 fw-semibold small">Produits</p>
                    <h3 class="fw-bold mb-0">{{ $stats['total_products'] }}</h3>
                </div>
                <div class="stat-icon bg-warning bg-opacity-10 text-warning">
                    <i class="fas fa-box"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card stat-card p-3 h-100">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <p class="text-muted mb-1 fw-semibold small">Comptes clients</p>
                    <h3 class="fw-bold mb-0">{{ $stats['total_customers'] }}</h3>
                </div>
                <div class="stat-icon bg-info bg-opacity-10 text-info">
                    <i class="fas fa-users"></i>
                </div>
            </div>
        </div>
    </div>

</div>

{{-- Graphique --}}
<div class="row mb-4">
    <div class="col-12">
        <div class="card stat-card h-100">
            <div class="card-header bg-white border-0 pt-3 pb-0">
                <h5 class="fw-bold mb-0">
                    Montant des commandes non annulées (7 derniers jours)
                </h5>
            </div>

            <div class="card-body">
                <div style="height: 300px;">
                    <canvas id="salesChart"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Dernières commandes et alertes --}}
<div class="row g-4">

    <div class="col-lg-8">
        <div class="card stat-card h-100">

            <div class="card-header bg-white border-0 pt-3 pb-0 d-flex justify-content-between align-items-center">
                <h5 class="fw-bold mb-0">Dernières commandes</h5>

                <a href="{{ route('admin.orders.index') }}"
                   class="btn btn-sm btn-outline-dark">
                    Voir tout
                </a>
            </div>

            <div class="card-body p-0 mt-3">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">

                        <thead class="table-light">
                            <tr>
                                <th class="ps-4">ID</th>
                                <th>Client</th>
                                <th>Téléphone</th>
                                <th>Total</th>
                                <th>Statut</th>
                                <th>Date</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($recentOrders as $order)
                                <tr>
                                    <td class="ps-4 fw-bold">
                                        #{{ $order->id }}
                                    </td>

                                    <td>
                                        {{ $order->customer_name
                                            ?: ($order->guest_name
                                            ?: ($order->user->name ?? 'Invité')) }}
                                    </td>

                                    <td>
                                        {{ $order->customer_phone
                                            ?: $order->phone
                                            ?: 'Non renseigné' }}
                                    </td>

                                    <td class="fw-bold">
                                        {{ number_format($order->total_amount, 0, ',', ' ') }} FCFA
                                    </td>

                                    <td>
                                        @if($order->status === 'en_attente')
                                            <span class="badge bg-warning text-dark">
                                                En attente
                                            </span>
                                        @elseif($order->status === 'expédié')
                                            <span class="badge bg-info text-dark">
                                                Expédié
                                            </span>
                                        @elseif($order->status === 'livré')
                                            <span class="badge bg-success">
                                                Livré
                                            </span>
                                        @elseif($order->status === 'annulé')
                                            <span class="badge bg-danger">
                                                Annulé
                                            </span>
                                        @else
                                            <span class="badge bg-secondary">
                                                {{ $order->status }}
                                            </span>
                                        @endif
                                    </td>

                                    <td class="text-muted">
                                        {{ $order->created_at->format('d/m/Y') }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center py-4">
                                        Aucune commande.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>

                    </table>
                </div>
            </div>
        </div>
    </div>

    {{-- Alertes de stock --}}
    <div class="col-lg-4">
        <div class="card stat-card h-100">

            <div class="card-header bg-white border-0 pt-3 pb-0">
                <h5 class="fw-bold mb-0">Alertes de stock</h5>
            </div>

            <div class="card-body p-0 mt-3">
                <ul class="list-group list-group-flush">

                    @forelse($lowStockProducts as $product)
                        <li class="list-group-item d-flex justify-content-between align-items-center">

                            <div>
                                <div class="fw-bold small">
                                    {{ $product->name }}
                                </div>

                                <div class="text-muted small">
                                    Stock restant : {{ $product->stock }}
                                </div>
                            </div>

                            <span class="badge bg-danger rounded-pill">
                                {{ $product->stock }}
                            </span>

                        </li>
                    @empty
                        <li class="list-group-item text-center py-4 text-muted">
                            Aucune alerte de stock.
                        </li>
                    @endforelse

                </ul>
            </div>
        </div>
    </div>

</div>

{{-- Graphique Chart.js --}}
<script>
document.addEventListener('DOMContentLoaded', function () {

    const canvas = document.getElementById('salesChart');

    if (!canvas || typeof Chart === 'undefined') {
        return;
    }

    new Chart(canvas.getContext('2d'), {
        type: 'line',

        data: {
            labels: @json($dates),

            datasets: [{
                label: 'Montant des commandes (FCFA)',
                data: @json($totals),

                borderColor: '#2D6A4F',
                backgroundColor: 'rgba(45, 106, 79, 0.1)',
                borderWidth: 3,
                tension: 0.3,
                fill: true,
                pointBackgroundColor: '#111',
                pointBorderColor: '#fff',
                pointRadius: 5
            }]
        },

        options: {
            responsive: true,
            maintainAspectRatio: false,

            plugins: {
                legend: {
                    display: false
                }
            },

            scales: {
                y: {
                    beginAtZero: true
                },

                x: {
                    grid: {
                        display: false
                    }
                }
            }
        }
    });
});
</script>

@endsection
