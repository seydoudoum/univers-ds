<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class CheckoutController extends Controller
{
    public function create()
    {
        $cart = session()->get('cart', []);
        
        if (empty($cart)) {
            return redirect()->route('products.index')->with('error', 'Votre panier est vide.');
        }

        $total = 0;
        foreach ($cart as $item) {
            $total += $item['price'] * $item['quantity'];
        }

        return view('store.checkout', compact('cart', 'total'));
    }

    public function store(Request $request)
    {
        $cart = session()->get('cart', []);
        
        if (empty($cart)) {
            return redirect()->route('products.index')->with('error', 'Votre panier est vide.');
        }

        // Validation des informations client
        $request->validate([
            'customer_name' => 'required|string|max:255',
            'customer_phone' => 'required|string|max:20',
            'customer_address' => 'required|string|max:500',
        ]);

        $total = 0;
        foreach ($cart as $item) {
            $total += $item['price'] * $item['quantity'];
        }

        // Création de la commande (user_id est nullable pour les invités)
        $order = Order::create([
            'user_id' => Auth::id(), // null si invité
            'total_amount' => $total,
            'status' => 'en_attente',
            'address' => $request->customer_address,
            'phone' => $request->customer_phone,
            // On stocke le nom du client dans une colonne "guest_name" si elle existe
            // Sinon, on peut l'ajouter à la table orders
        ]);

        // Création des lignes de commande
        foreach ($cart as $id => $item) {
            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $id,
                'quantity' => $item['quantity'],
                'price' => $item['price'],
            ]);
        }

        // On vide le panier
        session()->forget('cart');

        // Redirection vers la page de confirmation avec le numéro de commande
        return redirect()->route('checkout.success', $order->id)->with('success', 'Votre commande a été passée avec succès !');
    }

    public function success($orderId)
    {
        $order = Order::findOrFail($orderId);
        return view('store.checkout-success', compact('order'));
    }
}