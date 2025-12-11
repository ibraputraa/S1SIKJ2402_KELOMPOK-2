<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;
use App\Models\Notification;

class DashboardController extends Controller
{
    public function index()
    {
        $totalProducts = Product::count();
        $availableStockCount = Product::where('stock', '>', 0)->count();
        
        $outOfStockCount = Product::where('stock', '=', 0)->count();
        $outOfStockProducts = Product::where('stock', '=', 0)->get();
        
        // Buat notifikasi untuk stok kosong
        foreach ($outOfStockProducts as $product) {
            // Cek apakah notifikasi sudah ada
            $existingNotification = \App\Models\Notification::where('product_id', $product->id)
                ->where('type', 'out_of_stock')
                ->first();

            if (!$existingNotification) {
                \App\Models\Notification::create([
                    'product_id' => $product->id,
                    'message' => 'Stok ' . $product->name . ' telah habis',
                    'type' => 'out_of_stock',
                    'read' => false
                ]);
            }
        }
        
        $categories = Category::withCount('products')->get();
        $products = Product::with('category')->get();
        
        return view('dashboard', [
            'totalProducts' => $totalProducts,
            'availableStockCount' => $availableStockCount,
            'outOfStockCount' => $outOfStockCount,
            'outOfStockProducts' => $outOfStockProducts,
            'categories' => $categories,
            'products' => $products
        ]);
    }
}
