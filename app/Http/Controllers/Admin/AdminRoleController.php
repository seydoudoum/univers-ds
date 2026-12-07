<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Permission;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class AdminRoleController extends Controller
{
    /**
     * Vérifie que l'utilisateur connecté est réellement Superadmin.
     */
    private function requireSuperadmin(Request $request): void
    {
        $user = $request->user();

        abort_unless(
            $user
            && (bool) $user->is_admin
            && $user->role?->slug === 'superadmin',
            403,
            'Accès réservé au Superadmin.'
        );
    }

    /**
     * Liste des rôles : Superadmin et Admin uniquement.
     */
    public function index(Request $request)
    {
        $user = $request->user();

        $isSuperadmin = $user
            && (bool) $user->is_admin
            && $user->role?->slug === 'superadmin';

        $isAdmin = $user
            && (bool) $user->is_admin
            && $user->role?->slug === 'admin';

        abort_unless($isSuperadmin || $isAdmin, 403);

        $roles = Role::withCount(['users', 'permissions'])
            ->orderBy('id')
            ->get();

        return view('admin.roles.index', compact(
            'roles',
            'isSuperadmin',
            'isAdmin'
        ));
    }

    /**
     * Formulaire de création.
     */
    public function create(Request $request)
    {
        $this->requireSuperadmin($request);

        $permissions = Permission::orderBy('group')
            ->orderBy('name')
            ->get()
            ->groupBy('group');

        return view('admin.roles.create', compact('permissions'));
    }

    /**
     * Enregistrement d'un nouveau rôle.
     */
    public function store(Request $request)
    {
        $this->requireSuperadmin($request);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'slug' => [
                'required',
                'string',
                'max:255',
                'alpha_dash',
                'not_in:superadmin,admin',
                Rule::unique('roles', 'slug'),
            ],
            'description' => ['nullable', 'string', 'max:1000'],
            'permissions' => ['sometimes', 'nullable', 'array'],
            'permissions.*' => [
                'required',
                'integer',
                'distinct',
                'exists:permissions,id',
            ],
        ]);

        DB::transaction(function () use ($validated) {
            $role = Role::create([
                'name' => $validated['name'],
                'slug' => $validated['slug'],
                'description' => $validated['description'] ?? null,
            ]);

            $role->permissions()->sync(
                $validated['permissions'] ?? []
            );
        });

        return redirect()
            ->route('admin.roles.index')
            ->with('success', 'Rôle créé avec succès.');
    }

    /**
     * Formulaire de modification.
     */
    public function edit(Request $request, Role $role)
    {
        $this->requireSuperadmin($request);

        abort_if(
            $role->slug === 'superadmin',
            403,
            'Le rôle Superadmin ne peut pas être modifié.'
        );

        $permissions = Permission::orderBy('group')
            ->orderBy('name')
            ->get()
            ->groupBy('group');

        $rolePermissions = $role->permissions()
            ->pluck('permissions.id')
            ->toArray();

        return view('admin.roles.edit', compact(
            'role',
            'permissions',
            'rolePermissions'
        ));
    }

    /**
     * Mise à jour d'un rôle.
     */
    public function update(Request $request, Role $role)
    {
        $this->requireSuperadmin($request);

        abort_if(
            $role->slug === 'superadmin',
            403,
            'Le rôle Superadmin ne peut pas être modifié.'
        );

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:1000'],
            'permissions' => ['sometimes', 'nullable', 'array'],
            'permissions.*' => [
                'required',
                'integer',
                'distinct',
                'exists:permissions,id',
            ],
        ]);

        DB::transaction(function () use ($role, $validated) {
            $lockedRole = Role::whereKey($role->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedRole->slug === 'superadmin') {
                abort(403, 'Le rôle Superadmin ne peut pas être modifié.');
            }

            $lockedRole->update([
                'name' => $validated['name'],
                'description' => $validated['description'] ?? null,
            ]);

            $lockedRole->permissions()->sync(
                $validated['permissions'] ?? []
            );
        });

        return redirect()
            ->route('admin.roles.index')
            ->with('success', 'Rôle mis à jour avec succès.');
    }

    /**
     * Suppression d'un rôle personnalisé non attribué.
     */
    public function destroy(Request $request, Role $role)
    {
        $this->requireSuperadmin($request);

        abort_if(
            in_array($role->slug, ['superadmin', 'admin'], true),
            403,
            'Les rôles système ne peuvent pas être supprimés.'
        );

        DB::transaction(function () use ($role) {
            $lockedRole = Role::whereKey($role->id)
                ->lockForUpdate()
                ->firstOrFail();

            if (in_array($lockedRole->slug, ['superadmin', 'admin'], true)) {
                abort(403, 'Ce rôle système ne peut pas être supprimé.');
            }

            if ($lockedRole->users()->exists()) {
                abort(
                    403,
                    'Impossible de supprimer ce rôle : il est attribué à des utilisateurs.'
                );
            }

            $lockedRole->delete();
        });

        return redirect()
            ->route('admin.roles.index')
            ->with('success', 'Rôle supprimé avec succès.');
    }
}
