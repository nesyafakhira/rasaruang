<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Menu;
use Illuminate\Database\Seeder;

class MenuSeeder extends Seeder
{
    public function run(): void
    {
        $cat = Category::pluck('id', 'name');

        $rows = [
            ['Nasi Goreng Spesial', 'Main Course', 25000, 'medium', 20, 'nasi-goreng.jpg', 'Nasi goreng dengan telur, ayam suwir, dan acar.'],
            ['Es Teh Manis', 'Beverage', 5000, 'none', 30, 'es-teh.jpg', 'Teh dingin manis segar.'],
            ['Ayam Geprek Level 5', 'Main Course', 22000, 'hot', 15, 'geprek.jpg', 'Ayam crispy dengan sambal bawang pedas.'],
            ['Mie Goreng Jawa', 'Main Course', 20000, 'mild', 0, 'mie-goreng.jpg', 'Mie goreng bumbu khas Jawa.'],
            ['Pisang Goreng Keju', 'Dessert', 12000, 'none', 18, 'pisang.jpg', 'Pisang goreng renyah taburan keju.'],
            ['Kentang Goreng', 'Snack', 15000, 'none', 25, 'kentang.jpg', 'Kentang goreng renyah dengan saus.'],
        ];

        foreach ($rows as [$name, $category, $price, $spice, $stock, $image, $desc]) {
            Menu::updateOrCreate(['name' => $name], [
                'category_id' => $cat[$category],
                'price' => $price,
                'spice_level' => $spice,
                'stock' => $stock,
                'image' => $image,
                'description' => $desc,
                'is_available' => $stock > 0,
            ]);
        }
    }
}
