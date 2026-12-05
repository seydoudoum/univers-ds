<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class TrackOrderController extends Controller
{
    public function index()
    {
        return view('store.track');
    }

    public function track(Request $request)
    {
        $request->validate([
            'order_id' => 'required|string',
        ]);

        $order = Order::with('items.product')
            ->where('id', $request->order_id)
            ->first();

        if (!$order) {
            return redirect()->back()->with('error', 'Aucune commande trouvée avec ce numéro.');
        }

        return view('store.track', compact('order'));
    }
}