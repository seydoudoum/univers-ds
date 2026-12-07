<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class TrackOrderController extends Controller
{
    /**
     * Afficher le formulaire de suivi.
     */
    public function index()
    {
        return view('store.track');
    }

    /**
     * Rechercher une commande avec son numéro et son téléphone.
     */
    public function submit(Request $request)
    {
        $validated = $request->validate([
            'order_id' => 'required|integer|min:1',
            'phone' => 'required|string|max:40',
        ]);

        $order = Order::with('items.product')
            ->where('id', $validated['order_id'])
            ->where('phone', trim($validated['phone']))
            ->first();

        if (!$order) {
            return redirect()
                ->route('track.index')
                ->with('error', 'Aucune commande trouvée avec ces informations.');
        }

        return view('store.track', compact('order'));
    }
}
