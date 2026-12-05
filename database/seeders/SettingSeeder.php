<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            ['key' => 'phone', 'value' => '+223 83 68 03 19'],
            ['key' => 'whatsapp', 'value' => '22352229523'],
            ['key' => 'email', 'value' => 'contact@univers-ds.ml'],
            ['key' => 'address', 'value' => 'Bamako, Mali'],
            ['key' => 'facebook', 'value' => 'https://facebook.com/universds'],
            ['key' => 'instagram', 'value' => 'https://instagram.com/universds'],
        ];

        foreach ($settings as $setting) {
            Setting::create($setting);
        }
    }
}