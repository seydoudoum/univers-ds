<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Créer les rôles avec firstOrCreate pour éviter les doublons
        $superadmin = Role::firstOrCreate(
            ['slug' => 'superadmin'],
            ['name' => 'Superadmin', 'description' => 'Accès total']
        );
        $admin = Role::firstOrCreate(
            ['slug' => 'admin'],
            ['name' => 'Admin', 'description' => 'Accès général']
        );
        $commercial = Role::firstOrCreate(
            ['slug' => 'commercial'],
            ['name' => 'Commercial', 'description' => 'Gestion des produits et commandes']
        );
        $financier = Role::firstOrCreate(
            ['slug' => 'financier'],
            ['name' => 'Financier', 'description' => 'Gestion des paiements']
        );

        // 2. Créer les permissions avec firstOrCreate
        $permissions = [
            ['name' => 'Voir le tableau de bord', 'slug' => 'view_dashboard', 'group' => 'Dashboard'],
            ['name' => 'Voir les produits', 'slug' => 'view_products', 'group' => 'Produits'],
            ['name' => 'Créer un produit', 'slug' => 'create_products', 'group' => 'Produits'],
            ['name' => 'Modifier un produit', 'slug' => 'edit_products', 'group' => 'Produits'],
            ['name' => 'Supprimer un produit', 'slug' => 'delete_products', 'group' => 'Produits'],
            ['name' => 'Voir les commandes', 'slug' => 'view_orders', 'group' => 'Commandes'],
            ['name' => 'Modifier le statut', 'slug' => 'edit_orders', 'group' => 'Commandes'],
            ['name' => 'Voir les clients', 'slug' => 'view_customers', 'group' => 'Clients'],
            ['name' => 'Gérer les paramètres', 'slug' => 'manage_settings', 'group' => 'Paramètres'],
            ['name' => 'Voir les logs', 'slug' => 'view_logs', 'group' => 'Sécurité'],
        ];

        foreach ($permissions as $perm) {
            Permission::firstOrCreate(['slug' => $perm['slug']], $perm);
        }

        // 3. Attribuer les permissions (sync pour éviter les doublons)
        $superadmin->permissions()->sync(Permission::all()->pluck('id'));
        $admin->permissions()->sync(Permission::where('group', '!=', 'Sécurité')->pluck('id'));
        $commercial->permissions()->sync(
            Permission::whereIn('slug', ['view_dashboard', 'view_products', 'create_products', 'edit_products', 'view_orders'])->pluck('id')
        );
        $financier->permissions()->sync(
            Permission::whereIn('slug', ['view_dashboard', 'view_orders'])->pluck('id')
        );

        // 4. Assigner le rôle Superadmin à l'utilisateur admin existant
        $user = User::where('email', 'admin@univers-ds.ml')->first();
        if ($user) {
            $user->role_id = $superadmin->id;
            $user->save();
        }
    }
}