<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            ['name' => 'Laptop', 'description' => 'Laptop 14 inci.', 'price' => 8999000, 'stock' => 15],
            ['name' => 'Mouse', 'description' => 'Mouse wireless.', 'price' => 189000, 'stock' => 50],
            ['name' => 'Keyboard', 'description' => 'Keyboard mechanical.', 'price' => 1450000, 'stock' => 20],
            ['name' => 'Monitor', 'description' => 'Monitor Full HD.', 'price' => 1799000, 'stock' => 12],
            ['name' => 'Headset', 'description' => null, 'price' => 699000, 'stock' => 30],
            ['name' => 'Webcam ', 'description' => 'Webcam Full HD.', 'price' => 1150000, 'stock' => 0],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}