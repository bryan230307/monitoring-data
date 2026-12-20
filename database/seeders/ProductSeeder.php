<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $products = [
            [
                'name' => 'Laptop ASUS VivoBook',
                'descriptions' => 'Laptop bisnis dengan performa tinggi',
                'price' => 12500000,
                'stock' => 8,
                'gambar' => null,
            ],
            [
                'name' => 'Smartphone Samsung Galaxy S23',
                'descriptions' => 'Smartphone dengan kualitas kamera terbaik',
                'price' => 18900000,
                'stock' => 10,
                'gambar' => null,
            ],
            [
                'name' => 'Headphone Sony WH-1000XM5',
                'descriptions' => 'Headphone noise cancelling premium, baterai 30 jam',
                'price' => 4500000,
                'stock' => 15,
                'gambar' => null,
            ],
            [
                'name' => 'Smartwatch Apple Watch SE',
                'descriptions' => 'Jam pintar untuk olahraga dan notifikasi',
                'price' => 3800000,
                'stock' => 12,
                'gambar' => null,
            ],
            [
                'name' => 'Kamera Canon EOS M50 Mark II',
                'descriptions' => 'Kamera mirrorless cocok untuk konten kreator',
                'price' => 9800000,
                'stock' => 5,
                'gambar' => null,
            ],
            [
                'name' => 'Speaker JBL Flip 6 Portable',
                'descriptions' => 'Speaker bluetooth tahan air, suara bass nendang',
                'price' => 1750000,
                'stock' => 20,
                'gambar' => null,
            ],
        ];

        foreach ($products as $product) {
            Product::query()->updateOrCreate(
                ['name' => $product['name']],
                $product,
            );
        }

        $this->command->info('Products seeded successfully.');
    }
}