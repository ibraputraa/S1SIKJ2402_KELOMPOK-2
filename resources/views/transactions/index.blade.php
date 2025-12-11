@extends('layouts.main')

@section('title', 'Transaksi')

@section('content')
<div class="flex min-h-screen">
    <!-- Sidebar -->
    <aside class="w-48 p-4" style="background-color: #001F3F;">
        <nav class="space-y-2">
            <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg text-white hover:bg-white/10 {{ request()->routeIs('dashboard') ? 'bg-white/20' : '' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                </svg>
                <span class="font-medium">Dashboard</span>
            </a>
            <a href="{{ route('products.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg text-white hover:bg-white/10 {{ request()->routeIs('products.*') ? 'bg-white/20' : '' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                </svg>
                <span class="font-medium">Stok Produk</span>
            </a>
            <a href="{{ route('transactions.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg bg-white/20 text-white">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.25 7.5H3.75m0 0l3 3m-3-3l3-3m16.5 9H3.75m16.5 0l-3 3m3-3l-3-3" />
                </svg>
                <span class="font-medium">Transaksi</span>
            </a>
            <a href="{{ route('notifications.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg text-white hover:bg-white/10 {{ request()->routeIs('notifications.*') ? 'bg-white/20' : '' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path>
                </svg>
                <span class="font-medium">Notifikasi</span>
            </a>
        </nav>
    </aside>

    <!-- Main Content -->
    <div class="flex-1 p-8" style="background-color: #E5EAF5;">
        <div class="max-w-7xl mx-auto">
            <div class="flex items-start justify-between mb-6">
                <div>
                    <h1 class="text-3xl font-bold text-gray-800">Transaksi Stok</h1>
                </div>
                <a href="{{ route('transactions.create') }}" class="bg-gray-700 hover:bg-gray-800 text-white px-5 py-2 rounded-lg">Tambah Transaksi</a>
            </div>

            <!-- Filter dan Laporan -->
            <div class="bg-white rounded-xl shadow-lg p-6 mb-6">
                <form method="GET" class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                    <div>
                        <label class="block text-sm text-gray-700 mb-1">Tanggal Mulai</label>
                        <input type="date" name="start_date" value="{{ $start }}" class="w-full px-3 py-2 border rounded-lg">
                    </div>
                    <div>
                        <label class="block text-sm text-gray-700 mb-1">Tanggal Selesai</label>
                        <input type="date" name="end_date" value="{{ $end }}" class="w-full px-3 py-2 border rounded-lg">
                    </div>
                    <div class="md:col-span-2 flex gap-2">
                        <button class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg">Terapkan</button>
                        <a href="{{ route('transactions.index') }}" class="px-4 py-2 rounded-lg border">Reset</a>
                    </div>
                </form>

                <div>
                    <div class="mb-4">
                        <div class="w-full text-center px-4 py-3 rounded-lg bg-gray-100 border text-gray-800 font-medium">Laporan Penjualan</div>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div class="border rounded-xl p-5">
                            <div class="text-sm text-gray-500 mb-1">Total Penjualan</div>
                            <div class="text-2xl font-bold text-gray-800">Rp {{ number_format($totalSales, 0, ',', '.') }}</div>
                        </div>
                        <div class="border rounded-xl p-5">
                            <div class="text-sm text-gray-500 mb-1">Total Pembelian</div>
                            <div class="text-2xl font-bold text-gray-800">Rp {{ number_format($totalPurchases, 0, ',', '.') }}</div>
                        </div>
                        <div class="border rounded-xl p-5">
                            <div class="text-sm text-gray-500 mb-1">Laba Kotor</div>
                            <div class="text-2xl font-bold {{ $grossProfit >= 0 ? 'text-green-600' : 'text-red-600' }}">
                                Rp {{ number_format($grossProfit, 0, ',', '.') }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Riwayat -->
            <div class="bg-white rounded-xl shadow-lg overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h2 class="font-semibold text-gray-800">Riwayat Transaksi ({{ $transactions->total() }})</h2>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-gray-50 border-b border-gray-200">
                            <tr>
                                <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">ID Transaksi</th>
                                <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Tanggal</th>
                                <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Tipe</th>
                                <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Produk</th>
                                <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Jumlah</th>
                                <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Harga</th>
                                <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Total</th>
                                <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Catatan</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @forelse($transactions as $trx)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-6 py-3 text-sm text-gray-700 font-mono">{{ $trx->code }}</td>
                                    <td class="px-6 py-3 text-sm text-gray-700">{{ $trx->date->format('d F Y') }}</td>
                                    <td class="px-6 py-3 text-sm">
                                        @if($trx->type === 'in')
                                            <span class="px-2 py-1 rounded text-xs bg-green-100 text-green-700 border border-green-200">Masuk</span>
                                        @else
                                            <span class="px-2 py-1 rounded text-xs bg-gray-100 text-gray-700 border border-gray-200">Keluar</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-3 text-sm text-gray-700">
                                        {{ $trx->product->name }}
                                        <div class="text-xs text-gray-500">P{{ str_pad($trx->product_id, 3, '0', STR_PAD_LEFT) }}</div>
                                    </td>
                                    <td class="px-6 py-3 text-sm text-gray-700">{{ $trx->quantity }}</td>
                                    <td class="px-6 py-3 text-sm text-gray-700">Rp {{ number_format($trx->price, 0, ',', '.') }}</td>
                                    <td class="px-6 py-3 text-sm text-gray-900 font-semibold">Rp {{ number_format($trx->total, 0, ',', '.') }}</td>
                                    <td class="px-6 py-3 text-sm text-gray-700">{{ $trx->note }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="px-6 py-12 text-center text-gray-500">Belum ada transaksi</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                @if($transactions->hasPages())
                    <div class="px-6 py-4 border-t border-gray-200">{{ $transactions->links() }}</div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
