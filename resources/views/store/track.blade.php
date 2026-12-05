@extends('store.layouts.app')

@section('content')
<section class="py-5 bg-white">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">
                
                <!-- Formulaire de suivi -->
                <div class="card border-0 shadow-sm p-4 mb-4">
                    <h2 class="fw-bold text-brand-black mb-3">Suivre ma commande</h2>
                    <p class="text-muted mb-4">Entrez votre numéro de commande pour voir son statut.</p>
                    
                    @if(session('error'))
                        <div class="alert alert-danger">{{ session('error') }}</div>
                    @endif

                    <form action="{{ route('track.submit') }}" method="POST" class="d-flex gap-2">
                        @csrf
                        <input type="text" name="order_id" class="form-control form-control-lg" placeholder="Ex: 123" required>
                        <button type="submit" class="btn btn-brand-green btn-lg px-4">
                            <i class="fas fa-search"></i> Suivre
                        </button>
                    </form>
                </div>

                <!-- Résultat du suivi -->
                @if(isset($order))
                    <div class="card border-0 shadow-sm p-4">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <h4 class="fw-bold mb-0">Commande #{{ $order->id }}</h4>
                            <span class="badge bg-{{ 
                                $order->status == 'livré' ? 'success' : 
                                ($order->status == 'annulé' ? 'danger' : 
                                ($order->status == 'expédié' ? 'info' : 'warning')) 
                            }} fs-6">
                                {{ ucfirst(str_replace('_', ' ', $order->status)) }}
                            </span>
                        </div>

                        <!-- Barre de progression -->
                        <div class="progress mb-4" style="height: 10px;">
                            @php
                                $progress = 0;
                                if ($order->status == 'expédié') $progress = 50;
                                elseif ($order->status == 'livré') $progress = 100;
                                elseif ($order->status == 'en_attente') $progress = 20;
                                elseif ($order->status == 'annulé') $progress = 100;
                            @endphp
                            <div class="progress-bar bg-{{ $order->status == 'annulé' ? 'danger' : 'success' }}" 
                                 style="width: {{ $progress }}%"></div>
                        </div>

                        <div class="row mb-4">
                            <div class="col-md-6">
                                <p class="mb-1"><strong>Date :</strong> {{ $order->created_at->format('d/m/Y à H:i') }}</p>
                                <p class="mb-1"><strong>Téléphone :</strong> {{ $order->phone }}</p>
                            </div>
                            <div class="col-md-6">
                                <p class="mb-1"><strong>Adresse :</strong> {{ $order->address }}</p>
                                <p class="mb-1"><strong>Total :</strong> {{ number_format($order->total_amount, 0, ',', ' ') }} FCFA</p>
                            </div>
                        </div>

                        <h5 class="fw-bold mb-3">Produits commandés</h5>
                        <ul class="list-group mb-4">
                            @foreach($order->items as $item)
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    <div>
                                        <span class="fw-bold">{{ $item->product->name ?? 'Produit supprimé' }}</span>
                                        <small class="text-muted">(x{{ $item->quantity }})</small>
                                    </div>
                                    <span class="fw-bold">{{ number_format($item->price * $item->quantity, 0, ',', ' ') }} F</span>
                                </li>
                            @endforeach
                        </ul>

                        <div class="text-center">
                            <a href="{{ route('track.index') }}" class="btn btn-outline-dark">
                                <i class="fas fa-arrow-left me-2"></i> Nouvelle recherche
                            </a>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</section>
@endsection