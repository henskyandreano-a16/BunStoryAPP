<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $menu = [
            ['Fruit Sando', 'Strawberry Sando', 15000],
            ['Fruit Sando', 'Grape Sando', 15000],
            ['Fruit Sando', 'Mix Fruit Sando (Strawberry, Grape, Kiwi, Mango)', 18000],
            ['Savory Sando', 'Chicken Sandwich', 16000],
        ];

        foreach ($menu as [$category, $name, $price]) {
            Product::firstOrCreate(['name' => $name], compact('category', 'price'));
        }
    }
}
