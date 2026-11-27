<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'OPTIFY — Admin Backoffice Console')</title>
    <meta name="robots" content="noindex, nofollow">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Syne:wght@700;800;900&display=swap" rel="stylesheet">

    <!-- Vite Styles & Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
        .font-display {
            font-family: 'Syne', sans-serif;
            letter-spacing: -0.02em;
        }
    </style>
</head>
<body class="bg-[#0b0d11] text-slate-100 antialiased selection:bg-amber-400 selection:text-black min-h-screen flex flex-col justify-between">

    <!-- Dedicated Admin Top Navigation Header -->
    <header class="sticky top-0 z-50 backdrop-blur-md bg-[#0e1014]/90 border-b border-white/10 transition-all duration-300" id="adminNavbar">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-6">

            <!-- Brand Logo -->
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2 shrink-0 group">
                <span class="font-display text-xl font-black tracking-widest text-white group-hover:text-amber-400 transition-colors">OPTIFY</span>
                <span class="w-1.5 h-1.5 rounded-full bg-amber-400"></span>
            </a>

            <!-- Admin Feature Navigation — clean uppercase, no icons, space-x-8 -->
            <nav class="hidden md:flex items-center space-x-8 text-[11px] font-bold tracking-widest uppercase text-neutral-300">
                <a href="#section-kpi" class="hover:text-white transition-colors text-amber-400">
                    Ringkasan
                </a>
                <a href="#section-products" class="hover:text-white transition-colors">
                    Produk &amp; Stok
                </a>
                <a href="#section-customers" class="hover:text-white transition-colors">
                    Data Customer
                </a>
                <a href="#section-orders" class="hover:text-white transition-colors">
                    Kelola Pesanan
                </a>
                <a href="#section-payments" class="hover:text-white transition-colors">
                    Verifikasi Bayar
                </a>
            </nav>

            <!-- Right: Profile chip + Add button + Logout -->
            <div class="hidden md:flex items-center gap-3 shrink-0">
                <!-- Admin name pill -->
                <div class="flex items-center gap-2 px-3 py-1.5 rounded-full bg-white/5 border border-white/10 text-[11px]">
                    <span class="text-neutral-300 font-semibold">{{ Auth::user()->name }}</span>
                    <span class="px-2 py-0.5 rounded-full bg-amber-400/20 text-amber-300 font-bold text-[9px] uppercase tracking-widest">ADMIN</span>
                </div>

                <!-- Add product button (single +, no double) -->
                <button type="button"
                        onclick="document.getElementById('modalAddProduct').classList.remove('hidden')"
                        class="bg-amber-400 hover:bg-amber-300 text-black font-extrabold px-4 py-2 rounded-full text-[11px] tracking-wider uppercase transition-all duration-200 hover:scale-105 shadow-md">
                    + Tambah Kacamata
                </button>

                <!-- Logout -->
                <form action="{{ route('logout') }}" method="POST" class="inline">
                    @csrf
                    <button type="submit" class="inline-flex items-center justify-center px-4 py-2 rounded-full bg-white text-black text-[11px] font-bold tracking-wider uppercase hover:bg-neutral-200 transition-all duration-200 hover:scale-105 shadow-md">
                        Logout
                    </button>
                </form>
            </div>

            <!-- Mobile Hamburger -->
            <button type="button" onclick="toggleAdminMenu()" class="md:hidden p-2 text-neutral-300 hover:text-white focus:outline-none">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
            </button>
        </div>

        <!-- Mobile Menu Drawer (Admin Only) -->
        <div id="adminMobileMenu" class="hidden md:hidden border-t border-white/10 bg-[#0e1014] px-4 pt-3 pb-6 space-y-3">
            <a href="#section-kpi" class="block py-2 text-sm uppercase tracking-wider text-neutral-200 hover:text-amber-400">Ringkasan</a>
            <a href="#section-products" class="block py-2 text-sm uppercase tracking-wider text-neutral-200 hover:text-amber-400">Produk &amp; Stok</a>
            <a href="#section-customers" class="block py-2 text-sm uppercase tracking-wider text-neutral-200 hover:text-amber-400">Data Customer</a>
            <a href="#section-orders" class="block py-2 text-sm uppercase tracking-wider text-neutral-200 hover:text-amber-400">Kelola Pesanan</a>
            <a href="#section-payments" class="block py-2 text-sm uppercase tracking-wider text-neutral-200 hover:text-amber-400">Verifikasi Bayar</a>
            <div class="pt-3 border-t border-white/10 flex gap-2">
                <button type="button"
                        onclick="document.getElementById('modalAddProduct').classList.remove('hidden')"
                        class="flex-1 py-2.5 rounded-full bg-amber-400 text-black font-extrabold text-xs uppercase tracking-wider text-center">
                    + Tambah Kacamata
                </button>
                <form action="{{ route('logout') }}" method="POST" class="flex-1">
                    @csrf
                    <button type="submit" class="w-full py-2.5 rounded-full bg-white text-black font-extrabold text-xs uppercase tracking-wider text-center hover:bg-neutral-200">
                        Logout
                    </button>
                </form>
            </div>
        </div>
    </header>

    <!-- Global Flash Notifications -->
    @if(session('success'))
        <div id="flashSuccess" class="bg-emerald-500/90 text-white py-3 px-4 text-xs font-semibold tracking-wide text-center sticky top-20 z-40 backdrop-blur-md shadow-lg flex items-center justify-center gap-2">
            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
            <span>{{ session('success') }}</span>
            <button onclick="document.getElementById('flashSuccess').remove()" class="ml-4 opacity-75 hover:opacity-100">&times;</button>
        </div>
    @endif

    @if(session('warning'))
        <div id="flashWarning" class="bg-amber-500/90 text-black py-3 px-4 text-xs font-bold tracking-wide text-center sticky top-20 z-40 backdrop-blur-md shadow-lg flex items-center justify-center gap-2">
            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
            <span>{{ session('warning') }}</span>
            <button onclick="document.getElementById('flashWarning').remove()" class="ml-4 opacity-75 hover:opacity-100">&times;</button>
        </div>
    @endif

    @if(session('error'))
        <div id="flashError" class="bg-red-500/90 text-white py-3 px-4 text-xs font-semibold tracking-wide text-center sticky top-20 z-40 backdrop-blur-md shadow-lg flex items-center justify-center gap-2">
            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            <span>{{ session('error') }}</span>
            <button onclick="document.getElementById('flashError').remove()" class="ml-4 opacity-75 hover:opacity-100">&times;</button>
        </div>
    @endif

    <!-- Main Content -->
    <main class="flex-grow">
        @yield('content')
    </main>

    <!-- Dedicated Admin Footer (No Customer Links) -->
    <footer class="bg-black border-t border-purple-500/20 text-neutral-500 py-8 mt-auto text-xs">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col md:flex-row items-center justify-between gap-4">
            <div class="flex items-center gap-2">
                <span class="font-display font-black tracking-widest text-white">OPTIFY</span>
                <span class="text-neutral-600">•</span>
                <span class="text-purple-400 font-semibold uppercase tracking-wider text-[11px]">Enterprise Backoffice Console</span>
                <span class="text-neutral-600">•</span>
                <span class="font-mono text-[10px] text-neutral-400">PostgreSQL (optify_db)</span>
            </div>

            <div class="flex items-center gap-6 text-[11px] font-semibold text-neutral-400">
                <a href="#section-kpi" class="hover:text-amber-400 transition-colors">Ringkasan</a>
                <a href="#section-products" class="hover:text-amber-400 transition-colors">Produk & Stok</a>
                <a href="#section-customers" class="hover:text-amber-400 transition-colors">Data Customer</a>
                <a href="#section-orders" class="hover:text-amber-400 transition-colors">Kelola Pesanan</a>
                <a href="#section-payments" class="hover:text-amber-400 transition-colors">Verifikasi Bayar</a>
            </div>

            <div class="text-[10px] text-neutral-500">
                &copy; {{ date('Y') }} OPTIFY Internal Management. Administrator Access Only.
            </div>
        </div>
    </footer>

    <script>
        function toggleAdminMenu() {
            const menu = document.getElementById('adminMobileMenu');
            menu.classList.toggle('hidden');
        }
    </script>
</body>
</html>
