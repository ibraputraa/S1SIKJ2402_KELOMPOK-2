<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use App\Models\Product;
use App\Models\Transaction;

class TransactionSeeder extends Seeder
{
    public function run(): void
    {
        $products = Product::all();
        if ($products->isEmpty()) {
            return;
        }

        $types = ['in', 'out'];
        $dateStart = now()->subDays(30);

        for ($i = 1; $i <= 20; $i++) {
            $product = $products->random();
            $type = $types[array_rand($types)];
            $quantity = rand(2, 25);
            // asumsi harga beli ~70% dari harga jual
            $unitPrice = $type === 'out' ? $product->price : (int) round($product->price * 0.7);
            $date = $dateStart->copy()->addDays(rand(0, 29));

            Transaction::create([
                'code' => 'TRX' . str_pad((string)$i, 3, '0', STR_PAD_LEFT),
                'date' => $date->format('Y-m-d'),
                'type' => $type,
                'product_id' => $product->id,
                'quantity' => $quantity,
                'price' => $unitPrice,
                'total' => $unitPrice * $quantity,
                'note' => $type === 'out' ? 'Penjualan retail' : 'Pembelian dari supplier',
            ]);
        }
    }
}
