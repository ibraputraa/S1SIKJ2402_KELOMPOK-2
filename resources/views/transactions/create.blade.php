@extends('layouts.main')

@section('title', 'Tambah Transaksi')

@section('content')
<div class="flex min-h-screen">
    <!-- Sidebar -->
    <aside class="w-48 p-4" style="background-color: #001F3F;">
        <nav class="space-y-2">
            <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg text-white hover:bg-white/10 {{ request()->routeIs('dashboard') ? 'bg-white/20' : '' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                <span class="font-medium">Dashboard</span>
            </a>
            <a href="{{ route('products.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg text-white hover:bg-white/10 {{ request()->routeIs('products.*') ? 'bg-white/20' : '' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                <span class="font-medium">Stok Produk</span>
            </a>
            <a href="{{ route('transactions.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg text-white hover:bg-white/10 {{ request()->routeIs('transactions.*') ? 'bg-white/20' : '' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.25 7.5H3.75m0 0l3 3m-3-3l3-3m16.5 9H3.75m16.5 0l-3 3m3-3l-3-3" /></svg>
                <span class="font-medium">Transaksi</span>
            </a>
            <a href="{{ route('notifications.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg text-white hover:bg-white/10 {{ request()->routeIs('notifications.*') ? 'bg-white/20' : '' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path></svg>
                <span class="font-medium">Notifikasi</span>
            </a>
        </nav>
    </aside>

    <!-- Main Content -->
    <div class="flex-1 p-8" style="background-color: #E5EAF5;">
        <div class="max-w-4xl mx-auto">
            <div class="bg-white rounded-xl shadow-lg">
                <div class="px-6 py-4 border-b border-gray-200 rounded-t-xl">
                    <h1 class="text-2xl font-bold text-gray-800 text-center">Tambah Transaksi</h1>
                </div>
                <div class="p-6">
                <form method="POST" action="{{ route('transactions.store') }}" class="space-y-4">
                    @csrf

                    <!-- Tipe Transaksi -->
                    <div>
                        <label class="block text-sm text-gray-700 mb-2">Tipe Transaksi</label>
                        <div class="inline-flex bg-gray-100 rounded-full p-1">
                            <input type="radio" id="type_in" name="type" value="in" class="hidden" checked>
                            <label for="type_in" id="label_in" class="px-5 py-2 rounded-full cursor-pointer text-sm font-medium bg-white shadow border">Barang Masuk</label>

                            <input type="radio" id="type_out" name="type" value="out" class="hidden">
                            <label for="type_out" id="label_out" class="px-5 py-2 rounded-full cursor-pointer text-sm font-medium text-gray-700">Barang Keluar</label>
                        </div>
                    </div>

                    <!-- Produk -->
                    <div>
                        <label class="block text-sm text-gray-700 mb-1">Produk *</label>
                        <!-- Input teks untuk nama produk (untuk semua tipe) -->
                        <input type="text" id="product_text" name="product_name" placeholder="Ketik nama produk" class="w-full px-3 py-2 border rounded-lg">

                        <!-- Dropdown tersembunyi untuk mapping ke product_id -->
                        <select name="product_id" id="product_select" class="w-full px-3 py-2 border rounded-lg hidden">
                            <option value="" disabled selected>Pilih produk</option>
                            @foreach($products as $p)
                                <option value="{{ $p->id }}">{{ $p->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Jumlah -->
                    <div>
                        <label class="block text-sm text-gray-700 mb-1">Jumlah *</label>
                        <input type="number" name="quantity" min="1" value="1" class="w-full px-3 py-2 border rounded-lg" required>
                    </div>

                    <!-- Harga per Unit -->
                    <div>
                        <label id="price_label" class="block text-sm text-gray-700 mb-1">Harga Beli per Unit (Rp) *</label>
                        <input type="number" name="price" min="0" value="0" class="w-full px-3 py-2 border rounded-lg" required>
                    </div>

                    <!-- Tanggal (opsional) -->
                    <div>
                        <label class="block text-sm text-gray-700 mb-1">Tanggal</label>
                        <input type="date" name="date" value="{{ now()->toDateString() }}" class="w-full px-3 py-2 border rounded-lg">
                    </div>

                    <!-- Catatan -->
                    <div>
                        <label class="block text-sm text-gray-700 mb-1">Catatan</label>
                        <input type="text" name="note" placeholder="Keterangan tambahan (opsional)" class="w-full px-3 py-2 border rounded-lg">
                    </div>

                    <div class="pt-4 flex justify-end">
                        <button type="submit" class="bg-gray-700 hover:bg-gray-800 text-white px-6 py-2 rounded-lg">Simpan</button>
                    </div>
                </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    const inRadio = document.getElementById('type_in');
    const outRadio = document.getElementById('type_out');
    const labelIn = document.getElementById('label_in');
    const labelOut = document.getElementById('label_out');
    const priceLabel = document.getElementById('price_label');
    const productText = document.getElementById('product_text');
    const productSelect = document.getElementById('product_select');

    function syncTypeUI() {
        if (inRadio.checked) {
            labelIn.classList.add('bg-white','shadow','border');
            labelOut.classList.remove('bg-white','shadow','border');
            priceLabel.textContent = 'Harga Beli per Unit (Rp) *';
        } else {
            labelOut.classList.add('bg-white','shadow','border');
            labelIn.classList.remove('bg-white','shadow','border');
            priceLabel.textContent = 'Harga Jual per Unit (Rp) *';
        }
    }

    inRadio.addEventListener('change', syncTypeUI);
    outRadio.addEventListener('change', syncTypeUI);
    syncTypeUI();

    // Saat submit: mapping nama produk ke option untuk menghasilkan product_id yang valid
    document.querySelector('form').addEventListener('submit', function(e) {
        const name = (productText.value || '').trim().toLowerCase();
        if (!name) {
            e.preventDefault();
            alert('Nama produk wajib diisi.');
            return;
        }
        const options = Array.from(productSelect.options).slice(1); // skip placeholder
        const match = options.find(opt => opt.text.trim().toLowerCase() === name);
        if (match) {
            // set value ke select tersembunyi agar controller menerima product_id
            productSelect.value = match.value;
        } else {
            e.preventDefault();
            alert('Produk tidak ditemukan. Silakan ketik nama yang sesuai dengan produk yang ada.');
            return;
        }
    });
</script>
@endsection
