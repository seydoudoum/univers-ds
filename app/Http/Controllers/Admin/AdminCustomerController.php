<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminCustomerController extends Controller
{
    public function index(Request $request)
    {
        $actor = $request->user();

        $isSuperadmin = $actor->is_admin
            && $actor->role?->slug === 'superadmin';

        $isAdmin = $actor->is_admin
            && $actor->role?->slug === 'admin';

        abort_unless($isSuperadmin || $isAdmin, 403);

        $customers = User::with('role')
            ->withCount('orders')
            ->withSum('orders', 'total_amount')
            ->latest()
            ->paginate(15);

        if ($isSuperadmin) {
            $roles = Role::orderBy('id')->get();
        } else {
            $roles = Role::whereIn('slug', [
                'commercial',
                'financier',
            ])->orderBy('id')->get();
        }

        return view('admin.customers.index', compact(
            'customers',
            'roles',
            'isSuperadmin',
            'isAdmin'
        ));
    }

    public function updateRole(Request $request, User $user)
    {
        $actor = $request->user();

        $isSuperadmin = $actor->is_admin
            && $actor->role?->slug === 'superadmin';

        $isAdmin = $actor->is_admin
            && $actor->role?->slug === 'admin';

        abort_unless($isSuperadmin || $isAdmin, 403);

       $validated = $request->validate([
    'role_id' => [
        'present',
        'nullable',
        'integer',
        'exists:roles,id',
    ],
]);

        DB::transaction(function () use (
            $user,
            $actor,
            $isSuperadmin,
            $validated
        ) {
            $target = User::with('role')
                ->lockForUpdate()
                ->findOrFail($user->id);

            // Interdire toute modification de son propre rôle.
            abort_if($target->id === $actor->id, 403,
                'Vous ne pouvez pas modifier votre propre rôle.');

            // Protéger le compte Superadmin existant.
            abort_if($target->role?->slug === 'superadmin', 403,
                'Le compte Superadmin est protégé.');

            // Un Admin ne peut pas modifier un compte administrateur.
            if (!$isSuperadmin) {
                abort_if(
                    $target->is_admin || $target->role?->slug === 'admin',
                    403,
                    'Vous ne pouvez pas modifier ce compte.'
                );
            }

            $role = null;

            if (!empty($validated['role_id'])) {
                $role = Role::findOrFail($validated['role_id']);
            }

            // Seul le Superadmin peut attribuer les rôles privilégiés.
            if (!$isSuperadmin && $role &&
                in_array($role->slug, ['admin', 'superadmin'], true)) {
                abort(403, 'Vous ne pouvez pas attribuer ce rôle.');
            }

            $target->role_id = $role?->id;

            // Le statut administrateur dépend exclusivement du rôle.
            $target->is_admin = $role
                && in_array($role->slug, ['admin', 'superadmin'], true);

            $target->save();
        });

        return redirect()->back()->with(
            'success',
            'Le rôle de l’utilisateur a été mis à jour.'
        );
    }
}
