<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Warung Pakpahan')</title>
    <link rel="icon" href="/favicon.ico?v=1" type="image/x-icon">
    <link rel="shortcut icon" href="/favicon.ico?v=1" type="image/x-icon">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Mochiy+Pop+P+One&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        .gradient-bg {
            background: linear-gradient(135deg, #a5f3fc 0%, #e9d5ff 50%, #fecdd3 100%);
        }
        .warung-text {
            font-family: 'Mochiy Pop P One', sans-serif;
            color: #A0D2EA;
            -webkit-text-stroke: 1.5px #494D60;
            text-stroke: 1.5px #494D60;
            letter-spacing: 2px;
            text-shadow: 
                0 0 2px #A0D2EA,
                0 0 4px #A0D2EA,
                3px 3px 0px #2a2e3d,
                4px 4px 0px #1a1d28;
            font-weight: 900;
        }
    </style>
</head>
<body style="background-color: #E5EAF5;">
    <!-- Header -->
    <header class="bg-white shadow-sm border-b-4 border-[#A1C3E5]">
        <div class="flex items-center justify-between px-6 py-4">
            <h1 class="text-2xl font-semibold text-gray-800">WIBI of Warung Pakpahan</h1>
            
            <div class="flex items-center gap-3">
                <div class="text-right">
                    <span class="text-gray-700 font-medium block">{{ auth()->user()->name }}</span>
                    <span class="text-xs text-gray-500">{{ ucfirst(auth()->user()->role) }}</span>
                </div>
                <div class="w-10 h-10 rounded-full bg-[#A1C3E5] flex items-center justify-center text-white font-bold">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>
                <form method="POST" action="{{ route('logout') }}" class="ml-2">
                    @csrf
                    <button type="submit" class="text-gray-600 hover:text-gray-800 text-sm">
                        Logout
                    </button>
                </form>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main>
        @yield('content')
    </main>
</body>
</html>
