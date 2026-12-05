@extends('store.layouts.app')

@section('content')
<section class="py-5 bg-white">
    <div class="container">
        <div class="d-flex align-items-center gap-2 mb-4">
            <h1 class="fw-bold text-brand-black mb-0">Votre Panier</h1>
            <div class="bg-brand-green rounded" style="width: 50px; height: 4px;"></div>
        </div>

        @if(count($cart) > 0)
            <div class="row">
                <div class="col-lg-8">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body p-0">
                            <table class="table table-hover mb-0">
                                <thead class="bg-light">
                                    <tr>
                                        <th class="py-3 px-4">Produit</th>
                                        <th class="py-3">Prix</th>
                                        <th class="py-3">Quantité</th>
                                        <th class="py-3">Total</th>
                                        <th class="py-3"></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php $total = 0; @endphp
                                    @foreach($cart as $id => $item)
                                        @php $total += $item['price'] * $item['quantity']; @endphp
                                        <tr class="align-middle">
                                            <td class="px-4 py-3">
                                                <div class="d-flex align-items-center">
                                                    <div class="bg-light rounded d-flex align-items-center justify-content-center me-3" style="width: 60px; height: 60px;">
                                                        @if(isset($item['image']))
                                                            <img src="{{ asset('storage/' . $item['image']) }}" alt="{{ $item['name'] }}" class="img-fluid" style="max-height: 100%;">
                                                        @else
                                                            <i class="fas fa-box text-muted"></i>
                                                        @endif
                                                    </div>
                                                    <span class="fw-bold text-brand-black">{{ $item['name'] }}</span>
                                                </div>
                                            </td>
                                            <td class="py-3">{{ number_format($item['price'], 0, ',', ' ') }} FCFA</td>
                                            <td class="py-3">
                                                <form action="{{ route('cart.update', $id) }}" method="POST" class="d-flex align-items-center" style="max-width: 120px;">
                                                    @csrf
                                                    @method('PATCH')
                                                    <input type="number" name="quantity" value="{{ $item['quantity'] }}" min="1" class="form-control form-control-sm text-center me-2">
                                                    <button type="submit" class="btn btn-sm btn-outline-secondary"><i class="fas fa-sync-alt"></i></button>
                                                </form>
                                            </td>
                                            <td class="py-3 fw-bold text-brand-green">{{ number_format($item['price'] * $item['quantity'], 0, ',', ' ') }} FCFA</td>
                                            <td class="py-3 text-end pe-4">
                                                <form action="{{ route('cart.destroy', $id) }}" method="POST">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-outline-danger border-0"><i class="fas fa-trash"></i></button>
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 mt-4 mt-lg-0">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body p-4">
                            <h4 class="fw-bold text-brand-black mb-3">Résumé</h4>
                            <div class="d-flex justify-content-between mb-2">
                                <span>Sous-total</span>
                                <span class="fw-bold">{{ number_format($total, 0, ',', ' ') }} FCFA</span>
                            </div>
                            <div class="d-flex justify-content-between mb-3 text-muted">
                                <span>Livraison</span>
                                <span>À calculer</span>
                            </div>
                            <hr>
                            <div class="d-flex justify-content-between mb-4">
                                <span class="fw-bold fs-5">Total</span>
                                <span class="fw-bold fs-5 text-brand-green">{{ number_format($total, 0, ',', ' ') }} FCFA</span>
                            </div>
                            <a href="{{ route('checkout.create') }}" class="btn btn-brand-green w-100 py-2 fw-bold">
                                Passer la commande <i class="fas fa-arrow-right ms-2"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        @else
            <div class="text-center py-5">
                <i class="fas fa-shopping-cart text-muted mb-3" style="font-size: 4rem;"></i>
                <h3 class="fw-bold text-brand-black">Votre panier est vide</h3>
                <p class="text-muted mb-4">Découvrez nos produits et commencez vos achats.</p>
                <a href="{{ route('products.index') }}" class="btn btn-brand-green px-4 py-2 fw-bold">Voir la boutique</a>
            </div>
        @endif
    </div>
</section>
@endsection