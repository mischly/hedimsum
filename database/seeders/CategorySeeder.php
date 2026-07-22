<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        Category::create(['name' => 'Dimsum Original', 'group' => 'dimsum']);
        Category::create(['name' => 'Dimsum Mentai', 'group' => 'dimsum']);
        Category::create(['name' => 'Aneka Minuman', 'group' => 'minuman']);
    }
}