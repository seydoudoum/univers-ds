<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Création des catégories
        $electronique = Category::create(['name' => 'Électronique', 'slug' => 'electronique']);
        $mode = Category::create(['name' => 'Mode', 'slug' => 'mode']);
        $maison = Category::create(['name' => 'Maison', 'slug' => 'maison']);
        $beaute = Category::create(['name' => 'Beauté', 'slug' => 'beaute']);

        // Création des produits
        Product::create([
            'category_id' => $electronique->id,
            'name' => 'Smartphone Pro Max',
            'slug' => 'smartphone-pro-max',
            'price' => 450000,
            'old_price' => 500000,
            'image_url' => 'https://picsum.photos/seed/p1/400/400',
            'is_popular' => true,
        ]);

        Product::create([
            'category_id' => $electronique->id,
            'name' => 'Casque Bluetooth',
            'slug' => 'casque-bluetooth',
            'price' => 75000,
            'image_url' => 'https://picsum.photos/seed/p2/400/400',
            'is_new' => true,
        ]);

        Product::create([
            'category_id' => $mode->id,
            'name' => 'Chemise en Lin',
            'slug' => 'chemise-en-lin',
            'price' => 25000,
            'old_price' => 30000,
            'image_url' => 'https://picsum.photos/seed/p3/400/400',
            'is_new' => true,
            'is_popular' => true,
        ]);

        Product::create([
            'category_id' => $electronique->id,
            'name' => 'Montre Connectée',
            'slug' => 'montre-connectee',
            'price' => 120000,
            'image_url' => 'https://picsum.photos/seed/p4/400/400',
            'is_popular' => true,
        ]);

        Product::create([
            'category_id' => $mode->id,
            'name' => 'Sac à main cuir',
            'slug' => 'sac-a-main-cuir',
            'price' => 85000,
            'image_url' => 'https://picsum.photos/seed/p5/400/400',
            'is_new' => true,
        ]);

        Product::create([
            'category_id' => $maison->id,
            'name' => 'Lampe de chevet',
            'slug' => 'lampe-de-chevet',
            'price' => 35000,
            'old_price' => 45000,
            'image_url' => 'https://picsum.photos/seed/p6/400/400',
        ]);
    }
}