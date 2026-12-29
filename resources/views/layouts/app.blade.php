<!DOCTYPE html>
<html lang="id" class="h-full bg-slate-50">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Selomukti Digital Printing') — BUMDes Selokaton</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        brand: { DEFAULT: '#0F2942', dark: '#133854' },
                        accent: { DEFAULT: '#009688', dark: '#008080' },
                    }
                }
            }
        }
    </script>
    <style>
        body { font-family: 'Inter', system-ui, -apple-system, sans-serif; }
    </style>
</head>
<body class="h-full font-sans antialiased text-slate-800 flex flex-col">
    <!-- Top Navigation / Header -->
    <header class="bg-[#0F2942] text-white shadow-md sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
            <div class="flex items-center space-x-3">
                <div class="bg-[#009688] text-white font-black px-3 py-1.5 rounded-lg text-lg tracking-wider shadow">
                    SM
                </div>
                <div>
                    <h1 class="font-bold text-base sm:text-lg tracking-wide">Selomukti Digital Printing</h1>
                    <p class="text-xs text-teal-200">BUMDes Selokaton · Setiap pesanan, terpantau.</p>
                </div>
            </div>
            <nav class="hidden md:flex items-center space-x-1">
                <a href="{{ route('orders.index') }}" class="px-3 py-2 rounded-lg text-sm font-medium transition {{ request()->routeIs('orders.index') ? 'bg-teal-700 text-white' : 'text-slate-200 hover:bg-slate-800' }}">
                    📋 Daftar Pesanan
                </a>
                <a href="{{ route('orders.production') }}" class="px-3 py-2 rounded-lg text-sm font-medium transition {{ request()->routeIs('orders.production') ? 'bg-teal-700 text-white' : 'text-slate-200 hover:bg-slate-800' }}">
                    ⚡ Pemantauan Produksi
                </a>
                <a href="{{ route('orders.create') }}" class="ml-2 bg-[#009688] hover:bg-teal-600 text-white px-4 py-2 rounded-lg text-sm font-semibold shadow transition flex items-center space-x-1.5">
                    <span>+ Tambah Pesanan</span>
                </a>
            </nav>
            <div class="md:hidden flex items-center">
                <a href="{{ route('orders.create') }}" class="bg-[#009688] text-white px-3 py-1.5 rounded-lg text-xs font-semibold mr-2">
                    + Pesanan
                </a>
            </div>
        </div>
        <div class="md:hidden bg-[#133854] px-4 py-2 flex space-x-4 text-xs font-medium border-t border-slate-700">
            <a href="{{ route('orders.index') }}" class="{{ request()->routeIs('orders.index') ? 'text-teal-300 font-bold underline' : 'text-slate-300' }}">Daftar Pesanan</a>
            <a href="{{ route('orders.production') }}" class="{{ request()->routeIs('orders.production') ? 'text-teal-300 font-bold underline' : 'text-slate-300' }}">Pemantauan Produksi</a>
        </div>
    </header>

    <main class="flex-1 max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-8">
        @if(session('success'))
            <div class="mb-6 bg-emerald-50 border-l-4 border-emerald-500 p-4 rounded-r-lg shadow-sm flex items-center justify-between">
                <div class="flex items-center space-x-3">
                    <span class="text-emerald-600 text-xl">✅</span>
                    <p class="text-sm font-medium text-emerald-800">{{ session('success') }}</p>
                </div>
                <button onclick="this.parentElement.remove()" class="text-emerald-500 hover:text-emerald-700 font-bold">×</button>
            </div>
        @endif
        @yield('content')
    </main>

    <footer class="bg-white border-t border-slate-200 py-4 mt-auto">
        <div class="max-w-7xl mx-auto px-4 text-center text-xs text-slate-500">
            &copy; {{ date('Y') }} BUMDes Selokaton — Unit Usaha Selomukti Digital Printing & Foto Copy. All rights reserved.
        </div>
    </footer>
</body>
</html>
