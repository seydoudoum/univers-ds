@extends('store.layouts.app')

@section('content')
<section class="py-5 bg-white">
    <div class="container">
        <div class="d-flex align-items-center gap-2 mb-4">
            <h1 class="fw-bold text-brand-black mb-0">Finaliser la commande</h1>
            <div class="bg-brand-green rounded" style="width: 50px; height: 4px;"></div>
        </div>

        <form action="{{ route('checkout.store') }}" method="POST">
            @csrf
            <div class="row">
                <!-- Formulaire Client -->
                <div class="col-lg-7 mb-4">
                    <div class="card border-0 shadow-sm p-4">
                        <h4 class="fw-bold mb-3">Informations de livraison</h4>
                        
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Nom complet</label>
                            <input type="text" name="customer_name" class="form-control form-control-lg @error('customer_name') is-invalid @enderror" value="{{ old('customer_name') }}" placeholder="Ex: Moussa Diarra" required>
                            @error('customer_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Numéro de téléphone</label>
                            <input type="text" name="customer_phone" class="form-control form-control-lg @error('customer_phone') is-invalid @enderror" value="{{ old('customer_phone') }}" placeholder="Ex: +223 70 00 00 00" required>
                            @error('customer_phone') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Adresse de livraison</label>
                            <textarea name="customer_address" class="form-control form-control-lg @error('customer_address') is-invalid @enderror" rows="3" placeholder="Quartier, rue, porte..." required>{{ old('customer_address') }}</textarea>
                            @error('customer_address') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>
                </div>

                <!-- Résumé Commande -->
                <div class="col-lg-5">
                    <div class="card border-0 shadow-sm p-4">
                        <h4 class="fw-bold mb-3">Votre commande</h4>
                        <ul class="list-group list-group-flush mb-3">
                            @foreach($cart as $item)
                                <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                                    <div>
                                        <span class="fw-bold">{{ $item['name'] }}</span> <br>
                                        <small class="text-muted">Quantité : {{ $item['quantity'] }}</small>
                                    </div>
                                    <span class="fw-bold">{{ number_format($item['price'] * $item['quantity'], 0, ',', ' ') }} FCFA</span>
                                </li>
                            @endforeach
                        </ul>
                        <hr>
                        <div class="d-flex justify-content-between mb-4">
                            <span class="fw-bold fs-5">Total</span>
                            <span class="fw-bold fs-5 text-brand-green">{{ number_format($total, 0, ',', ' ') }} FCFA</span>
                        </div>
                        
                        <div class="alert alert-info small mb-3">
                            <i class="fas fa-info-circle me-1"></i> Paiement à la livraison ou via Orange Money / Moov Money.
                        </div>

                        <button type="submit" class="btn btn-brand-green w-100 py-3 fw-bold fs-5">
                            Confirmer la commande <i class="fas fa-check ms-2"></i>
                        </button>
                    </div>
                </div>
            </div>
        </form>
    </div>
</section>
@endsection