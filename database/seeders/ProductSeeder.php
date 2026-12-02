<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            [
                'name' => 'Parfum Ocean Blue',
                'description' => 'Aroma segar dengan karakter aquatic.',
                'price' => 150000,
                'stock' => 25,
            ],
            [
                'name' => 'Parfum Midnight',
                'description' => 'Aroma elegan untuk penggunaan malam.',
                'price' => 200000,
                'stock' => 15,
            ],
            [
                'name' => 'Parfum Vanilla',
                'description' => 'Aroma manis dengan sentuhan vanilla.',
                'price' => 175000,
                'stock' => 20,
            ],
            [
                'name' => 'Parfum Fresh Citrus',
                'description' => 'Aroma citrus yang ringan dan menyegarkan.',
                'price' => 125000,
                'stock' => 30,
            ],
            [
                'name' => 'Parfum Woody',
                'description' => 'Aroma kayu dengan karakter hangat.',
                'price' => 225000,
                'stock' => 10,
            ],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}
