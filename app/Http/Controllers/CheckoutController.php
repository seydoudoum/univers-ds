<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CheckoutController extends Controller
{
    /**
     * Afficher la page de commande.
     */
    public function create()
    {
        $cart = session()->get('cart', []);

        if (empty($cart) || !is_array($cart)) {
            return redirect()
                ->route('products.index')
                ->with('error', 'Votre panier est vide.');
        }

        $products = Product::whereIn('id', array_keys($cart))
            ->get()
            ->keyBy('id');

        $total = 0;

        foreach ($cart as $id => $item) {
            if (!isset($products[$id])) {
                continue;
            }

            $product = $products[$id];

            $price = $this->getProductPrice($product);
            $quantity = max(1, (int) ($item['quantity'] ?? 1));

            $cart[$id]['name'] = $product->name;
            $cart[$id]['price'] = $price;
            $cart[$id]['image'] = $product->image;
            $cart[$id]['quantity'] = $quantity;

            $total += $price * $quantity;
        }

        if ($products->isEmpty()) {
            return redirect()
                ->route('products.index')
                ->with('error', 'Les produits de votre panier ne sont plus disponibles.');
        }

        session()->put('cart', $cart);

        return view('store.checkout', compact('cart', 'total'));
    }

    /**
     * Enregistrer une commande.
     */
    public function store(Request $request)
    {
        $cart = session()->get('cart', []);

        if (empty($cart) || !is_array($cart)) {
            return redirect()
                ->route('products.index')
                ->with('error', 'Votre panier est vide.');
        }

        $validated = $request->validate([
            'customer_name' => 'required|string|max:255',
            'customer_email' => 'nullable|email|max:255',
            'customer_phone' => 'required|string|max:40',
            'customer_address' => 'required|string|max:255',
        ]);

        $order = DB::transaction(function () use ($cart, $validated) {

            $productIds = array_keys($cart);

            $products = Product::whereIn('id', $productIds)
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            if ($products->count() !== count($cart)) {
                throw ValidationException::withMessages([
                    'cart' => 'Un ou plusieurs produits de votre panier ne sont plus disponibles.',
                ]);
            }

            $total = 0;
            $orderLines = [];

            // Vérifier les produits, les quantités et les stocks.
            foreach ($cart as $id => $item) {

                $product = $products->get($id);

                if (!$product) {
                    throw ValidationException::withMessages([
                        'cart' => 'Un produit de votre panier est introuvable.',
                    ]);
                }

                $quantity = filter_var(
                    $item['quantity'] ?? null,
                    FILTER_VALIDATE_INT
                );

                if ($quantity === false || $quantity < 1) {
                    throw ValidationException::withMessages([
                        'cart' => 'Une quantité de produit est invalide.',
                    ]);
                }

                if ($product->stock < $quantity) {
                    throw ValidationException::withMessages([
                        'cart' => 'Stock insuffisant pour le produit : ' . $product->name,
                    ]);
                }

                // Toujours calculer le prix depuis la base de données.
                $price = $this->getProductPrice($product);

                $total += $price * $quantity;

                $orderLines[] = [
                    'product' => $product,
                    'quantity' => $quantity,
                    'price' => $price,
                ];
            }

            // Créer la commande.
            $order = Order::create([
                'user_id' => Auth::id(),
                'guest_name' => $validated['customer_name'],
                'customer_name' => $validated['customer_name'],
                'customer_email' => $validated['customer_email'] ?? null,
                'customer_phone' => $validated['customer_phone'],
                'total_amount' => $total,
                'status' => 'en_attente',
                'address' => $validated['customer_address'],
                'phone' => $validated['customer_phone'],
            ]);

            // Enregistrer les produits et mettre à jour les stocks.
            foreach ($orderLines as $line) {

                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $line['product']->id,
                    'quantity' => $line['quantity'],
                    'price' => $line['price'],
                ]);

                $line['product']->decrement(
                    'stock',
                    $line['quantity']
                );

                $line['product']->increment(
                    'sales_count',
                    $line['quantity']
                );
            }

            return $order;
        });

        // Vider le panier seulement après l'enregistrement réussi.
        session()->forget('cart');

        // Autoriser cette session à consulter la confirmation.
        session()->put('checkout_order_id', $order->id);

        return redirect()
            ->route('checkout.success', $order->id)
            ->with('success', 'Votre commande a été enregistrée avec succès !');
    }

    /**
     * Afficher la confirmation de commande.
     */
    public function success($orderId)
    {
        if ((int) session('checkout_order_id') !== (int) $orderId) {
            abort(404);
        }

        $order = Order::with('items.product')
            ->findOrFail($orderId);

        return view('store.checkout-success', compact('order'));
    }

    /**
     * Déterminer le prix réel du produit.
     */
    private function getProductPrice(Product $product): float
    {
        if (
            $product->is_promo &&
            $product->promo_price !== null &&
            $product->promo_price > 0 &&
            $product->promo_price < $product->price
        ) {
            return (float) $product->promo_price;
        }

        return (float) $product->price;
    }
}
