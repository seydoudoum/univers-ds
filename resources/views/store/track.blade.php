
@extends('store.layouts.app')

@section('content')
<section class="py-5 bg-white">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">

                <div class="card border-0 shadow-sm p-4 mb-4">
                    <h2 class="fw-bold text-brand-black mb-3">
                        Suivre ma commande
                    </h2>

                    <p class="text-muted mb-4">
                        Entrez votre numéro de commande et le téléphone
                        utilisé lors de votre achat.
                    </p>

                    @if(session('error'))
                        <div class="alert alert-danger">
                            {{ session('error') }}
                        </div>
                    @endif

                    @if($errors->any())
                        <div class="alert alert-danger">
                            @foreach($errors->all() as $error)
                                <p class="mb-1">{{ $error }}</p>
                            @endforeach
                        </div>
                    @endif

                    <form action="{{ route('track.submit') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label for="order_id" class="form-label">
                                Numéro de commande
                            </label>

                            <input
                                type="number"
                                name="order_id"
                                id="order_id"
                                class="form-control form-control-lg"
                                placeholder="Ex : 123"
                                min="1"
                                value="{{ old('order_id') }}"
                                required
                            >
                        </div>

                        <div class="mb-3">
                            <label for="phone" class="form-label">
                                Téléphone utilisé lors de la commande
                            </label>

                            <input
                                type="tel"
                                name="phone"
                                id="phone"
                                class="form-control form-control-lg"
                                placeholder="Ex : +223..."
                                value="{{ old('phone') }}"
                                maxlength="40"
                                required
                            >
                        </div>

                        <button type="submit"
                                class="btn btn-brand-green btn-lg w-100">
                            <i class="fas fa-search me-2"></i>
                            Rechercher ma commande
                        </button>
                    </form>
                </div>

                @if(isset($order))

                    @php
                        $status = $order->status;

                        $statusColor = match($status) {
                            'livré' => 'success',
                            'annulé' => 'danger',
                            'expédié' => 'info',
                            default => 'warning',
                        };

                        $progress = match($status) {
                            'en_attente' => 20,
                            'expédié' => 60,
                            'livré' => 100,
                            'annulé' => 100,
                            default => 10,
                        };
                    @endphp

                    <div class="card border-0 shadow-sm p-4">

                        <div class="d-flex justify-content-between
                                    align-items-center mb-4 flex-wrap gap-2">

                            <h4 class="fw-bold mb-0">
                                Commande #{{ $order->id }}
                            </h4>

                            <span class="badge bg-{{ $statusColor }} fs-6">
                                {{ ucfirst(str_replace('_', ' ', $status)) }}
                            </span>
                        </div>

                        <div class="progress mb-4" style="height: 10px;">
                            <div
                                class="progress-bar bg-{{ $statusColor }}"
                                role="progressbar"
                                style="width: {{ $progress }}%"
                                aria-valuenow="{{ $progress }}"
                                aria-valuemin="0"
                                aria-valuemax="100">
                            </div>
                        </div>

                        <div class="row mb-4">
                            <div class="col-md-6">
                                <p>
                                    <strong>Date :</strong>
                                    {{ $order->created_at->format('d/m/Y à H:i') }}
                                </p>

                                <p>
                                    <strong>Téléphone :</strong>
                                    {{ $order->phone }}
                                </p>
                            </div>

                            <div class="col-md-6">
                                <p>
                                    <strong>Adresse :</strong>
                                    {{ $order->address }}
                                </p>

                                <p>
                                    <strong>Total :</strong>
                                    {{ number_format($order->total_amount, 0, ',', ' ') }}
                                    FCFA
                                </p>
                            </div>
                        </div>

                        <h5 class="fw-bold mb-3">
                            Produits commandés
                        </h5>

                        <ul class="list-group mb-4">
                            @forelse($order->items as $item)
                                <li class="list-group-item
                                           d-flex justify-content-between
                                           align-items-center gap-3">

                                    <div>
                                        <span class="fw-bold">
                                            {{ $item->product->name ?? 'Produit supprimé' }}
                                        </span>

                                        <small class="text-muted">
                                            (x{{ $item->quantity }})
                                        </small>
                                    </div>

                                    <span class="fw-bold">
                                        {{ number_format($item->price * $item->quantity, 0, ',', ' ') }}
                                        FCFA
                                    </span>
                                </li>
                            @empty
                                <li class="list-group-item text-muted">
                                    Aucun produit associé à cette commande.
                                </li>
                            @endforelse
                        </ul>

                        <div class="text-center">
                            <a href="{{ route('track.index') }}"
                               class="btn btn-outline-dark">
                                <i class="fas fa-arrow-left me-2"></i>
                                Nouvelle recherche
                            </a>
                        </div>

                    </div>
                @endif

            </div>
        </div>
    </div>
</section>
@endsection
