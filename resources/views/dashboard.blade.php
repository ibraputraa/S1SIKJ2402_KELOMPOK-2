@extends('layouts.main')

@section('title', 'Dashboard')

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
            <a href="{{ route('transactions.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg text-white hover:bg-white/10 {{ request()->routeIs('transactions.*') ? 'bg-white/20' : '' }}">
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
    <div class="flex-1 p-4 overflow-hidden" style="background-color: #E5EAF5;">
        <div class="max-w-7xl mx-auto h-[calc(100vh-80px)] flex flex-col">

        <!-- Notifikasi Stok Kosong -->
        @if(isset($outOfStockCount) && $outOfStockCount > 0)
        <div class="bg-red-50 border-l-4 border-red-500 p-4 mb-4 rounded-r">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <svg class="h-5 w-5 text-red-500" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
                    </svg>
                </div>
                <div class="ml-3">
                    <p class="text-sm text-red-700">
                        Ada <span class="font-bold">{{ $outOfStockCount }} produk</span> yang stoknya kosong.
                        <a href="{{ route('products.index') }}?filter=out_of_stock" class="font-medium underline text-red-700 hover:text-red-600">Lihat daftar</a>
                    </p>
                </div>
            </div>
        </div>
        @endif

        <!-- Statistics Cards -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
            <!-- Total Produk -->
            <div class="bg-white rounded-2xl shadow-md p-6 border-2 border-[#A1C3E5]">
                <div class="flex items-center gap-4">
                    <svg class="w-12 h-12 text-gray-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path>
                    </svg>
                    <div>
                        <h3 class="text-3xl font-bold text-gray-800">{{ $totalProducts }}</h3>
                        <p class="text-gray-600 text-sm mt-1">Total Produk</p>
                    </div>
                </div>
            </div>

            <!-- Stok Tersedia -->
            <div class="bg-white rounded-2xl shadow-md p-6 border-2 border-[#A1C3E5]">
                <div class="flex items-center gap-4">
                    <svg class="w-12 h-12 text-gray-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
                    </svg>
                    <div>
                        <h3 class="text-3xl font-bold text-gray-800">{{ $availableStockCount }}</h3>
                        <p class="text-gray-600 text-sm mt-1">Stok Tersedia</p>
                    </div>
                </div>
            </div>

            <!-- Stok Habis -->
            <div class="bg-white rounded-2xl shadow-md p-6 border-2 border-[#A1C3E5]">
                <div class="flex items-center gap-4">
                    <svg class="w-12 h-12 text-gray-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 17h8m0 0V9m0 8l-8-8-4 4-6-6"></path>
                    </svg>
                    <div>
                        <h3 class="text-3xl font-bold text-gray-800">{{ $outOfStockCount }}</h3>
                        <p class="text-gray-600 text-sm mt-1">Stok Habis</p>
                    </div>
                </div>
            </div>
        </div>


        <div class="grid grid-cols-1 lg:grid-cols-2 gap-3 flex-1 min-h-0">
            <!-- Chart: Kenaikan dan Penurunan Pelapasan -->
            <div class="bg-white rounded-xl shadow-lg p-4 flex flex-col h-full">
                <h2 class="text-sm font-bold text-gray-800 mb-2">Kenaikan dan Penurunan Pelanggan</h2>
                <div class="flex-1 relative">
                    <canvas id="salesChart" class="absolute inset-0 w-full h-full"></canvas>
                </div>
            </div>

            <!-- Chart: 10 Produk Terlaris -->
            <div class="bg-white rounded-xl shadow-lg p-4 flex flex-col h-full">
                <h2 class="text-sm font-bold text-gray-800 mb-2">10 Produk Terlaris Berdasarkan Penjualan</h2>
                <div class="flex-1 relative">
                    <canvas id="topProductsChart" class="absolute inset-0 w-full h-full"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // Kenaikan dan Penurunan Pelapasan Chart
    const salesCtx = document.getElementById('salesChart').getContext('2d');
    
    new Chart(salesCtx, {
        type: 'bar',
        data: {
            labels: ['Jan', 'Feb', 'Mar', 'April', 'Mei', 'Jun'],
            datasets: [{
                label: 'Penjualan',
                data: [350, 450, 420, 520, 680, 550],
                backgroundColor: 'rgba(161, 195, 229, 0.8)',
                borderColor: 'rgba(161, 195, 229, 1)',
                borderWidth: 2,
                borderRadius: 8
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    max: 1000,
                    ticks: {
                        stepSize: 200,
                        font: {
                            size: 11
                        }
                    },
                    grid: {
                        color: 'rgba(0, 0, 0, 0.05)'
                    }
                },
                x: {
                    ticks: {
                        font: {
                            size: 11
                        }
                    },
                    grid: {
                        display: false
                    }
                }
            }
        }
    });

    // 10 Produk Terlaris Chart
    const topProductsCtx = document.getElementById('topProductsChart').getContext('2d');
    const products = @json($products ?? collect([]));
    
    new Chart(topProductsCtx, {
        type: 'bar',
        data: {
            labels: ['Biskuit', 'Indomie', 'Chitro', 'Milos', 'Roti', 'Air Mineral', 'Waffer', 'Susu', 'Ramen', 'Garam'],
            datasets: [{
                label: 'Penjualan',
                data: [378, 340, 317, 305, 197, 88, 74, 65, 61, 25],
                backgroundColor: 'rgba(161, 195, 229, 0.8)',
                borderColor: 'rgba(161, 195, 229, 1)',
                borderWidth: 0,
                borderRadius: 8
            }]
        },
        options: {
            indexAxis: 'y',
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                }
            },
            scales: {
                x: {
                    beginAtZero: true,
                    ticks: {
                        font: {
                            size: 10
                        }
                    },
                    grid: {
                        color: 'rgba(0, 0, 0, 0.05)'
                    }
                },
                y: {
                    ticks: {
                        font: {
                            size: 10
                        }
                    },
                    grid: {
                        display: false
                    }
                }
            }
        }
    });
</script>
@endsection
