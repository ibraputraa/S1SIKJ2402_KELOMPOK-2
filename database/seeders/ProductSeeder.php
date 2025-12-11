<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\Category;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $makanan = Category::where('slug', 'makanan')->first();
        $minuman = Category::where('slug', 'minuman')->first();
        $sembako = Category::where('slug', 'sembako')->first();

        $products = [
            // Makanan
            ['category_id' => $makanan->id, 'name' => 'Roti Tawar', 'stock' => 45, 'min_stock' => 20, 'price' => 15000, 'unit' => 'pcs'],
            ['category_id' => $makanan->id, 'name' => 'Mie Instant', 'stock' => 120, 'min_stock' => 50, 'price' => 3500, 'unit' => 'pcs'],
            ['category_id' => $makanan->id, 'name' => 'Biskuit', 'stock' => 80, 'min_stock' => 30, 'price' => 8000, 'unit' => 'pcs'],
            ['category_id' => $makanan->id, 'name' => 'Kue Kering', 'stock' => 5, 'min_stock' => 15, 'price' => 25000, 'unit' => 'box'],
            ['category_id' => $makanan->id, 'name' => 'Keripik', 'stock' => 60, 'min_stock' => 25, 'price' => 12000, 'unit' => 'pcs'],
            
            // Minuman
            ['category_id' => $minuman->id, 'name' => 'Air Mineral', 'stock' => 8, 'min_stock' => 50, 'price' => 3000, 'unit' => 'botol'],
            ['category_id' => $minuman->id, 'name' => 'Teh Botol', 'stock' => 75, 'min_stock' => 40, 'price' => 5000, 'unit' => 'botol'],
            ['category_id' => $minuman->id, 'name' => 'Susu Kotak', 'stock' => 90, 'min_stock' => 35, 'price' => 8500, 'unit' => 'kotak'],
            ['category_id' => $minuman->id, 'name' => 'Jus Buah', 'stock' => 3, 'min_stock' => 20, 'price' => 7000, 'unit' => 'botol'],
            ['category_id' => $minuman->id, 'name' => 'Kopi Sachet', 'stock' => 150, 'min_stock' => 60, 'price' => 2000, 'unit' => 'sachet'],
            
            // Sembako
            ['category_id' => $sembako->id, 'name' => 'Beras Premium', 'stock' => 200, 'min_stock' => 100, 'price' => 15000, 'unit' => 'kg'],
            ['category_id' => $sembako->id, 'name' => 'Gula Pasir', 'stock' => 6, 'min_stock' => 50, 'price' => 14000, 'unit' => 'kg'],
            ['category_id' => $sembako->id, 'name' => 'Minyak Goreng', 'stock' => 80, 'min_stock' => 40, 'price' => 16000, 'unit' => 'liter'],
            ['category_id' => $sembako->id, 'name' => 'Telur Ayam', 'stock' => 4, 'min_stock' => 30, 'price' => 2500, 'unit' => 'butir'],
            ['category_id' => $sembako->id, 'name' => 'Tepung Terigu', 'stock' => 95, 'min_stock' => 45, 'price' => 12000, 'unit' => 'kg'],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}
