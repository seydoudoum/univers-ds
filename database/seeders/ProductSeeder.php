<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Créer les catégories
        $categories = [
            ['name' => 'Électronique', 'slug' => 'electronique', 'icon' => 'fa-tv', 'is_popular' => true],
            ['name' => 'Mode & Vêtements', 'slug' => 'mode-vetements', 'icon' => 'fa-tshirt', 'is_popular' => true],
            ['name' => 'Maison & Cuisine', 'slug' => 'maison-cuisine', 'icon' => 'fa-home', 'is_popular' => true],
            ['name' => 'Auto & Moto', 'slug' => 'auto-moto', 'icon' => 'fa-car', 'is_popular' => true],
            ['name' => 'Beauté & Santé', 'slug' => 'beaute-sante', 'icon' => 'fa-heart', 'is_popular' => true],
            ['name' => 'Bébé & Enfant', 'slug' => 'bebe-enfant', 'icon' => 'fa-baby', 'is_popular' => true],
        ];

        foreach ($categories as $cat) {
            Category::firstOrCreate(['slug' => $cat['slug']], $cat);
        }

        // 2. Créer les produits
        $products = [
            [
                'name' => 'Smartphone Pro Max',
                'category_slug' => 'electronique',
                'price' => 450000,
                'description' => 'Un smartphone puissant avec un écran AMOLED et 128 Go de stockage.',
                'stock' => 15,
            ],
            [
                'name' => 'Casque Bluetooth',
                'category_slug' => 'electronique',
                'price' => 25000,
                'description' => 'Casque sans fil avec réduction de bruit active.',
                'stock' => 30,
            ],
            [
                'name' => 'T-shirt en Coton',
                'category_slug' => 'mode-vetements',
                'price' => 7500,
                'description' => 'T-shirt confortable et élégant, 100% coton.',
                'stock' => 50,
            ],
            [
                'name' => 'Mixeur de Cuisine',
                'category_slug' => 'maison-cuisine',
                'price' => 35000,
                'description' => 'Mixeur puissant pour vos préparations culinaires.',
                'stock' => 10,
            ],
            [
                'name' => 'Casque de Moto',
                'category_slug' => 'auto-moto',
                'price' => 45000,
                'description' => 'Casque de protection homologué.',
                'stock' => 20,
            ],
        ];

        foreach ($products as $prod) {
            $category = Category::where('slug', $prod['category_slug'])->first();
            if ($category) {
                Product::firstOrCreate(
                    ['slug' => Str::slug($prod['name'])],
                    [
                        'category_id' => $category->id,
                        'name' => $prod['name'],
                        'description' => $prod['description'],
                        'price' => $prod['price'],
                        'stock' => $prod['stock'],
                        'image' => null,
                        'is_verified' => true,
                        'rating' => 4.5,
                        'sales_count' => rand(10, 100),
                    ]
                );
            }
        }
    }
}