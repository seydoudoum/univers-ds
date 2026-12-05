@extends('layouts.store')

@section('title', 'Demande reçue — Univers DS')

@section('content')
    <section class="container-store checkout-complete">
        <span class="checkout-complete__icon"><i class="bi bi-check2"></i></span>
        <span class="eyebrow">Merci pour votre confiance</span>
        <h1>Votre demande est bien reçue</h1>
        <p>Notre équipe vous contactera pour confirmer les disponibilités, les modalités de livraison et le paiement.</p>
        <div class="checkout-reference">Référence de commande <strong>{{ session('order_number') }}</strong></div>
        <a class="button button--primary" href="{{ route('products.index') }}">Continuer mes achats</a>
    </section>
@endsection
