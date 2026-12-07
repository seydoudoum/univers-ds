
@extends('store.layouts.app')

@section('content')
<section class="py-5 bg-white">
    <div class="container text-center">
        <div class="card border-0 shadow-sm p-5">

            <i class="fas fa-check-circle text-success"
               style="font-size: 5rem;"></i>

            <h1 class="fw-bold mt-4">
                Merci pour votre commande !
            </h1>

            <p class="lead text-muted">
                Votre commande
                <strong>#{{ $order->id }}</strong>
                a bien été enregistrée.
            </p>

            <p class="mb-4">
                Nous vous contacterons bientôt au
                <strong>{{ $order->phone }}</strong>
                pour confirmer la livraison.
            </p>

            <div class="d-flex justify-content-center gap-3 mt-4 flex-wrap">
                <a href="{{ route('track.index') }}"
                   class="btn btn-brand-green px-4 py-2">
                    Suivre ma commande
                </a>

                <a href="{{ route('products.index') }}"
                   class="btn btn-outline-dark px-4 py-2">
                    Continuer mes achats
                </a>
            </div>

        </div>
    </div>
</section>
@endsection
