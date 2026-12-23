<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        foreach (['Main Course', 'Beverage', 'Dessert', 'Snack'] as $name) {
            Category::firstOrCreate(['name' => $name]);
        }
    }
}
