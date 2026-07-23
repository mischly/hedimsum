<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $original = Category::where('name', 'Dimsum Original')->first();
        $mentai   = Category::where('name', 'Dimsum Mentai')->first();
        $minuman  = Category::where('name', 'Aneka Minuman')->first();

        $data = [
            [$original->id, 'Isi 4 pcs', 16000, 'dimsum-original.jpg', true],
            [$original->id, 'Isi 8 pcs', 30000, 'menu6.jpg', true],
            [$original->id, 'Isi 16 pcs', 60000, 'menu2.jpg', true],

            [$mentai->id, 'Isi 3 pcs', 16000, 'menu3.jpg', true],
            [$mentai->id, 'Isi 6 pcs', 30000, 'menu4.jpg', true],
            [$mentai->id, 'Isi 16 pcs', 80000, 'dimsum-mentai.jpg', true],

            [$minuman->id, 'Ice Cappuccino', 10000, 'ice-cappuccino.png', false],
            [$minuman->id, 'Matcha Latte', 10000, 'matcha-latte.jpg', false],
            [$minuman->id, 'Thai Tea', 10000, 'thai-tea.png', false],
            [$minuman->id, 'Ice Orange', 5000, 'ice-orange.png', false],
            [$minuman->id, 'Ice/Hot Tea', 5000, 'ice-hot-tea.png', false],
            [$minuman->id, 'Ice Strawberry', 5000, 'ice-strawberry.png', false],
        ];

        foreach ($data as [$categoryId, $name, $price, $image, $isBest]) {
            Product::create([
                'category_id' => $categoryId,
                'name' => $name,
                'price' => $price,
                'image' => $image,
                'is_best_menu' => $isBest,
            ]);
        }
    }
}