@extends('store.layouts.app')

@section('content')
<section class="py-5 bg-white">
    <div class="container">
        <div class="d-flex align-items-center gap-2 mb-4">
            <h1 class="fw-bold text-brand-black mb-0">Mon Compte</h1>
            <div class="bg-brand-green rounded" style="width: 50px; height: 4px;"></div>
        </div>

        <div class="row g-4">
            <!-- Informations personnelles -->
            <div class="col-lg-4">
                <div class="card border-0 shadow-sm p-4">
                    <h5 class="fw-bold mb-3">Mes informations</h5>
                    <p class="mb-1"><strong>Nom :</strong> {{ $user->name }}</p>
                    <p class="mb-1"><strong>Email :</strong> {{ $user->email }}</p>
                    <p class="mb-1"><strong>Téléphone :</strong> {{ $user->phone ?? 'Non renseigné' }}</p>
                    <p class="mb-0"><strong>Membre depuis :</strong> {{ $user->created_at->format('d/m/Y') }}</p>
                </div>

                <!-- Changer le mot de passe -->
                <div class="card border-0 shadow-sm p-4 mt-4">
                    <h5 class="fw-bold mb-3">Changer de mot de passe</h5>
                    
                    @if(session('error'))
                        <div class="alert alert-danger">{{ session('error') }}</div>
                    @endif
                    @if(session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif

                    <form action="{{ route('account.password') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label fw-bold">Mot de passe actuel</label>
                            <input type="password" name="current_password" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Nouveau mot de passe</label>
                            <input type="password" name="new_password" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Confirmer le mot de passe</label>
                            <input type="password" name="new_password_confirmation" class="form-control" required>
                        </div>
                        <button type="submit" class="btn btn-brand-green w-100">Mettre à jour</button>
                    </form>
                </div>
            </div>

            <!-- Historique des commandes -->
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm p-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="fw-bold mb-0">Mes dernières commandes</h5>
                        <a href="{{ route('track.index') }}" class="text-brand-green text-decoration-none small">Suivre une commande</a>
                    </div>
                    
                    @if($orders->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>N°</th>
                                        <th>Date</th>
                                        <th>Total</th>
                                        <th>Statut</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($orders as $order)
                                        <tr>
                                            <td class="fw-bold">#{{ $order->id }}</td>
                                            <td>{{ $order->created_at->format('d/m/Y') }}</td>
                                            <td class="fw-bold">{{ number_format($order->total_amount, 0, ',', ' ') }} F</td>
                                            <td>
                                                @if($order->status == 'en_attente')
                                                    <span class="badge bg-warning text-dark">En attente</span>
                                                @elseif($order->status == 'livré')
                                                    <span class="badge bg-success">Livré</span>
                                                @else
                                                    <span class="badge bg-secondary">{{ $order->status }}</span>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-4 text-muted">
                            <i class="fas fa-shopping-bag fs-1 mb-3"></i>
                            <p>Vous n'avez pas encore passé de commande.</p>
                            <a href="{{ route('products.index') }}" class="btn btn-brand-green">Commencer mes achats</a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</section>
@endsection