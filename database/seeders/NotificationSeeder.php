<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Notification;
use App\Models\Product;

class NotificationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Ambil beberapa produk untuk contoh notifikasi
        $products = Product::all();
        
        if ($products->count() > 0) {
            // Notifikasi untuk produk dengan stok rendah atau habis
            foreach ($products as $product) {
                if ($product->stock == 0) {
                    Notification::create([
                        'product_id' => $product->id,
                        'message' => 'Stok ' . $product->name . ' telah habis',
                        'type' => 'out_of_stock',
                        'read' => false,
                    ]);
                } elseif ($product->stock > 0 && $product->stock <= 10) {
                    Notification::create([
                        'product_id' => $product->id,
                        'message' => 'Stok ' . $product->name . ' hampir habis (tersisa ' . $product->stock . ')',
                        'type' => 'low_stock',
                        'read' => false,
                    ]);
                }
            }
        }
    }
}
