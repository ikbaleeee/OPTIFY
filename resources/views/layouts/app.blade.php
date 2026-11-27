<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'OPTIFY — Visionary AI & Optical Eyewear')</title>
    <meta name="description" content="Optify - Kacamata pintar & optik presisi generasi baru untuk gaya hidup modern. Material titanium ultra-ringan 14 gram dan perlindungan UV400 BlueCut.">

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
<body class="bg-[#0e1014] text-slate-100 antialiased selection:bg-amber-400 selection:text-black min-h-screen flex flex-col justify-between">

    <!-- Navigation Header -->
    <header class="sticky top-0 z-50 backdrop-blur-md bg-[#0e1014]/90 border-b border-white/10 transition-all duration-300" id="mainNavbar">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-20 flex items-center justify-between">
            <!-- Brand Logo -->
            <a href="{{ Auth::check() && Auth::user()->isAdmin() ? route('admin.dashboard') : route('home') }}" class="flex items-center gap-2 group">
                <span class="font-display text-2xl font-black tracking-widest text-white group-hover:text-amber-400 transition-colors">
                    OPTIFY
                </span>
                <span class="w-1.5 h-1.5 rounded-full bg-amber-400"></span>
            </a>

            <!-- Desktop Nav Links -->
            @if(Auth::check() && Auth::user()->isAdmin())
                <nav class="hidden md:flex items-center space-x-8 text-xs font-semibold tracking-widest uppercase text-neutral-300">
                    <a href="{{ route('admin.dashboard') }}#section-kpi" class="hover:text-white transition-colors text-amber-400 font-bold">
                        Ringkasan
                    </a>
                    <a href="{{ route('admin.dashboard') }}#section-products" class="hover:text-white transition-colors">
                        Produk & Stok
                    </a>
                    <a href="{{ route('admin.dashboard') }}#section-customers" class="hover:text-white transition-colors">
                        Data Customer
                    </a>
                    <a href="{{ route('admin.dashboard') }}#section-orders" class="hover:text-white transition-colors">
                        Kelola Pesanan
                    </a>
                    <a href="{{ route('admin.dashboard') }}#section-payments" class="hover:text-white transition-colors">
                        Verifikasi Bayar
                    </a>
                </nav>
            @else
                <nav class="hidden md:flex items-center space-x-8 text-xs font-semibold tracking-widest uppercase text-neutral-300">
                    <a href="{{ route('home') }}" class="hover:text-white transition-colors {{ request()->routeIs('home') ? 'text-amber-400 font-bold' : '' }}">
                        Beranda
                    </a>
                    <a href="{{ route('products.index') }}" class="hover:text-white transition-colors {{ request()->routeIs('products.*') ? 'text-amber-400 font-bold' : '' }}">
                        Koleksi Kacamata
                    </a>
                    <a href="{{ route('technology') }}" class="hover:text-white transition-colors {{ request()->routeIs('technology') ? 'text-amber-400 font-bold' : '' }}">
                        Teknologi
                    </a>
                    <a href="{{ route('about') }}" class="hover:text-white transition-colors {{ request()->routeIs('about') ? 'text-amber-400 font-bold' : '' }}">
                        Tentang Kami
                    </a>
                </nav>
            @endif

            <!-- Actions Right -->
            <div class="flex items-center space-x-4">
                @if(!Auth::check() || !Auth::user()->isAdmin())
                    <!-- Search Button -->
                    <a href="{{ route('products.index') }}" title="Cari produk" class="p-2 text-neutral-400 hover:text-white transition-colors hidden sm:inline-block">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                    </a>
                @endif

                @php
                    $cartCount = array_sum(array_column(session('cart', []), 'jumlah'));
                @endphp

                @if(Auth::check() && Auth::user()->isAdmin())
                    <a href="{{ route('admin.dashboard') }}" class="px-5 py-2.5 rounded-full bg-amber-400 hover:bg-amber-300 text-black font-extrabold text-xs uppercase tracking-wider transition-all shadow-md">
                        + Tambah Kacamata
                    </a>
                    <form action="{{ route('logout') }}" method="POST" class="inline">
                        @csrf
                        <button type="submit" class="hidden sm:inline-flex items-center justify-center px-5 py-2.5 rounded-full bg-white text-black text-xs font-bold tracking-wider uppercase hover:bg-neutral-200 transition-all shadow-md">
                            Logout
                        </button>
                    </form>
                @else
                    <!-- Cart Button with Real Item Count (Customers & Guests) -->
                    <a href="{{ route('cart.index') }}" class="relative p-2 text-neutral-300 hover:text-white transition-colors" title="Keranjang Belanja">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                        </svg>
                        @if($cartCount > 0)
                            <span class="absolute -top-1 -right-1 bg-amber-400 text-black font-extrabold text-[10px] w-4 h-4 rounded-full flex items-center justify-center shadow-lg animate-pulse">
                                {{ $cartCount }}
                            </span>
                        @endif
                    </a>
                @endif

                <!-- Auth Navigation & User Dropdown -->
                @guest
                    <div class="hidden sm:flex items-center space-x-3 text-xs font-semibold uppercase tracking-wider">
                        <a href="{{ route('login') }}" class="text-neutral-300 hover:text-white px-3 py-2 rounded-full hover:bg-white/5 transition-all">
                            Masuk
                        </a>
                        <a href="{{ route('register') }}" class="bg-amber-400 hover:bg-amber-300 text-black font-extrabold px-4 py-2 rounded-full transition-all">
                            Daftar
                        </a>
                    </div>
                @else
                    <div class="relative group">
                        <button type="button" class="flex items-center gap-2 p-1.5 pl-3 rounded-full bg-white/5 hover:bg-white/10 border border-white/10 transition-all text-xs font-semibold">
                            <!-- Role Badge -->
                            @if(Auth::user()->isAdmin())
                                <span class="px-2 py-0.5 rounded-full text-[9px] font-bold uppercase tracking-wider bg-purple-500/20 text-purple-300 border border-purple-500/30">
                                    Admin
                                </span>
                            @elseif(Auth::user()->isOwner())
                                <span class="px-2 py-0.5 rounded-full text-[9px] font-bold uppercase tracking-wider bg-amber-500/20 text-amber-300 border border-amber-500/30">
                                    Owner
                                </span>
                            @else
                                <span class="px-2 py-0.5 rounded-full text-[9px] font-bold uppercase tracking-wider bg-emerald-500/20 text-emerald-300 border border-emerald-500/30">
                                    Customer
                                </span>
                            @endif

                            <span class="text-white max-w-[100px] truncate hidden sm:inline">
                                {{ Auth::user()->name }}
                            </span>
                            <svg class="w-4 h-4 text-neutral-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                        </button>

                        <!-- Dropdown Menu -->
                        <div class="absolute right-0 mt-2 w-56 bg-neutral-900 border border-white/15 rounded-2xl shadow-2xl py-2 hidden group-hover:block transition-all z-50">
                            <div class="px-4 py-3 border-b border-white/10">
                                <div class="text-xs font-bold text-white truncate">{{ Auth::user()->name }}</div>
                                <div class="text-[11px] text-neutral-400 truncate">{{ Auth::user()->email }}</div>
                            </div>

                            <!-- Role-Specific Portal Links -->
                            @if(Auth::user()->isAdmin())
                                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2 px-4 py-2.5 text-xs text-amber-400 hover:bg-white/5 font-semibold">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                    Dashboard Admin
                                </a>
                            @endif

                            @if(Auth::user()->isOwner())
                                <a href="{{ route('owner.dashboard') }}" class="flex items-center gap-2 px-4 py-2.5 text-xs text-amber-400 hover:bg-white/5 font-semibold">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                                    Dashboard Owner
                                </a>
                            @endif

                            @if(Auth::user()->isCustomer())
                                <a href="{{ route('customer.orders') }}" class="flex items-center gap-2 px-4 py-2.5 text-xs text-neutral-200 hover:bg-white/5">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                                    Pesanan Saya
                                </a>
                            @endif

                            <div class="border-t border-white/10 my-1"></div>

                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="w-full text-left flex items-center gap-2 px-4 py-2 text-xs text-red-400 hover:bg-white/5">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                                    Keluar (Logout)
                                </button>
                            </form>
                        </div>
                    </div>
                @endguest

                @if(!Auth::check() || !Auth::user()->isAdmin())
                    <!-- Shop Now CTA Button -->
                    <a href="{{ route('products.index') }}" class="hidden lg:inline-flex items-center justify-center px-5 py-2.5 rounded-full bg-white text-black text-xs font-bold tracking-wider uppercase hover:bg-neutral-200 transition-all duration-200 transform hover:scale-105 shadow-lg">
                        Shop Now
                    </a>
                @endif

                <!-- Mobile Hamburger Toggle -->
                <button type="button" onclick="toggleMobileMenu()" class="md:hidden p-2 text-neutral-300 hover:text-white focus:outline-none">
                    <svg id="menuIcon" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>
            </div>
        </div>

        <!-- Mobile Menu Drawer -->
        <div id="mobileMenu" class="hidden md:hidden border-t border-white/10 bg-[#0e1014] px-4 pt-3 pb-6 space-y-3">
            @if(Auth::check() && Auth::user()->isAdmin())
                <a href="{{ route('admin.dashboard') }}#section-kpi" class="block py-2 text-sm uppercase tracking-wider text-neutral-200 hover:text-amber-400">Ringkasan KPI</a>
                <a href="{{ route('admin.dashboard') }}#section-products" class="block py-2 text-sm uppercase tracking-wider text-neutral-200 hover:text-amber-400">Produk & Stok Kacamata</a>
                <a href="{{ route('admin.dashboard') }}#section-customers" class="block py-2 text-sm uppercase tracking-wider text-neutral-200 hover:text-amber-400">Data Customer (UUID)</a>
                <a href="{{ route('admin.dashboard') }}#section-orders" class="block py-2 text-sm uppercase tracking-wider text-neutral-200 hover:text-amber-400">Kelola Pesanan Masuk</a>
                <a href="{{ route('admin.dashboard') }}#section-payments" class="block py-2 text-sm uppercase tracking-wider text-neutral-200 hover:text-amber-400">Verifikasi Pembayaran</a>
                <a href="{{ route('admin.dashboard') }}" class="block py-2 text-sm uppercase tracking-wider text-purple-400 hover:text-purple-300 font-bold">Admin Control Center</a>
            @else
                <a href="{{ route('home') }}" class="block py-2 text-sm uppercase tracking-wider text-neutral-200 hover:text-amber-400">Beranda</a>
                <a href="{{ route('products.index') }}" class="block py-2 text-sm uppercase tracking-wider text-neutral-200 hover:text-amber-400">Koleksi Kacamata</a>
                <a href="{{ route('technology') }}" class="block py-2 text-sm uppercase tracking-wider text-neutral-200 hover:text-amber-400">Teknologi</a>
                <a href="{{ route('about') }}" class="block py-2 text-sm uppercase tracking-wider text-neutral-200 hover:text-amber-400">Tentang Kami</a>
                <a href="{{ route('cart.index') }}" class="block py-2 text-sm uppercase tracking-wider text-neutral-200 hover:text-amber-400">Keranjang Belanja ({{ $cartCount }})</a>
            @endif

            @guest
                <div class="pt-3 border-t border-white/10 flex gap-2">
                    <a href="{{ route('login') }}" class="flex-1 text-center py-2.5 rounded-full bg-white/10 text-white font-bold text-xs uppercase tracking-wider">
                        Masuk
                    </a>
                    <a href="{{ route('register') }}" class="flex-1 text-center py-2.5 rounded-full bg-amber-400 text-black font-bold text-xs uppercase tracking-wider">
                        Daftar
                    </a>
                </div>
            @else
                <div class="pt-3 border-t border-white/10 space-y-2">
                    <div class="text-xs text-neutral-400">Masuk sebagai: <span class="text-white font-bold">{{ Auth::user()->name }}</span></div>
                    @if(Auth::user()->isAdmin())
                        <a href="{{ route('admin.dashboard') }}" class="block py-2 text-sm text-purple-400 font-semibold uppercase">Dashboard Admin</a>
                    @endif
                    @if(Auth::user()->isOwner())
                        <a href="{{ route('owner.dashboard') }}" class="block py-2 text-sm text-amber-400 font-semibold uppercase">Dashboard Owner</a>
                    @endif
                    @if(Auth::user()->isCustomer())
                        <a href="{{ route('customer.orders') }}" class="block py-2 text-sm text-neutral-200 hover:text-white uppercase">Pesanan Saya</a>
                    @endif
                    <form action="{{ route('logout') }}" method="POST" class="pt-2">
                        @csrf
                        <button type="submit" class="w-full text-center py-2 rounded-full bg-red-500/20 text-red-300 font-bold text-xs uppercase tracking-wider">
                            Logout
                        </button>
                    </form>
                </div>
            @endguest
        </div>
    </header>

    <!-- Global Flash Notification Toast -->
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

    @if(session('info'))
        <div id="flashInfo" class="bg-blue-500/90 text-white py-3 px-4 text-xs font-semibold tracking-wide text-center sticky top-20 z-40 backdrop-blur-md shadow-lg flex items-center justify-center gap-2">
            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            <span>{{ session('info') }}</span>
            <button onclick="document.getElementById('flashInfo').remove()" class="ml-4 opacity-75 hover:opacity-100">&times;</button>
        </div>
    @endif

    <!-- Main Page Content -->
    <main class="flex-grow">
        @yield('content')
    </main>

    @if(Auth::check() && Auth::user()->isAdmin())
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
                    <a href="{{ route('admin.dashboard') }}#section-kpi" class="hover:text-amber-400 transition-colors">Ringkasan</a>
                    <a href="{{ route('admin.dashboard') }}#section-products" class="hover:text-amber-400 transition-colors">Produk & Stok</a>
                    <a href="{{ route('admin.dashboard') }}#section-customers" class="hover:text-amber-400 transition-colors">Data Customer</a>
                    <a href="{{ route('admin.dashboard') }}#section-orders" class="hover:text-amber-400 transition-colors">Kelola Pesanan</a>
                    <a href="{{ route('admin.dashboard') }}#section-payments" class="hover:text-amber-400 transition-colors">Verifikasi Bayar</a>
                </div>

                <div class="text-[10px] text-neutral-500">
                    &copy; {{ date('Y') }} OPTIFY Internal Management. Administrator Access Only.
                </div>
            </div>
        </footer>
    @else
        <!-- Global Footer -->
        <footer class="bg-black border-t border-white/10 text-neutral-400 pt-16 pb-12 mt-auto">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 md:grid-cols-5 gap-10 pb-12 border-b border-white/10">
                    <!-- Col 1: Brand Info -->
                    <div class="md:col-span-2 space-y-4">
                        <div class="flex items-center gap-2">
                            <span class="font-display text-2xl font-black tracking-widest text-white">OPTIFY</span>
                            <span class="w-1.5 h-1.5 rounded-full bg-amber-400"></span>
                        </div>
                        <p class="text-sm text-neutral-400 leading-relaxed max-w-sm">
                            A smarter look at tomorrow. Menggabungkan estetika optik modern, material titanium ultra-ringan, dan lensa adaptif untuk kehidupan yang lebih fokus dan terlindungi.
                        </p>
                        <div class="pt-2 flex items-center space-x-4 text-xs text-neutral-500">
                            <span>Jakarta, Indonesia</span>
                            <span>•</span>
                            <span>Customer Support: 0800-1-OPTIFY</span>
                        </div>
                    </div>

                    <!-- Col 2: Navigasi -->
                    <div class="space-y-3">
                        <h4 class="text-xs font-bold tracking-widest uppercase text-white">Koleksi</h4>
                        <ul class="space-y-2 text-sm">
                            <li><a href="{{ route('home') }}" class="hover:text-white transition-colors">Beranda</a></li>
                            <li><a href="{{ route('products.index') }}" class="hover:text-white transition-colors">Semua Kacamata</a></li>
                            <li><a href="{{ route('technology') }}" class="hover:text-white transition-colors">Fitur & Teknologi</a></li>
                            <li><a href="{{ route('about') }}" class="hover:text-white transition-colors">Tentang Optify</a></li>
                        </ul>
                    </div>

                    <!-- Col 3: Portal Akun & Layanan -->
                    <div class="space-y-3">
                        <h4 class="text-xs font-bold tracking-widest uppercase text-white">Layanan Pelanggan</h4>
                        <ul class="space-y-2 text-sm">
                            @auth
                                @if(Auth::user()->isCustomer())
                                    <li><a href="{{ route('customer.orders') }}" class="hover:text-amber-400 transition-colors">Pesanan Saya</a></li>
                                @endif
                                @if(Auth::user()->isAdmin())
                                    <li><a href="{{ route('admin.dashboard') }}" class="hover:text-amber-400 transition-colors">Admin Dashboard</a></li>
                                @endif
                                @if(Auth::user()->isOwner())
                                    <li><a href="{{ route('owner.dashboard') }}" class="hover:text-amber-400 transition-colors">Owner Dashboard</a></li>
                                @endif
                            @else
                                <li><a href="{{ route('login') }}" class="hover:text-amber-400 transition-colors">Masuk / Login</a></li>
                                <li><a href="{{ route('register') }}" class="hover:text-amber-400 transition-colors">Daftar Akun Baru</a></li>
                            @endauth
                            <li><a href="{{ route('cart.index') }}" class="hover:text-white transition-colors">Keranjang Belanja</a></li>
                        </ul>
                    </div>

                    <!-- Col 4: Sosial & Komunitas -->
                    <div class="space-y-3">
                        <h4 class="text-xs font-bold tracking-widest uppercase text-white">Terhubung</h4>
                        <ul class="space-y-2 text-sm">
                            <li><a href="#" class="hover:text-white transition-colors">Instagram @optify.id</a></li>
                            <li><a href="#" class="hover:text-white transition-colors">Twitter / X</a></li>
                            <li><a href="#" class="hover:text-white transition-colors">YouTube Channel</a></li>
                            <li><a href="#" class="hover:text-white transition-colors">LinkedIn</a></li>
                        </ul>
                    </div>
                </div>

                <div class="pt-8 flex flex-col md:flex-row items-center justify-between text-xs text-neutral-500 gap-4">
                    <p>&copy; {{ date('Y') }} OPTIFY Eyewear Inc. Seluruh hak cipta dilindungi.</p>
                    <div class="flex space-x-6">
                        <a href="#" class="hover:text-neutral-300">Kebijakan Privasi</a>
                        <a href="#" class="hover:text-neutral-300">Syarat & Ketentuan</a>
                        <a href="#" class="hover:text-neutral-300">Garansi 1 Tahun</a>
                    </div>
                </div>
            </div>
        </footer>
    @endif

    <!-- Interactive Scripts -->
    <script>
        function toggleMobileMenu() {
            const menu = document.getElementById('mobileMenu');
            menu.classList.toggle('hidden');
        }
    </script>
</body>
</html>
