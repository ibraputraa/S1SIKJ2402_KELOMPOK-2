<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Warung Pakpahan</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        .login-card {
            background-color: white;
            border-radius: 1rem;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
        }
    </style>
</head>
<body class="min-h-screen" style="background-color: #E5EAF5;">
    <div class="w-full h-screen grid grid-cols-1 md:grid-cols-2">
        <!-- Left Info Panel -->
        <div class="hidden md:flex relative overflow-hidden flex-col justify-center items-center h-full text-white"
             style="background-color: #78B4E5;">
            <!-- Decorative shapes -->
            <div class="absolute inset-0 pointer-events-none">
                <div class="absolute -top-20 -left-20 w-72 h-72 bg-white/25 rounded-full blur-sm"></div>
                <div class="absolute top-24 right-10 w-44 h-44 bg-white/20 rounded-full blur-[1px]"></div>
                <div class="absolute bottom-24 left-24 w-28 h-28 bg-white/15 rounded-xl rotate-12"></div>
                <div class="absolute bottom-10 right-24 w-16 h-16 bg-white/10 rounded-lg rotate-6"></div>
            </div>
            <div class="text-center px-8 relative">
                <h2 class="text-5xl md:text-6xl font-extrabold tracking-tight">Warung Pakpahan</h2>
                <p class="text-xl md:text-2xl opacity-95 mt-3">Warehouse in Business Inventory</p>
                <p class="text-base opacity-90 mt-8">Sistem Manajemen Stok Modern</p>
                <p class="text-base opacity-90">Mudah, Cepat, dan Terpercaya</p>
            </div>
        </div>

        <!-- Right Login Column -->
        <div class="h-full flex items-center justify-center px-6 md:px-10">
            <div class="bg-white rounded-2xl shadow-2xl p-8 md:p-10 w-full max-w-md md:max-w-lg">
                <h1 class="text-2xl font-extrabold text-gray-900 text-center">Selamat Datang</h1>
                <p class="text-sm text-gray-600 mt-1 text-center">Silakan masuk ke akun Anda</p>

                @if ($errors->any())
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4 mt-6">
                        @foreach ($errors->all() as $error)
                            <p>{{ $error }}</p>
                        @endforeach
                    </div>
                @endif

                <form method="POST" action="{{ route('login') }}" class="mt-6">
                    @csrf
                    
                    <div class="mb-4">
                        <label for="email" class="block text-gray-700 text-sm font-medium mb-2">Email atau Username</label>
                        <input type="email" name="email" id="email" value="{{ old('email') }}" required
                            class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:outline-none focus:ring-2 focus:ring-[#78B4E5]">
                    </div>

                    <div class="mb-4">
                        <label for="password" class="block text-gray-700 text-sm font-medium mb-2">Password</label>
                        <input type="password" name="password" id="password" required
                            class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:outline-none focus:ring-2 focus:ring-[#78B4E5]">
                    </div>

                    <div class="flex items-center justify-between mb-6">
                        <label class="inline-flex items-center text-sm text-gray-600">
                            <input type="checkbox" name="remember" class="h-4 w-4 text-[#78B4E5] border-gray-300 rounded">
                            <span class="ml-2">Ingat saya</span>
                        </label>
                        @if (Route::has('password.request'))
                            <a href="{{ route('password.request') }}" class="text-sm font-medium" style="color: #78B4E5;">Lupa Password?</a>
                        @endif
                    </div>

                    <button type="submit" class="w-full text-white py-3 px-4 rounded-lg font-semibold transition duration-200"
                            style="background-color: #78B4E5;">
                        Masuk
                    </button>
                </form>

                <p class="text-center text-gray-600 mt-6 text-sm">
                    Belum punya akun?
                    <a href="{{ route('register') }}" class="font-medium" style="color: #78B4E5;">Daftar</a>
                </p>
            </div>
        </div>
    </div>
</body>
</html>
