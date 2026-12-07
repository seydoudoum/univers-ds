<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use App\Models\ActivityLog;
use App\Models\Setting;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    /**
     * Tableau de bord Superadmin.
     */
    public function index()
    {
        // Statistiques générales
        $stats = [
            'total_revenue' => Order::where('status', '!=', 'annulé')
                ->sum('total_amount'),

            'total_orders' => Order::count(),

            'total_products' => Product::count(),

            'total_customers' => User::where('is_admin', false)->count(),

            'pending_orders' => Order::where('status', 'en_attente')->count(),

            'shipped_orders' => Order::where('status', 'expédié')->count(),

            'delivered_orders' => Order::where('status', 'livré')->count(),

            'cancelled_orders' => Order::where('status', 'annulé')->count(),
        ];

        // Commandes non annulées des 7 derniers jours
        $chartData = Order::selectRaw(
                'DATE(created_at) as date, SUM(total_amount) as total'
            )
            ->where('status', '!=', 'annulé')
            ->where('created_at', '>=', now()->subDays(7))
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        $dates = $chartData->pluck('date');
        $totals = $chartData->pluck('total');

        // Dernières commandes
        $recentOrders = Order::with('user')
            ->latest()
            ->take(5)
            ->get();

        // Produits avec stock faible
        $lowStockProducts = Product::where('stock', '<', 5)
            ->orderBy('stock')
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'stats',
            'recentOrders',
            'lowStockProducts',
            'dates',
            'totals'
        ));
    }

    /**
     * Afficher les journaux d'activité.
     */
    public function logs()
    {
        $logs = ActivityLog::with('user')
            ->latest()
            ->paginate(20);

        return view('admin.logs', compact('logs'));
    }

    /**
     * Afficher les paramètres.
     */
    public function settings()
    {
        $settings = Setting::all()
            ->pluck('value', 'key')
            ->toArray();

        return view('admin.settings', compact('settings'));
    }

    /**
     * Enregistrer les paramètres.
     */
    public function updateSettings(Request $request)
    {
        $data = $request->except('_token', '_method');

        foreach ($data as $key => $value) {
            Setting::updateOrCreate(
                ['key' => $key],
                ['value' => is_array($value)
                    ? json_encode($value)
                    : $value]
            );
        }

        return redirect()
            ->back()
            ->with('success', 'Paramètres mis à jour avec succès.');
    }
}
