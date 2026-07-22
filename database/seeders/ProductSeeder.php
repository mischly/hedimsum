<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        for ($i = 1; $i <= 6; $i++) {
            Product::create([
                'name' => 'Menu ' . $i,
                'price' => 15000,
                'image' => 'menu' . $i . '.jpg',
                'is_best_menu' => true,
            ]);
        }
    }
}