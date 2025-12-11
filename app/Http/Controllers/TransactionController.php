<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Transaction;
use App\Models\Product;

class TransactionController extends Controller
{
    public function index(Request $request)
    {
        $start = $request->query('start_date');
        $end = $request->query('end_date');

        $query = Transaction::with('product')->orderByDesc('date')->orderByDesc('id');
        if ($start) {
            $query->whereDate('date', '>=', $start);
        }
        if ($end) {
            $query->whereDate('date', '<=', $end);
        }

        $transactions = $query->paginate(15)->withQueryString();

        // Laporan
        $reportQuery = Transaction::query();
        if ($start) $reportQuery->whereDate('date', '>=', $start);
        if ($end) $reportQuery->whereDate('date', '<=', $end);

        $totalSales = (clone $reportQuery)->where('type', 'out')->sum('total');
        $totalPurchases = (clone $reportQuery)->where('type', 'in')->sum('total');
        $grossProfit = $totalSales - $totalPurchases;

        return view('transactions.index', [
            'transactions' => $transactions,
            'totalSales' => $totalSales,
            'totalPurchases' => $totalPurchases,
            'grossProfit' => $grossProfit,
            'start' => $start,
            'end' => $end,
        ]);
    }

    public function create()
    {
        $products = Product::orderBy('name')->get(['id','name','price']);
        return view('transactions.create', [
            'products' => $products,
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'type' => 'required|in:in,out',
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
            'price' => 'required|integer|min:0',
            'note' => 'nullable|string|max:255',
            'date' => 'nullable|date',
        ]);

        $date = $data['date'] ?? now()->toDateString();
        $total = $data['price'] * $data['quantity'];

        DB::transaction(function () use ($data, $date, $total) {
            $lastId = (int) (Transaction::max('id') ?? 0) + 1;
            $code = 'TRX' . str_pad((string)$lastId, 3, '0', STR_PAD_LEFT);

            $trx = Transaction::create([
                'code' => $code,
                'date' => $date,
                'type' => $data['type'],
                'product_id' => $data['product_id'],
                'quantity' => $data['quantity'],
                'price' => $data['price'],
                'total' => $total,
                'note' => $data['note'] ?? null,
            ]);

            // Sesuaikan stok produk secara sederhana
            $product = Product::find($data['product_id']);
            if ($data['type'] === 'in') {
                $product->stock += $data['quantity'];
            } else {
                $product->stock = max(0, $product->stock - $data['quantity']);
            }
            $product->save();
        });

        return redirect()->route('transactions.index')->with('success', 'Transaksi berhasil disimpan.');
    }
}
