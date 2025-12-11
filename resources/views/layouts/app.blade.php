<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard Warung Pakpahan')</title>
    <link rel="icon" href="/favicon.ico">
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        .sidebar-gradient {
            background-color: #001F3F;
        }
    </style>
</head>
<body style="background-color: #E5EAF5;">
    <div class="flex h-screen">
        @auth
        <!-- Sidebar -->
        <aside class="w-64 sidebar-gradient text-white">
            <div class="p-6">
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 rounded-full border-2 border-[#A1C3E5] p-0.5">
                        <div class="w-full h-full rounded-full bg-white flex items-center justify-center">
                            <svg class="w-6 h-6 text-[#A1C3E5]" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"></path>
                            </svg>
                        </div>
                    </div>
                    <h1 class="text-2xl font-bold text-[#A1C3E5]">WARUNG PAKPAHAN</h1>
                </div>
            </div>
            <nav class="mt-6">
                <a href="{{ route('dashboard') }}" class="flex items-center px-6 py-3 hover:bg-white/10 {{ request()->routeIs('dashboard') ? 'bg-white/20' : '' }}">
                    <span class="ml-3">Dashboard</span>
                </a>
                <a href="{{ route('notifications.index') }}" class="flex items-center px-6 py-3 hover:bg-white/10 {{ request()->routeIs('notifications.*') ? 'bg-white/20' : '' }}">
                    <span class="ml-3">Notifikasi</span>
                </a>
                <div class="mt-4">
                    <p class="px-6 text-xs font-semibold uppercase tracking-wider text-white/60">Stok Produk</p>
                    <a href="{{ route('products.category', 'makanan') }}" class="flex items-center px-6 py-3 hover:bg-white/10 {{ request()->segment(3) == 'makanan' ? 'bg-white/20' : '' }}">
                        <span class="ml-3">Makanan</span>
                    </a>
                    <a href="{{ route('products.category', 'minuman') }}" class="flex items-center px-6 py-3 hover:bg-white/10 {{ request()->segment(3) == 'minuman' ? 'bg-white/20' : '' }}">
                        <span class="ml-3">Minuman</span>
                    </a>
                    <a href="{{ route('products.category', 'sembako') }}" class="flex items-center px-6 py-3 hover:bg-white/10 {{ request()->segment(3) == 'sembako' ? 'bg-white/20' : '' }}">
                        <span class="ml-3">Sembako</span>
                    </a>
                </div>
                <a href="{{ route('products.create') }}" class="flex items-center px-6 py-3 mt-4 hover:bg-white/10 {{ request()->routeIs('products.create') ? 'bg-white/20' : '' }}">
                    <span class="ml-3">Tambah Produk</span>
                </a>
            </nav>
            <div class="absolute bottom-0 w-64 p-6">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full bg-white/20 hover:bg-white/30 text-white px-4 py-2 rounded">
                        Logout
                    </button>
                </form>
            </div>
        </aside>
        @endauth

        <!-- Main Content -->
        <main class="flex-1 overflow-y-auto p-6" style="background-color: #E5EAF5;">
            @yield('content')
        </main>
    </div>
</body>
</html>
