<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            'Elektronik',
            'Fashion',
            'Makanan & Minuman',
            'Kesehatan & Kecantikan',
            'Olahraga',
            'Rumah Tangga'
        ];

        foreach ($categories as $cat) {
            Category::create([
                'name' => $cat,
                'slug' => \Str::slug($cat),
                'description' => 'Kategori ' . $cat,
                'is_active' => true
            ]);
        }

        $products = [
            ['name' => 'Smartphone Samsung Galaxy', 'category_id' => 1, 'price' => 4500000, 'discount_price' => 3999000, 'stock' => 50],
            ['name' => 'Laptop ASUS VivoBook', 'category_id' => 1, 'price' => 7500000, 'discount_price' => null, 'stock' => 30],
            ['name' => 'Kaos Polos Premium', 'category_id' => 2, 'price' => 85000, 'discount_price' => 75000, 'stock' => 100],
            ['name' => 'Celana Jeans Denim', 'category_id' => 2, 'price' => 250000, 'discount_price' => null, 'stock' => 75],
            ['name' => 'Kopi Arabica Premium', 'category_id' => 3, 'price' => 125000, 'discount_price' => 99000, 'stock' => 200],
            ['name' => 'Teh Hijau Organik', 'category_id' => 3, 'price' => 75000, 'discount_price' => null, 'stock' => 150],
            ['name' => 'Serum Vitamin C', 'category_id' => 4, 'price' => 175000, 'discount_price' => 149000, 'stock' => 80],
            ['name' => 'Masker Wajah Premium', 'category_id' => 4, 'price' => 95000, 'discount_price' => null, 'stock' => 120],
        ];

        foreach ($products as $prod) {
            Product::create([
                'category_id' => $prod['category_id'],
                'name' => $prod['name'],
                'slug' => \Str::slug($prod['name']),
                'description' => 'Deskripsi untuk ' . $prod['name'],
                'price' => $prod['price'],
                'discount_price' => $prod['discount_price'],
                'stock' => $prod['stock'],
                'sku' => 'SKU-' . strtoupper(\Str::random(8)),
                'is_active' => true,
                'is_featured' => true
            ]);
        }
    }
}