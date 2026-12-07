
@extends('store.layouts.app')

@section('content')

<section class="py-5 bg-light">
    <div class="container">

        {{-- En-tête --}}
        <div class="mb-4">
            <h1 class="fw-bold text-brand-black">
                Finaliser votre commande
            </h1>
            <p class="text-muted mb-0">
                Vérifiez votre panier et renseignez vos informations de livraison.
            </p>
            <div class="bg-brand-green rounded mt-3"
                 style="width: 65px; height: 4px;"></div>
        </div>

        {{-- Messages d'erreur --}}
        @if(session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger">
                <strong>Impossible de valider votre commande :</strong>
                <ul class="mb-0 mt-2">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if(!empty($cart))

            <form action="{{ route('checkout.store') }}" method="POST">
                @csrf

                <div class="row g-4">

                    {{-- Informations client --}}
                    <div class="col-lg-7">

                        <div class="card border-0 shadow-sm rounded-3">
                            <div class="card-body p-4">

                                <div class="d-flex align-items-center mb-4">
                                    <i class="fas fa-truck text-success fs-4 me-3"></i>
                                    <div>
                                        <h4 class="fw-bold mb-0">
                                            Informations de livraison
                                        </h4>
                                        <small class="text-muted">
                                            Les informations nécessaires pour recevoir votre commande.
                                        </small>
                                    </div>
                                </div>

                                {{-- Nom --}}
                                <div class="mb-3">
                                    <label for="customer_name"
                                           class="form-label fw-semibold">
                                        Nom complet <span class="text-danger">*</span>
                                    </label>

                                    <input
                                        type="text"
                                        id="customer_name"
                                        name="customer_name"
                                        class="form-control form-control-lg @error('customer_name') is-invalid @enderror"
                                        value="{{ old('customer_name') }}"
                                        placeholder="Ex : Moussa Diarra"
                                        maxlength="255"
                                        autocomplete="name"
                                        required
                                    >

                                    @error('customer_name')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>

                                {{-- Email --}}
                                <div class="mb-3">
                                    <label for="customer_email"
                                           class="form-label fw-semibold">
                                        Adresse e-mail
                                        <span class="text-muted fw-normal">
                                            (facultatif)
                                        </span>
                                    </label>

                                    <input
                                        type="email"
                                        id="customer_email"
                                        name="customer_email"
                                        class="form-control form-control-lg @error('customer_email') is-invalid @enderror"
                                        value="{{ old('customer_email') }}"
                                        placeholder="nom@email.com"
                                        maxlength="255"
                                        autocomplete="email"
                                    >

                                    @error('customer_email')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>

                                {{-- Téléphone --}}
                                <div class="mb-3">
                                    <label for="customer_phone"
                                           class="form-label fw-semibold">
                                        Numéro de téléphone
                                        <span class="text-danger">*</span>
                                    </label>

                                    <input
                                        type="tel"
                                        id="customer_phone"
                                        name="customer_phone"
                                        class="form-control form-control-lg @error('customer_phone') is-invalid @enderror"
                                        value="{{ old('customer_phone') }}"
                                        placeholder="Ex : +223 70 00 00 00"
                                        maxlength="40"
                                        autocomplete="tel"
                                        required
                                    >

                                    <small class="text-muted">
                                        Utilisez un numéro auquel nous pouvons vous joindre.
                                    </small>

                                    @error('customer_phone')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>

                                {{-- Adresse --}}
                                <div class="mb-3">
                                    <label for="customer_address"
                                           class="form-label fw-semibold">
                                        Adresse de livraison
                                        <span class="text-danger">*</span>
                                    </label>

                                    <textarea
                                        id="customer_address"
                                        name="customer_address"
                                        class="form-control form-control-lg @error('customer_address') is-invalid @enderror"
                                        rows="4"
                                        maxlength="255"
                                        placeholder="Ville, quartier, rue, porte et indications utiles..."
                                        autocomplete="street-address"
                                        required
                                    >{{ old('customer_address') }}</textarea>

                                    @error('customer_address')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>

                                <div class="alert alert-light border mb-0">
                                    <i class="fas fa-shield-alt text-success me-2"></i>
                                    Vos informations sont utilisées pour traiter et livrer votre commande.
                                </div>

                            </div>
                        </div>
                    </div>

                    {{-- Récapitulatif --}}
                    <div class="col-lg-5">

                        <div class="card border-0 shadow-sm rounded-3">
                            <div class="card-body p-4">

                                <h4 class="fw-bold mb-4">
                                    <i class="fas fa-shopping-bag text-success me-2"></i>
                                    Votre commande
                                </h4>

                                <div class="list-group list-group-flush mb-3">

                                    @foreach($cart as $id => $item)

                                        <div class="list-group-item px-0 py-3">
                                            <div class="d-flex justify-content-between gap-3">

                                                <div class="flex-grow-1">
                                                    <div class="fw-bold">
                                                        {{ $item['name'] }}
                                                    </div>

                                                    <small class="text-muted">
                                                        Quantité : {{ $item['quantity'] }}
                                                    </small>
                                                </div>

                                                <div class="text-end">
                                                    <div class="fw-bold">
                                                        {{ number_format($item['price'] * $item['quantity'], 0, ',', ' ') }}
                                                        FCFA
                                                    </div>
                                                </div>

                                            </div>
                                        </div>

                                    @endforeach

                                </div>

                                <hr>

                                <div class="d-flex justify-content-between mb-3">
                                    <span class="text-muted">
                                        Sous-total
                                    </span>
                                    <span class="fw-semibold">
                                        {{ number_format($total, 0, ',', ' ') }}
                                        FCFA
                                    </span>
                                </div>

                                <div class="d-flex justify-content-between mb-3">
                                    <span class="text-muted">
                                        Livraison
                                    </span>
                                    <span class="text-muted">
                                        À confirmer
                                    </span>
                                </div>

                                <hr>

                                <div class="d-flex justify-content-between align-items-center mb-4">
                                    <span class="fw-bold fs-5">
                                        Total produits
                                    </span>

                                    <span class="fw-bold fs-4 text-success">
                                        {{ number_format($total, 0, ',', ' ') }}
                                        FCFA
                                    </span>
                                </div>

                                {{-- Paiement --}}
                                <div class="alert alert-info">
                                    <h6 class="fw-bold">
                                        <i class="fas fa-wallet me-2"></i>
                                        Mode de paiement
                                    </h6>

                                    <p class="small mb-2">
                                        Le paiement sera organisé selon les modalités confirmées par le vendeur.
                                    </p>

                                    <ul class="small mb-0">
                                        <li>Paiement à la livraison</li>
                                        <li>Orange Money</li>
                                        <li>Moov Money</li>
                                    </ul>
                                </div>

                                {{-- Confirmation --}}
                                <button
                                    type="submit"
                                    class="btn btn-brand-green btn-lg w-100 py-3 fw-bold"
                                >
                                    <i class="fas fa-check-circle me-2"></i>
                                    Confirmer ma commande
                                </button>

                                <a href="{{ route('cart.index') }}"
                                   class="btn btn-outline-secondary w-100 mt-3">
                                    <i class="fas fa-arrow-left me-2"></i>
                                    Retour au panier
                                </a>

                                <div class="text-center mt-3">
                                    <small class="text-muted">
                                        <i class="fas fa-lock me-1"></i>
                                        Vérifiez vos informations avant confirmation.
                                    </small>
                                </div>

                            </div>
                        </div>
                    </div>

                </div>
            </form>

        @else

            <div class="card border-0 shadow-sm text-center p-5">
                <i class="fas fa-shopping-cart text-muted mb-3"
                   style="font-size: 3rem;"></i>

                <h4 class="fw-bold">
                    Votre panier est vide
                </h4>

                <p class="text-muted">
                    Ajoutez des produits avant de passer une commande.
                </p>

                <a href="{{ route('products.index') }}"
                   class="btn btn-brand-green">
                    Découvrir les produits
                </a>
            </div>

        @endif

    </div>
</section>

@endsection
