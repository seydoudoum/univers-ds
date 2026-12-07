<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    /**
     * Afficher le panier et actualiser les informations des produits.
     */
    public function index()
    {
        $cart = session()->get('cart', []);

        foreach ($cart as $id => $item) {
            $product = Product::find($id);

            if (!$product) {
                unset($cart[$id]);
                continue;
            }

            // Toujours reprendre les informations actuelles depuis la base.
            $cart[$id]['name'] = $product->name;
            $cart[$id]['price'] = $product->price;
            $cart[$id]['image'] = $product->image;
        }

        session()->put('cart', $cart);

        return view('store.cart', compact('cart'));
    }

    /**
     * Ajouter un produit au panier.
     */
    public function store(Request $request, Product $product)
    {
        $validated = $request->validate([
            'quantity' => ['nullable', 'integer', 'min:1', 'max:100'],
        ]);

        $quantity = (int) ($validated['quantity'] ?? 1);

        if ($product->stock < 1) {
            return redirect()->back()->with('error', 'Ce produit est actuellement indisponible.');
        }

        $cart = session()->get('cart', []);
        $currentQuantity = (int) ($cart[$product->id]['quantity'] ?? 0);
        $newQuantity = $currentQuantity + $quantity;

        if ($newQuantity > $product->stock) {
            return redirect()->back()->with(
                'error',
                'Stock insuffisant. Quantité disponible : ' . $product->stock . '.'
            );
        }

        $cart[$product->id] = [
            'name' => $product->name,
            'quantity' => $newQuantity,
            'price' => $product->price,
            'image' => $product->image,
        ];

        session()->put('cart', $cart);

        return redirect()->back()->with('success', 'Produit ajouté au panier !');
    }

    /**
     * Modifier la quantité d'un produit.
     */
    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'quantity' => ['required', 'integer', 'min:1', 'max:100'],
        ]);

        $cart = session()->get('cart', []);

        if (!isset($cart[$id])) {
            return redirect()->back()->with('error', 'Ce produit ne se trouve pas dans votre panier.');
        }

        $product = Product::find($id);

        if (!$product) {
            unset($cart[$id]);
            session()->put('cart', $cart);

            return redirect()->back()->with('error', 'Ce produit n’existe plus. Il a été retiré du panier.');
        }

        $quantity = (int) $validated['quantity'];

        if ($quantity > $product->stock) {
            return redirect()->back()->with(
                'error',
                'Stock insuffisant. Quantité disponible : ' . $product->stock . '.'
            );
        }

        $cart[$id]['quantity'] = $quantity;
        $cart[$id]['name'] = $product->name;
        $cart[$id]['price'] = $product->price;
        $cart[$id]['image'] = $product->image;

        session()->put('cart', $cart);

        return redirect()->back()->with('success', 'Quantité mise à jour !');
    }

    /**
     * Retirer un produit du panier.
     */
    public function destroy($id)
    {
        $cart = session()->get('cart', []);

        if (isset($cart[$id])) {
            unset($cart[$id]);
            session()->put('cart', $cart);
        }

        return redirect()->back()->with('success', 'Produit retiré du panier !');
    }
}