<?php

namespace Database\Seeders;

use App\Models\Slide;
use Illuminate\Database\Seeder;

class SlideSeeder extends Seeder
{
    public function run(): void
    {
        Slide::firstOrCreate(
            ['order' => 1],
            [
                'title' => 'Bienvenue sur Univers DS',
                'subtitle' => 'Votre boutique multi-produits au Mali. Livraison rapide et sécurisée.',
                'media_path' => 'https://images.unsplash.com/photo-1607082348824-0a96f2a4b9da?q=80&w=2000&auto=format&fit=crop',
                'media_type' => 'image',
                'button_text' => 'Découvrir la boutique',
                'button_link' => '/produits',
            ]
        );

        Slide::firstOrCreate(
            ['order' => 2],
            [
                'title' => 'Promo Spéciale Électronique',
                'subtitle' => 'Profitez de -20% sur les écouteurs et accessoires.',
                'media_path' => 'https://images.unsplash.com/photo-1505740420928-5e560c06d30e?q=80&w=2000&auto=format&fit=crop',
                'media_type' => 'image',
                'button_text' => 'Voir les promos',
                'button_link' => '/produits',
            ]
        );
    }
}