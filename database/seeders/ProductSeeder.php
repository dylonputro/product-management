<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            ['name' => 'Laptop Asus Vivobook 14', 'description' => 'Laptop 14 inci, RAM 16GB, SSD 512GB.', 'price' => 8999000, 'stock' => 15],
            ['name' => 'Mouse Logitech M331', 'description' => 'Mouse wireless dengan klik senyap.', 'price' => 189000, 'stock' => 50],
            ['name' => 'Keyboard Mechanical Keychron K2', 'description' => 'Keyboard mechanical 75% bluetooth.', 'price' => 1450000, 'stock' => 20],
            ['name' => 'Monitor LG 24 inch IPS', 'description' => 'Monitor Full HD 75Hz panel IPS.', 'price' => 1799000, 'stock' => 12],
            ['name' => 'Headset Sony WH-CH520', 'description' => null, 'price' => 699000, 'stock' => 30],
            ['name' => 'Webcam Logitech C920', 'description' => 'Webcam Full HD 1080p dengan mic ganda.', 'price' => 1150000, 'stock' => 0],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}