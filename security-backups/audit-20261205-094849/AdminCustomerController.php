<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;

class AdminCustomerController extends Controller
{
    public function index()
    {
        $customers = User::with('role')
            ->withCount('orders')
            ->withSum('orders', 'total_amount')
            ->latest()
            ->paginate(15);

        $roles = Role::all();

        return view('admin.customers.index', compact('customers', 'roles'));
    }

    public function updateRole(Request $request, User $user)
    {
        $request->validate([
            'role_id' => 'required|exists:roles,id',
            'is_admin' => 'required|boolean',
        ]);

        $user->update([
            'role_id' => $request->role_id,
            'is_admin' => $request->is_admin,
        ]);

        return redirect()->back()->with('success', 'Rôle de l\'utilisateur mis à jour.');
    }
}