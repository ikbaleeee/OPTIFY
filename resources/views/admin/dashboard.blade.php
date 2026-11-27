@extends('layouts.admin')

@section('title', 'Admin Backoffice Control Center — OPTIFY Management')

@section('content')
<div class="bg-[#0b0d11] min-h-screen py-8 text-neutral-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
        
        <!-- Top Admin Console Bar -->
        <div class="p-6 sm:p-8 rounded-3xl bg-gradient-to-r from-purple-950/60 via-neutral-900 to-black border border-purple-500/30 flex flex-col lg:flex-row lg:items-center justify-between gap-6 shadow-2xl">
            <div class="space-y-2">
                <div class="flex items-center gap-2 flex-wrap">
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-purple-500/20 text-purple-300 border border-purple-500/30 text-[10px] font-bold tracking-widest uppercase">
                        <span class="w-2 h-2 rounded-full bg-purple-400 animate-pulse"></span>
                        Admin Backoffice Console
                    </span>
                    <span class="px-3 py-1 rounded-full bg-black/60 border border-white/10 text-neutral-400 font-mono text-[10px]">
                        UUID: <span class="text-amber-400 font-bold">{{ Auth::user()->id }}</span>
                    </span>
                </div>
                <h1 class="font-display text-3xl sm:text-4xl font-black text-white uppercase tracking-tight">
                    Optify Admin Center
                </h1>
                <p class="text-xs sm:text-sm text-neutral-400 max-w-2xl leading-relaxed">
                    Pusat kendali administrator: kelola katalog kacamata, upload foto produk mandiri, atur spesifikasi lengkap, pantau stok, data customer (UUID), serta kelola pesanan & konfirmasi pembayaran.
                </p>
            </div>

            <!-- Action Buttons -->
            <div class="flex flex-wrap items-center gap-3">
                <button type="button" 
                        onclick="document.getElementById('modalAddProduct').classList.remove('hidden')" 
                        class="px-5 py-3 rounded-full bg-amber-400 hover:bg-amber-300 text-black font-extrabold text-xs uppercase tracking-wider transition-all flex items-center gap-2 shadow-xl transform hover:scale-105">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
                    <span>+ Tambah Kacamata Baru</span>
                </button>
            </div>
        </div>

        <!-- Metric KPI Cards -->
        <div id="section-kpi" class="grid grid-cols-2 lg:grid-cols-5 gap-4">
            <div class="p-5 rounded-2xl bg-neutral-900/80 border border-white/10 space-y-1 shadow-lg">
                <span class="text-[10px] font-bold uppercase tracking-wider text-neutral-400 block">Total Omset Lunas</span>
                <div class="font-display text-xl sm:text-2xl font-black text-emerald-400">
                    Rp {{ number_format((float) $totalRevenue, 0, ',', '.') }}
                </div>
                <span class="text-[10px] text-neutral-500">Tabel payments terverifikasi</span>
            </div>

            <div class="p-5 rounded-2xl bg-neutral-900/80 border border-white/10 space-y-1 shadow-lg">
                <span class="text-[10px] font-bold uppercase tracking-wider text-neutral-400 block">Total Transaksi</span>
                <div class="font-display text-xl sm:text-2xl font-black text-white">
                    {{ $totalOrders }} Pesanan
                </div>
                <span class="text-[10px] text-neutral-500">Seluruh riwayat pesanan</span>
            </div>

            <div class="p-5 rounded-2xl bg-neutral-900/80 border border-white/10 space-y-1 shadow-lg">
                <span class="text-[10px] font-bold uppercase tracking-wider text-neutral-400 block">Pesanan Menunggu</span>
                <div class="font-display text-xl sm:text-2xl font-black text-amber-400">
                    {{ $pendingOrders }}
                </div>
                <span class="text-[10px] text-neutral-500">Perlu tindakan lanjut</span>
            </div>

            <div class="p-5 rounded-2xl bg-neutral-900/80 border border-white/10 space-y-1 shadow-lg">
                <span class="text-[10px] font-bold uppercase tracking-wider text-neutral-400 block">Katalog Produk</span>
                <div class="font-display text-xl sm:text-2xl font-black text-white">
                    {{ $totalProducts }} Kacamata
                </div>
                <span class="text-[10px] text-neutral-500">Koleksi terdaftar aktif</span>
            </div>

            <div class="col-span-2 lg:col-span-1 p-5 rounded-2xl bg-neutral-900/80 border border-white/10 space-y-1 shadow-lg">
                <span class="text-[10px] font-bold uppercase tracking-wider text-neutral-400 block">Total Customer</span>
                <div class="font-display text-xl sm:text-2xl font-black text-purple-400">
                    {{ $totalCustomers }} Akun
                </div>
                <span class="text-[10px] text-neutral-500">Role Customer (UUID)</span>
            </div>
        </div>

        <!-- Section 1: Manajemen Produk & Stok (CRUD + Upload Foto Sendiri + Spek Manual) -->
        <div id="section-products" class="p-6 sm:p-8 rounded-3xl bg-neutral-900/70 border border-white/10 space-y-6 shadow-xl">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <div class="inline-flex items-center gap-1.5 text-amber-400 text-xs font-bold uppercase tracking-wider">
                        <span>🏷️ CRUD & FOTO MANDIRI</span>
                    </div>
                    <h2 class="font-display text-2xl font-black text-white uppercase tracking-tight mt-0.5">
                        Kelola Katalog Kacamata & Stok
                    </h2>
                    <p class="text-xs text-neutral-400">
                        Admin dapat mengupload foto kacamata sendiri, mengatur rincian material, lensa, bonus (opsional: Free Hardcase), dan mengelola stok.
                    </p>
                </div>

                <button type="button" 
                        onclick="document.getElementById('modalAddProduct').classList.remove('hidden')" 
                        class="px-4 py-2.5 rounded-full bg-amber-400 hover:bg-amber-300 text-black font-extrabold text-xs uppercase tracking-wider transition-all flex items-center gap-2 self-start sm:self-auto shadow-md">
                    <span>+ Tambah Kacamata</span>
                </button>
            </div>

            <!-- Products Table -->
            <div class="overflow-x-auto rounded-2xl border border-white/10 bg-black/40">
                <table class="w-full text-left text-xs text-neutral-300">
                    <thead class="bg-white/5 uppercase text-[10px] font-bold tracking-wider text-neutral-400 border-b border-white/10">
                        <tr>
                            <th class="p-4">Foto</th>
                            <th class="p-4">Nama & Kategori</th>
                            <th class="p-4">Spesifikasi & Bonus (Opsional)</th>
                            <th class="p-4">Harga (Rp)</th>
                            <th class="p-4">Kelola Stok</th>
                            <th class="p-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-white/5">
                        @foreach($products as $prod)
                            <tr class="hover:bg-white/5 transition-colors">
                                <!-- Photo -->
                                <td class="p-4">
                                    <div class="w-14 h-14 rounded-xl bg-neutral-950 border border-white/10 overflow-hidden relative group">
                                        <img src="{{ $prod->image_url }}" alt="{{ $prod->nama_produk }}" class="w-full h-full object-cover">
                                        @if($prod->gambar && !str_starts_with($prod->gambar, 'http'))
                                            <span class="absolute bottom-0 right-0 bg-emerald-500 text-[8px] font-bold px-1 rounded-tl text-black">Upload</span>
                                        @endif
                                    </div>
                                </td>

                                <!-- Title & Category -->
                                <td class="p-4">
                                    <div class="font-bold text-white text-sm">{{ $prod->nama_produk }}</div>
                                    <div class="text-[10px] text-amber-400 font-mono">{{ $prod->kategori ?? 'Umum' }}</div>
                                    <div class="text-[10px] text-neutral-500 font-mono mt-0.5">ID: {{ substr($prod->id, 0, 8) }}...</div>
                                </td>

                                <!-- Specs & Optional Bonus (Free Hardcase) -->
                                <td class="p-4 max-w-xs">
                                    <div class="space-y-1 text-[11px]">
                                        @if($prod->material_frame)
                                            <div><span class="text-neutral-500">Material:</span> <span class="text-neutral-200">{{ $prod->material_frame }}</span></div>
                                        @endif
                                        @if($prod->teknologi_lensa)
                                            <div><span class="text-neutral-500">Lensa:</span> <span class="text-neutral-200">{{ $prod->teknologi_lensa }}</span></div>
                                        @endif
                                        @if($prod->bonus_kelengkapan)
                                            <div class="inline-block mt-1 px-2 py-0.5 rounded bg-amber-400/10 border border-amber-400/30 text-amber-300 font-bold text-[10px]">
                                                🎁 {{ $prod->bonus_kelengkapan }}
                                            </div>
                                        @endif
                                        @if($prod->garansi)
                                            <div class="text-[10px] text-emerald-400">🛡️ {{ $prod->garansi }}</div>
                                        @endif
                                    </div>
                                </td>

                                <!-- Price -->
                                <td class="p-4 font-mono font-bold text-white text-sm">
                                    {{ $prod->formatted_harga }}
                                </td>

                                <!-- Quick Stock Editor -->
                                <td class="p-4">
                                    <form action="{{ route('admin.products.stock', $prod->id) }}" method="POST" class="flex items-center gap-2">
                                        @csrf
                                        <input type="number" 
                                               name="stok" 
                                               value="{{ $prod->stok }}" 
                                               min="0" 
                                               class="w-16 px-2 py-1 rounded-lg bg-black/80 border {{ $prod->stok < 10 ? 'border-red-500 text-red-400' : 'border-white/20 text-white' }} font-mono text-xs text-center font-bold focus:outline-none focus:border-amber-400">
                                        <button type="submit" title="Simpan Stok" class="p-1 rounded bg-white/10 hover:bg-white/20 text-neutral-300 text-[10px] font-bold">
                                            Update
                                        </button>
                                    </form>
                                    <span class="text-[9px] block mt-1 {{ $prod->stok < 10 ? 'text-red-400 font-bold' : 'text-neutral-500' }}">
                                        {{ $prod->stok < 10 ? '⚠️ Stok Menipis' : 'Stok Aman' }}
                                    </span>
                                </td>

                                <!-- Actions -->
                                <td class="p-4 text-right space-x-2">
                                    <button type="button" 
                                            onclick='openEditProductModal(@json($prod))' 
                                            class="px-3 py-1.5 rounded-full bg-white/10 hover:bg-white/20 text-white text-[11px] font-bold transition-all">
                                        Edit Lengkap
                                    </button>
                                    <form action="{{ route('admin.products.destroy', $prod->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Hapus kacamata ini dari katalog?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="px-3 py-1.5 rounded-full bg-red-500/20 hover:bg-red-500/30 text-red-300 text-[11px] font-bold transition-all">
                                            Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Section 2: Mengelola Data Customer (Semua ID Wajib UUID) -->
        <div id="section-customers" class="p-6 sm:p-8 rounded-3xl bg-neutral-900/70 border border-white/10 space-y-6 shadow-xl">
            <div class="flex items-center justify-between">
                <div>
                    <div class="inline-flex items-center gap-1.5 text-purple-400 text-xs font-bold uppercase tracking-wider">
                        <span>👥 DATA PENGGUNA (ROLE: CUSTOMER)</span>
                    </div>
                    <h2 class="font-display text-2xl font-black text-white uppercase tracking-tight mt-0.5">
                        Kelola Data Customer
                    </h2>
                    <p class="text-xs text-neutral-400">
                        Seluruh customer memiliki ID format UUID sesuai standar database PostgreSQL modern.
                    </p>
                </div>
                <span class="text-xs font-mono text-purple-300 bg-purple-500/10 border border-purple-500/20 px-3 py-1 rounded-full">
                    {{ count($customers) }} Customer Terdaftar
                </span>
            </div>

            <!-- Customer Table with UUIDs -->
            <div class="overflow-x-auto rounded-2xl border border-white/10 bg-black/40">
                <table class="w-full text-left text-xs text-neutral-300">
                    <thead class="bg-white/5 uppercase text-[10px] font-bold tracking-wider text-neutral-400 border-b border-white/10">
                        <tr>
                            <th class="p-4">Customer UUID</th>
                            <th class="p-4">Nama Lengkap</th>
                            <th class="p-4">Email</th>
                            <th class="p-4">Bergabung</th>
                            <th class="p-4">Total Pesanan</th>
                            <th class="p-4">Total Pengeluaran</th>
                            <th class="p-4 text-right">Status Role</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-white/5">
                        @forelse($customers as $c)
                            <tr class="hover:bg-white/5 transition-colors">
                                <td class="p-4">
                                    <div class="flex items-center gap-2">
                                        <span class="font-mono text-amber-400 text-xs select-all">{{ $c->id }}</span>
                                        <button type="button" 
                                                onclick="navigator.clipboard.writeText('{{ $c->id }}'); alert('UUID customer berhasil disalin!');" 
                                                title="Salin UUID" 
                                                class="text-neutral-500 hover:text-white p-1">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
                                        </button>
                                    </div>
                                </td>
                                <td class="p-4 font-bold text-white">{{ $c->name }}</td>
                                <td class="p-4 text-neutral-400 font-mono">{{ $c->email }}</td>
                                <td class="p-4 text-neutral-500">{{ $c->created_at ? $c->created_at->format('d M Y') : '-' }}</td>
                                <td class="p-4 font-bold text-white font-mono">{{ $c->orders_count }} Pesanan</td>
                                <td class="p-4 font-mono font-bold text-emerald-400">
                                    Rp {{ number_format((float) $c->orders->sum('total_harga'), 0, ',', '.') }}
                                </td>
                                <td class="p-4 text-right">
                                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider bg-emerald-500/20 text-emerald-300 border border-emerald-500/30">
                                        Customer
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="p-6 text-center text-neutral-500">
                                    Belum ada customer yang terdaftar.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Section 3: Mengelola Pesanan & Mengubah Status Pesanan -->
        <div id="section-orders" class="p-6 sm:p-8 rounded-3xl bg-neutral-900/70 border border-white/10 space-y-6 shadow-xl">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <div class="inline-flex items-center gap-1.5 text-blue-400 text-xs font-bold uppercase tracking-wider">
                        <span>📦 ORDER DISPATCH & STATUS</span>
                    </div>
                    <h2 class="font-display text-2xl font-black text-white uppercase tracking-tight mt-0.5">
                        Kelola Pesanan Masuk
                    </h2>
                    <p class="text-xs text-neutral-400">Pantau transaksi customer dan ubah status pesanan secara langsung.</p>
                </div>

                <!-- Status Filter Pills -->
                <div class="flex flex-wrap items-center gap-2">
                    <a href="{{ route('admin.dashboard') }}#section-orders" class="px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider {{ !request('status') ? 'bg-white text-black' : 'bg-white/5 text-neutral-400 hover:text-white' }}">
                        Semua
                    </a>
                    <a href="{{ route('admin.dashboard', ['status' => 'menunggu']) }}#section-orders" class="px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider {{ request('status') === 'menunggu' ? 'bg-amber-400 text-black' : 'bg-white/5 text-neutral-400 hover:text-white' }}">
                        Menunggu
                    </a>
                    <a href="{{ route('admin.dashboard', ['status' => 'diproses']) }}#section-orders" class="px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider {{ request('status') === 'diproses' ? 'bg-blue-400 text-black' : 'bg-white/5 text-neutral-400 hover:text-white' }}">
                        Diproses
                    </a>
                    <a href="{{ route('admin.dashboard', ['status' => 'dikirim']) }}#section-orders" class="px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider {{ request('status') === 'dikirim' ? 'bg-indigo-400 text-black' : 'bg-white/5 text-neutral-400 hover:text-white' }}">
                        Dikirim
                    </a>
                    <a href="{{ route('admin.dashboard', ['status' => 'tiba']) }}#section-orders" class="px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider {{ request('status') === 'tiba' ? 'bg-purple-400 text-black' : 'bg-white/5 text-neutral-400 hover:text-white' }}">
                        Tiba
                    </a>
                    <a href="{{ route('admin.dashboard', ['status' => 'selesai']) }}#section-orders" class="px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider {{ request('status') === 'selesai' ? 'bg-emerald-400 text-black' : 'bg-white/5 text-neutral-400 hover:text-white' }}">
                        Selesai
                    </a>
                </div>
            </div>

            <!-- Orders Table -->
            <div class="overflow-x-auto rounded-2xl border border-white/10 bg-black/40">
                <table class="w-full text-left text-xs text-neutral-300">
                    <thead class="bg-white/5 uppercase text-[10px] font-bold tracking-wider text-neutral-400 border-b border-white/10">
                        <tr>
                            <th class="p-4">Order ID & Tanggal</th>
                            <th class="p-4">Customer</th>
                            <th class="p-4">Item Kacamata</th>
                            <th class="p-4">Total</th>
                            <th class="p-4">Pembayaran</th>
                            <th class="p-4">Ekspedisi & Atur Paket</th>
                            <th class="p-4">Status</th>
                            <th class="p-4 text-right">Ubah Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-white/5">
                        @forelse($orders as $ord)
                            <tr class="hover:bg-white/5 transition-colors">
                                <td class="p-4">
                                    <div class="font-mono font-bold text-amber-400">#{{ $ord->short_id }}</div>
                                    <div class="text-[9px] text-neutral-500 font-mono">{{ substr($ord->id, 0, 13) }}...</div>
                                    <div class="text-[10px] text-neutral-400 mt-0.5">{{ $ord->tanggal_pesanan ? $ord->tanggal_pesanan->format('d M Y') : '-' }}</div>
                                </td>
                                <td class="p-4">
                                    <div class="font-bold text-white">{{ $ord->user->name ?? 'User' }}</div>
                                    <div class="text-[10px] text-neutral-500 font-mono">{{ $ord->user->email ?? '-' }}</div>
                                </td>
                                <td class="p-4">
                                    <div class="space-y-1">
                                        @foreach($ord->orderDetails as $det)
                                            <div class="text-[11px] truncate max-w-xs">
                                                <strong class="text-white">{{ $det->jumlah }}x</strong> {{ $det->product->nama_produk ?? 'Kacamata' }}
                                            </div>
                                        @endforeach
                                    </div>
                                </td>
                                <td class="p-4 font-mono font-bold text-white">
                                    {{ $ord->formatted_total }}
                                </td>
                                <td class="p-4">
                                    @if($ord->payment)
                                        <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase {{ $ord->payment->status_pembayaran === 'lunas' ? 'bg-emerald-500/20 text-emerald-400' : 'bg-amber-500/20 text-amber-300' }}">
                                            {{ $ord->payment->status_pembayaran }}
                                        </span>
                                    @else
                                        <span class="text-neutral-500">-</span>
                                    @endif
                                </td>
                                <td class="p-4">
                                    <!-- Ekspedisi & Manajemen Pengiriman Paket -->
                                    <div class="space-y-1.5">
                                        @if($ord->courier_name)
                                            <div class="text-[11px] font-bold text-white flex items-center gap-1">
                                                <span>🚚</span> {{ $ord->courier_name }}
                                            </div>
                                            <div class="font-mono text-[10px] text-amber-400">
                                                Resi: {{ $ord->tracking_number ?? '-' }}
                                            </div>
                                        @endif

                                        <div class="flex flex-wrap gap-1">
                                            @if($ord->status === 'menunggu' || $ord->status === 'diproses')
                                                <button type="button" 
                                                        onclick="openShipModal('{{ $ord->id }}', '{{ $ord->short_id }}', '{{ $ord->courier_name }}', '{{ $ord->tracking_number }}')" 
                                                        class="px-2 py-1 rounded-md bg-blue-500/20 hover:bg-blue-500/30 text-blue-300 text-[10px] font-bold transition-all">
                                                    📦 Atur Kurir & Kirim
                                                </button>
                                            @elseif($ord->status === 'dikirim')
                                                <button type="button" 
                                                        onclick="openCheckpointModal('{{ $ord->id }}', '{{ $ord->short_id }}')" 
                                                        class="px-2 py-1 rounded-md bg-indigo-500/20 hover:bg-indigo-500/30 text-indigo-300 text-[10px] font-bold transition-all">
                                                    📍 + Checkpoint Lacak
                                                </button>
                                                <form action="{{ route('admin.orders.confirmArrival', $ord->id) }}" method="POST" class="inline">
                                                    @csrf
                                                    <button type="submit" class="px-2 py-1 rounded-md bg-purple-500/20 hover:bg-purple-500/30 text-purple-300 text-[10px] font-bold transition-all">
                                                        ✓ Konfirmasi Tiba
                                                    </button>
                                                </form>
                                            @elseif($ord->status === 'tiba')
                                                <form action="{{ route('admin.orders.simulateTimeout', $ord->id) }}" method="POST" class="inline">
                                                    @csrf
                                                    <button type="submit" class="px-2 py-1 rounded-md bg-emerald-500/20 hover:bg-emerald-500/30 text-emerald-300 text-[10px] font-bold transition-all">
                                                        ⚡ Simulasi 7 Hari Auto-Selesai
                                                    </button>
                                                </form>
                                            @else
                                                <span class="text-[10px] text-neutral-500">Selesai</span>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td class="p-4">
                                    @php
                                        $badgeColor = match($ord->status) {
                                            'menunggu' => 'bg-amber-500/20 text-amber-300 border-amber-500/30',
                                            'diproses' => 'bg-blue-500/20 text-blue-300 border-blue-500/30',
                                            'dikirim' => 'bg-indigo-500/20 text-indigo-300 border-indigo-500/30',
                                            'tiba' => 'bg-purple-500/20 text-purple-300 border-purple-500/30',
                                            'selesai' => 'bg-emerald-500/20 text-emerald-300 border-emerald-500/30',
                                            default => 'bg-neutral-800 text-neutral-400 border-white/10',
                                        };
                                    @endphp
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider border {{ $badgeColor }}">
                                        {{ $ord->status }}
                                    </span>
                                </td>
                                <td class="p-4 text-right">
                                    <form action="{{ route('admin.orders.status', $ord->id) }}" method="POST" class="inline-block">
                                        @csrf
                                        <select name="status" onchange="this.form.submit()" class="bg-neutral-900 border border-white/20 text-xs rounded-full px-3 py-1.5 text-white font-semibold focus:outline-none focus:border-amber-400 cursor-pointer">
                                            <option value="menunggu" {{ $ord->status === 'menunggu' ? 'selected' : '' }}>Menunggu</option>
                                            <option value="diproses" {{ $ord->status === 'diproses' ? 'selected' : '' }}>Diproses</option>
                                            <option value="dikirim" {{ $ord->status === 'dikirim' ? 'selected' : '' }}>Dikirim</option>
                                            <option value="tiba" {{ $ord->status === 'tiba' ? 'selected' : '' }}>Tiba di Penerima</option>
                                            <option value="selesai" {{ $ord->status === 'selesai' ? 'selected' : '' }}>Selesai</option>
                                            <option value="dibatalkan" {{ $ord->status === 'dibatalkan' ? 'selected' : '' }}>Batalkan</option>
                                        </select>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="p-8 text-center text-neutral-500">
                                    Tidak ada data pesanan pada filter ini.
                                </td>
                            </tr>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="pt-2">
                {{ $orders->links() }}
            </div>
        </div>

        <!-- Section 4: Mengonfirmasi Pembayaran Customer -->
        <div id="section-payments" class="p-6 sm:p-8 rounded-3xl bg-neutral-900/70 border border-white/10 space-y-6 shadow-xl">
            <div class="flex items-center justify-between">
                <div>
                    <div class="inline-flex items-center gap-1.5 text-emerald-400 text-xs font-bold uppercase tracking-wider">
                        <span>💳 VERIFIKASI KEUANGAN</span>
                    </div>
                    <h2 class="font-display text-2xl font-black text-white uppercase tracking-tight mt-0.5">
                        Konfirmasi Pembayaran
                    </h2>
                    <p class="text-xs text-neutral-400">Verifikasi mutasi pembayaran transfer bank / QRIS agar pesanan dapat segera diproses.</p>
                </div>
                <span class="text-xs font-mono text-amber-300 bg-amber-400/10 border border-amber-400/20 px-3 py-1 rounded-full font-bold">
                    {{ count($pendingPayments) }} Menunggu Verifikasi
                </span>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                @forelse($pendingPayments as $p)
                    <div class="p-5 rounded-2xl bg-black/50 border border-white/10 space-y-3">
                        <div class="flex justify-between items-start">
                            <div>
                                <span class="font-mono text-xs font-bold text-amber-400">Order #{{ $p->order->short_id ?? substr($p->order_id, 0, 8) }}</span>
                                <div class="font-bold text-white text-sm">{{ $p->order->user->name ?? 'Customer' }}</div>
                            </div>
                            <span class="font-mono font-black text-emerald-400 text-sm">
                                {{ $p->formatted_jumlah }}
                            </span>
                        </div>

                        <div class="text-[11px] text-neutral-300 bg-neutral-950 p-2.5 rounded-xl border border-white/5 space-y-1">
                            <div><strong class="text-neutral-400">Metode:</strong> {{ $p->metode_pembayaran }}</div>
                            <div><strong class="text-neutral-400">Payment ID:</strong> <span class="font-mono text-[9px] text-neutral-500">{{ substr($p->id, 0, 18) }}...</span></div>
                        </div>

                        <!-- Struk Bukti Transfer Preview / Status -->
                        @if($p->hasBuktiTransfer())
                            <div class="p-2.5 rounded-xl bg-amber-500/10 border border-amber-500/20 flex items-center justify-between gap-3">
                                <div class="flex items-center gap-2.5 min-w-0">
                                    <img src="{{ $p->bukti_transfer_url }}" alt="Struk" class="w-10 h-10 rounded-lg object-cover bg-neutral-950 border border-white/10 shrink-0">
                                    <div class="min-w-0">
                                        <div class="text-[10px] font-bold text-amber-300 uppercase tracking-wider flex items-center gap-1">
                                            <span class="w-1.5 h-1.5 rounded-full bg-amber-400 animate-pulse"></span>
                                            Struk Terlampir
                                        </div>
                                        @if($p->catatan_transfer)
                                            <div class="text-[10px] text-neutral-400 truncate max-w-[150px]">"{{ $p->catatan_transfer }}"</div>
                                        @else
                                            <div class="text-[10px] text-neutral-500">Siap diperiksa</div>
                                        @endif
                                    </div>
                                </div>
                                <button type="button" 
                                        onclick="openReceiptModal('{{ $p->bukti_transfer_url }}', '{{ $p->order->short_id ?? substr($p->order_id, 0, 8) }}', '{{ addslashes($p->order->user->name ?? 'Customer') }}', '{{ $p->formatted_jumlah }}', '{{ addslashes($p->catatan_transfer ?? '') }}', '{{ route('admin.payments.status', $p->id) }}')" 
                                        class="px-2.5 py-1.5 rounded-lg bg-amber-400 hover:bg-amber-300 text-black font-extrabold text-[10px] uppercase tracking-wider shrink-0 transition-all flex items-center gap-1">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                                    Cek Struk
                                </button>
                            </div>
                        @else
                            <div class="p-2 rounded-xl bg-neutral-950/80 border border-white/5 text-[10px] text-neutral-500 flex items-center gap-1.5">
                                <span class="text-neutral-400">⏳</span>
                                <span>Customer belum mengunggah foto struk transfer.</span>
                            </div>
                        @endif

                        <div class="grid grid-cols-2 gap-2 pt-1">
                            <form action="{{ route('admin.payments.status', $p->id) }}" method="POST">
                                @csrf
                                <input type="hidden" name="status_pembayaran" value="lunas">
                                <button type="submit" class="w-full py-2 rounded-xl bg-emerald-500 hover:bg-emerald-400 text-black font-extrabold text-[11px] uppercase tracking-wider transition-all shadow-md">
                                    ✓ Konfirmasi LUNAS
                                </button>
                            </form>
                            <form action="{{ route('admin.payments.status', $p->id) }}" method="POST" onsubmit="return confirm('Tolak pembayaran ini?')">
                                @csrf
                                <input type="hidden" name="status_pembayaran" value="ditolak">
                                <button type="submit" class="w-full py-2 rounded-xl bg-red-500/20 hover:bg-red-500/30 text-red-300 font-bold text-[11px] uppercase tracking-wider transition-all">
                                    ✕ Tolak
                                </button>
                            </form>
                        </div>
                    </div>
                @empty
                    <div class="col-span-3 text-center py-8 text-neutral-500 text-xs">
                        Tidak ada pembayaran tertunda yang memerlukan konfirmasi saat ini.
                    </div>
                @endforelse
            </div>
        </div>

    </div>
</div>

<!-- Modal: Tambah Kacamata Baru (With Image Upload & Spec Customization) -->
<div id="modalAddProduct" class="fixed inset-0 z-50 hidden bg-black/85 backdrop-blur-md flex items-center justify-center p-4 overflow-y-auto">
    <div class="bg-neutral-900 border border-white/15 rounded-3xl max-w-2xl w-full p-6 sm:p-8 shadow-2xl relative my-8">
        <button onclick="document.getElementById('modalAddProduct').classList.add('hidden')" class="absolute top-5 right-5 text-neutral-400 hover:text-white">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
        </button>

        <div class="mb-5">
            <span class="text-[10px] font-bold uppercase tracking-widest text-amber-400 font-mono">FORM TAMBAH PRODUK BARU</span>
            <h3 class="font-display text-2xl font-black text-white uppercase">Tambah Kacamata Baru</h3>
            <p class="text-xs text-neutral-400">Seluruh detail barang dapat diinput mandiri oleh admin, termasuk upload foto kacamata sendiri.</p>
        </div>

        <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4 text-xs">
            @csrf

            <!-- Product Name & Category -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block font-bold uppercase tracking-wider text-neutral-300 mb-1">
                        Nama Kacamata <span class="text-amber-400">*</span>
                    </label>
                    <input type="text" name="nama_produk" required placeholder="Contoh: Optify Carbon Aero" class="w-full px-4 py-2.5 rounded-xl bg-black/60 border border-white/10 text-white text-xs focus:outline-none focus:border-amber-400">
                </div>
                <div>
                    <label class="block font-bold uppercase tracking-wider text-neutral-300 mb-1">
                        Kategori Produk
                    </label>
                    <input type="text" name="kategori" placeholder="Contoh: Smart Glasses / Eyeglasses / Sunglasses" class="w-full px-4 py-2.5 rounded-xl bg-black/60 border border-white/10 text-white text-xs focus:outline-none focus:border-amber-400">
                </div>
            </div>

            <!-- Price & Stock -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block font-bold uppercase tracking-wider text-neutral-300 mb-1">
                        Harga (Rp) <span class="text-amber-400">*</span>
                    </label>
                    <input type="number" name="harga" required min="0" placeholder="1250000" class="w-full px-4 py-2.5 rounded-xl bg-black/60 border border-white/10 text-white text-xs focus:outline-none focus:border-amber-400">
                </div>
                <div>
                    <label class="block font-bold uppercase tracking-wider text-neutral-300 mb-1">
                        Stok Unit Awal <span class="text-amber-400">*</span>
                    </label>
                    <input type="number" name="stok" required min="0" placeholder="25" class="w-full px-4 py-2.5 rounded-xl bg-black/60 border border-white/10 text-white text-xs focus:outline-none focus:border-amber-400">
                </div>
            </div>

            <!-- Upload Gambar Sendiri -->
            <div class="p-3.5 rounded-xl bg-black/40 border border-white/10 space-y-1.5">
                <label class="block font-bold uppercase tracking-wider text-amber-400">
                    📸 Upload Foto Kacamata Sendiri (Mandiri)
                </label>
                <input type="file" 
                       name="gambar" 
                       accept="image/png,image/jpeg,image/webp,image/svg+xml" 
                       class="w-full text-xs text-neutral-400 file:mr-3 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-bold file:bg-amber-400 file:text-black hover:file:bg-amber-300 cursor-pointer">
                <p class="text-[10px] text-neutral-500">Mendukung format JPG, PNG, WEBP. Maksimal ukuran 4MB.</p>
            </div>

            <!-- Manual Customizable Specs -->
            <div class="border-t border-white/10 pt-4 space-y-3">
                <div class="font-bold text-white uppercase text-[11px]">Rincian Spesifikasi Kacamata (Manual & Opsional):</div>
                
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                    <div>
                        <label class="block text-neutral-400 font-semibold mb-1">Material Frame</label>
                        <input type="text" name="material_frame" placeholder="Contoh: Titanium Grade 5" class="w-full px-3 py-2 rounded-lg bg-black/60 border border-white/10 text-white text-xs focus:outline-none focus:border-amber-400">
                    </div>
                    <div>
                        <label class="block text-neutral-400 font-semibold mb-1">Teknologi Lensa</label>
                        <input type="text" name="teknologi_lensa" placeholder="Contoh: UV400 + BlueCut" class="w-full px-3 py-2 rounded-lg bg-black/60 border border-white/10 text-white text-xs focus:outline-none focus:border-amber-400">
                    </div>
                    <div>
                        <label class="block text-neutral-400 font-semibold mb-1">Bobot Frame</label>
                        <input type="text" name="bobot_frame" placeholder="Contoh: 14 Gram" class="w-full px-3 py-2 rounded-lg bg-black/60 border border-white/10 text-white text-xs focus:outline-none focus:border-amber-400">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-amber-300 font-semibold mb-1">
                            Bonus Kelengkapan (Opsional)
                        </label>
                        <input type="text" name="bonus_kelengkapan" placeholder="Contoh: Free Hardcase & Lap Microfiber" class="w-full px-3 py-2 rounded-lg bg-black/60 border border-amber-400/30 text-white text-xs focus:outline-none focus:border-amber-400">
                    </div>
                    <div>
                        <label class="block text-neutral-400 font-semibold mb-1">Jaminan Garansi</label>
                        <input type="text" name="garansi" placeholder="Contoh: 12 Bulan Penggantian Baru" class="w-full px-3 py-2 rounded-lg bg-black/60 border border-white/10 text-white text-xs focus:outline-none focus:border-amber-400">
                    </div>
                </div>
            </div>

            <!-- Description -->
            <div>
                <label class="block font-bold uppercase tracking-wider text-neutral-300 mb-1">Deskripsi Produk</label>
                <textarea name="deskripsi" rows="3" placeholder="Tuliskan deskripsi lengkap mengenai kacamata..." class="w-full px-4 py-2.5 rounded-xl bg-black/60 border border-white/10 text-white text-xs focus:outline-none focus:border-amber-400 leading-relaxed"></textarea>
            </div>

            <!-- Modal Action Buttons (Fixed button label: NO "Simpan ke Database") -->
            <div class="pt-4 flex gap-3">
                <button type="submit" class="flex-1 py-3.5 rounded-full bg-amber-400 hover:bg-amber-300 text-black font-extrabold text-xs uppercase tracking-wider transition-all shadow-xl">
                    + Tambah Kacamata Baru
                </button>
                <button type="button" onclick="document.getElementById('modalAddProduct').classList.add('hidden')" class="px-6 py-3.5 rounded-full bg-neutral-800 text-neutral-300 text-xs font-semibold hover:text-white transition-all">
                    Batal
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Modal: Edit Kacamata Lengkap -->
<div id="modalEditProduct" class="fixed inset-0 z-50 hidden bg-black/85 backdrop-blur-md flex items-center justify-center p-4 overflow-y-auto">
    <div class="bg-neutral-900 border border-white/15 rounded-3xl max-w-2xl w-full p-6 sm:p-8 shadow-2xl relative my-8">
        <button onclick="document.getElementById('modalEditProduct').classList.add('hidden')" class="absolute top-5 right-5 text-neutral-400 hover:text-white">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
        </button>

        <div class="mb-5">
            <span class="text-[10px] font-bold uppercase tracking-widest text-amber-400 font-mono">FORM PERBARUI PRODUK</span>
            <h3 class="font-display text-2xl font-black text-white uppercase">Edit Data Kacamata</h3>
            <p class="text-xs text-neutral-400">Perbarui spesifikasi, harga, stok, atau upload gambar pengganti.</p>
        </div>

        <form id="formEditProduct" method="POST" enctype="multipart/form-data" class="space-y-4 text-xs">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block font-bold uppercase tracking-wider text-neutral-300 mb-1">Nama Kacamata</label>
                    <input type="text" id="editNama" name="nama_produk" required class="w-full px-4 py-2.5 rounded-xl bg-black/60 border border-white/10 text-white text-xs focus:outline-none focus:border-amber-400">
                </div>
                <div>
                    <label class="block font-bold uppercase tracking-wider text-neutral-300 mb-1">Kategori</label>
                    <input type="text" id="editKategori" name="kategori" class="w-full px-4 py-2.5 rounded-xl bg-black/60 border border-white/10 text-white text-xs focus:outline-none focus:border-amber-400">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block font-bold uppercase tracking-wider text-neutral-300 mb-1">Harga (Rp)</label>
                    <input type="number" id="editHarga" name="harga" required min="0" class="w-full px-4 py-2.5 rounded-xl bg-black/60 border border-white/10 text-white text-xs focus:outline-none focus:border-amber-400">
                </div>
                <div>
                    <label class="block font-bold uppercase tracking-wider text-neutral-300 mb-1">Stok Unit</label>
                    <input type="number" id="editStok" name="stok" required min="0" class="w-full px-4 py-2.5 rounded-xl bg-black/60 border border-white/10 text-white text-xs focus:outline-none focus:border-amber-400">
                </div>
            </div>

            <!-- Upload Ganti Foto -->
            <div class="p-3.5 rounded-xl bg-black/40 border border-white/10 space-y-1.5">
                <label class="block font-bold uppercase tracking-wider text-amber-400">
                    Ganti Foto Kacamata (Opsional)
                </label>
                <input type="file" 
                       name="gambar" 
                       accept="image/png,image/jpeg,image/webp" 
                       class="w-full text-xs text-neutral-400 file:mr-3 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-bold file:bg-white/10 file:text-white hover:file:bg-white/20 cursor-pointer">
                <p class="text-[10px] text-neutral-500">Biarkan kosong jika tidak ingin mengganti foto saat ini.</p>
            </div>

            <!-- Manual Customizable Specs -->
            <div class="border-t border-white/10 pt-4 space-y-3">
                <div class="font-bold text-white uppercase text-[11px]">Rincian Spesifikasi Manual:</div>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                    <div>
                        <label class="block text-neutral-400 font-semibold mb-1">Material Frame</label>
                        <input type="text" id="editMaterial" name="material_frame" class="w-full px-3 py-2 rounded-lg bg-black/60 border border-white/10 text-white text-xs">
                    </div>
                    <div>
                        <label class="block text-neutral-400 font-semibold mb-1">Teknologi Lensa</label>
                        <input type="text" id="editLensa" name="teknologi_lensa" class="w-full px-3 py-2 rounded-lg bg-black/60 border border-white/10 text-white text-xs">
                    </div>
                    <div>
                        <label class="block text-neutral-400 font-semibold mb-1">Bobot Frame</label>
                        <input type="text" id="editBobot" name="bobot_frame" class="w-full px-3 py-2 rounded-lg bg-black/60 border border-white/10 text-white text-xs">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-amber-300 font-semibold mb-1">Bonus Kelengkapan (Opsional)</label>
                        <input type="text" id="editBonus" name="bonus_kelengkapan" class="w-full px-3 py-2 rounded-lg bg-black/60 border border-amber-400/30 text-white text-xs">
                    </div>
                    <div>
                        <label class="block text-neutral-400 font-semibold mb-1">Jaminan Garansi</label>
                        <input type="text" id="editGaransi" name="garansi" class="w-full px-3 py-2 rounded-lg bg-black/60 border border-white/10 text-white text-xs">
                    </div>
                </div>
            </div>

            <div>
                <label class="block font-bold uppercase tracking-wider text-neutral-300 mb-1">Deskripsi</label>
                <textarea id="editDeskripsi" name="deskripsi" rows="3" class="w-full px-4 py-2.5 rounded-xl bg-black/60 border border-white/10 text-white text-xs leading-relaxed"></textarea>
            </div>

            <div class="pt-4 flex gap-3">
                <button type="submit" class="flex-1 py-3.5 rounded-full bg-amber-400 hover:bg-amber-300 text-black font-extrabold text-xs uppercase tracking-wider transition-all shadow-xl">
                    Perbarui Data Kacamata
                </button>
                <button type="button" onclick="document.getElementById('modalEditProduct').classList.add('hidden')" class="px-6 py-3.5 rounded-full bg-neutral-800 text-neutral-300 text-xs font-semibold hover:text-white transition-all">
                    Batal
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Modal: Atur Kurir & Kirim Paket -->
<div id="modalShipOrder" class="fixed inset-0 z-50 bg-black/80 backdrop-blur-sm hidden flex items-center justify-center p-4 overflow-y-auto">
    <div class="bg-neutral-900 border border-white/15 rounded-3xl max-w-md w-full p-6 sm:p-8 shadow-2xl relative my-8">
        <button onclick="document.getElementById('modalShipOrder').classList.add('hidden')" class="absolute top-5 right-5 text-neutral-400 hover:text-white">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
        </button>

        <div class="mb-5 space-y-1">
            <span class="text-[10px] font-bold uppercase tracking-widest text-blue-400">EKSPEDISI & PENGIRIMAN</span>
            <h3 class="font-display text-xl font-black text-white uppercase">Kirim Pesanan ke Kurir</h3>
            <p id="shipOrderText" class="text-xs text-neutral-400">Serahkan kacamata ke pihak kurir ekspedisi.</p>
        </div>

        <form id="formShipOrder" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-neutral-300 mb-1.5">Nama Kurir / Ekspedisi</label>
                <select id="shipCourier" name="courier" required class="w-full px-4 py-2.5 rounded-xl bg-black/60 border border-white/10 text-white text-xs focus:outline-none focus:border-amber-400">
                    <option value="JNE Express">JNE Express</option>
                    <option value="J&T Express">J&T Express</option>
                    <option value="SiCepat Express">SiCepat Express</option>
                    <option value="Pos Indonesia">Pos Indonesia</option>
                    <option value="GoSend / GrabExpress">GoSend / GrabExpress (Instant)</option>
                    <option value="Optify Express Courier">Optify Dedicated Courier</option>
                </select>
            </div>

            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-neutral-300 mb-1.5">Nomor Resi / AWB</label>
                <input type="text" id="shipTracking" name="tracking_number" placeholder="Contoh: OPT-TRK-789012" class="w-full px-4 py-2.5 rounded-xl bg-black/60 border border-white/10 text-white text-xs focus:outline-none focus:border-amber-400">
                <p class="text-[10px] text-neutral-500 mt-1">Biarkan kosong untuk generate resi otomatis.</p>
            </div>

            <div class="pt-3 flex gap-2">
                <button type="submit" class="flex-1 py-3 rounded-full bg-blue-500 hover:bg-blue-400 text-white font-extrabold text-xs uppercase tracking-wider transition-all">
                    Konfirmasi Pengiriman
                </button>
                <button type="button" onclick="document.getElementById('modalShipOrder').classList.add('hidden')" class="px-5 py-3 rounded-full bg-neutral-800 text-neutral-300 text-xs font-bold hover:text-white">
                    Batal
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Modal: Tambah Checkpoint Pelacakan Paket -->
<div id="modalCheckpoint" class="fixed inset-0 z-50 bg-black/80 backdrop-blur-sm hidden flex items-center justify-center p-4 overflow-y-auto">
    <div class="bg-neutral-900 border border-white/15 rounded-3xl max-w-md w-full p-6 sm:p-8 shadow-2xl relative my-8">
        <button onclick="document.getElementById('modalCheckpoint').classList.add('hidden')" class="absolute top-5 right-5 text-neutral-400 hover:text-white">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
        </button>

        <div class="mb-5 space-y-1">
            <span class="text-[10px] font-bold uppercase tracking-widest text-indigo-400">LIVE TRACKING UPDATE</span>
            <h3 class="font-display text-xl font-black text-white uppercase">Update Posisi Paket</h3>
            <p id="checkpointOrderText" class="text-xs text-neutral-400">Tambah status pelacakan real-time untuk pembeli.</p>
        </div>

        <form id="formCheckpoint" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-neutral-300 mb-1.5">Judul Posisi / Hub</label>
                <input type="text" name="title" required placeholder="Contoh: Paket Tiba di Sorting Center Jakarta" class="w-full px-4 py-2.5 rounded-xl bg-black/60 border border-white/10 text-white text-xs focus:outline-none focus:border-amber-400">
            </div>

            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-neutral-300 mb-1.5">Keterangan Detail</label>
                <textarea name="desc" rows="3" required placeholder="Contoh: Paket kacamata sedang disortir untuk diteruskan ke kurir pengantaran alamat tujuan." class="w-full px-4 py-2.5 rounded-xl bg-black/60 border border-white/10 text-white text-xs leading-relaxed focus:outline-none focus:border-amber-400"></textarea>
            </div>

            <div class="pt-3 flex gap-2">
                <button type="submit" class="flex-1 py-3 rounded-full bg-indigo-500 hover:bg-indigo-400 text-white font-extrabold text-xs uppercase tracking-wider transition-all">
                    Simpan Checkpoint
                </button>
                <button type="button" onclick="document.getElementById('modalCheckpoint').classList.add('hidden')" class="px-5 py-3 rounded-full bg-neutral-800 text-neutral-300 text-xs font-bold hover:text-white">
                    Batal
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Modal: Lihat Struk Bukti Transfer (Admin Zoom & Verifikasi) -->
<div id="modalViewReceipt" class="fixed inset-0 z-50 hidden bg-black/90 backdrop-blur-md flex items-center justify-center p-4 overflow-y-auto">
    <div class="bg-neutral-900 border border-white/20 rounded-3xl max-w-xl w-full p-6 sm:p-7 shadow-2xl relative my-8 space-y-4">
        <button onclick="document.getElementById('modalViewReceipt').classList.add('hidden')" class="absolute top-5 right-5 text-neutral-400 hover:text-white">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
        </button>

        <div class="space-y-1">
            <span class="text-[10px] font-bold uppercase tracking-widest text-amber-400">VERIFIKASI BUKTI TRANSFER</span>
            <h3 id="receiptModalTitle" class="font-display text-xl font-black text-white uppercase tracking-tight">
                Struk Pesanan
            </h3>
            <p id="receiptModalCustomer" class="text-xs text-neutral-400">
                Pengirim & Total Transfer
            </p>
        </div>

        <!-- Receipt Image Container -->
        <div class="rounded-2xl bg-black border border-white/10 overflow-hidden flex items-center justify-center min-h-[250px] max-h-[420px] p-2">
            <img id="receiptModalImage" src="" alt="Struk Transfer" class="max-h-[400px] w-auto max-w-full object-contain rounded-xl">
        </div>

        <!-- Note from customer -->
        <div id="receiptModalNoteBox" class="p-3 rounded-xl bg-neutral-950 border border-white/10 text-xs text-neutral-300">
            <span class="text-[10px] text-neutral-500 uppercase font-bold block mb-0.5">Catatan Customer:</span>
            <span id="receiptModalNote" class="italic text-white"></span>
        </div>

        <!-- Quick Actions inside Modal -->
        <div class="grid grid-cols-2 gap-3 pt-2">
            <form id="receiptConfirmForm" action="" method="POST">
                @csrf
                <input type="hidden" name="status_pembayaran" value="lunas">
                <button type="submit" class="w-full py-3 rounded-xl bg-emerald-500 hover:bg-emerald-400 text-black font-extrabold text-xs uppercase tracking-wider transition-all shadow-lg flex items-center justify-center gap-1.5">
                    ✓ Konfirmasi LUNAS
                </button>
            </form>
            <form id="receiptRejectForm" action="" method="POST" onsubmit="return confirm('Tolak pembayaran ini?')">
                @csrf
                <input type="hidden" name="status_pembayaran" value="ditolak">
                <button type="submit" class="w-full py-3 rounded-xl bg-red-500/20 hover:bg-red-500/30 text-red-300 font-bold text-xs uppercase tracking-wider transition-all flex items-center justify-center gap-1.5">
                    ✕ Tolak Bukti
                </button>
            </form>
        </div>
    </div>
</div>

<script>
    function openReceiptModal(imageUrl, shortId, customerName, total, note, actionUrl) {
        document.getElementById('receiptModalTitle').innerText = `Struk Pesanan #${shortId}`;
        document.getElementById('receiptModalCustomer').innerText = `Pelanggan: ${customerName} • Total Tagihan: ${total}`;
        document.getElementById('receiptModalImage').src = imageUrl;

        const noteBox = document.getElementById('receiptModalNoteBox');
        if (note && note.trim().length > 0) {
            document.getElementById('receiptModalNote').innerText = `"${note}"`;
            noteBox.classList.remove('hidden');
        } else {
            noteBox.classList.add('hidden');
        }

        document.getElementById('receiptConfirmForm').action = actionUrl;
        document.getElementById('receiptRejectForm').action = actionUrl;
        document.getElementById('modalViewReceipt').classList.remove('hidden');
    }

    function openShipModal(orderId, shortId, courier, tracking) {
        const form = document.getElementById('formShipOrder');
        form.action = `/admin/orders/${orderId}/ship`;
        document.getElementById('shipOrderText').innerText = `Kirim kacamata untuk Pesanan #${shortId}.`;
        if (courier) document.getElementById('shipCourier').value = courier;
        if (tracking) document.getElementById('shipTracking').value = tracking;
        document.getElementById('modalShipOrder').classList.remove('hidden');
    }

    function openCheckpointModal(orderId, shortId) {
        const form = document.getElementById('formCheckpoint');
        form.action = `/admin/orders/${orderId}/checkpoint`;
        document.getElementById('checkpointOrderText').innerText = `Update checkpoint rute pengiriman Pesanan #${shortId}.`;
        document.getElementById('modalCheckpoint').classList.remove('hidden');
    }

    function openEditProductModal(product) {
        const form = document.getElementById('formEditProduct');
        form.action = `/admin/products/${product.id}`;
        document.getElementById('editNama').value = product.nama_produk || '';
        document.getElementById('editKategori').value = product.kategori || '';
        document.getElementById('editDeskripsi').value = product.deskripsi || '';
        document.getElementById('editHarga').value = parseInt(product.harga) || 0;
        document.getElementById('editStok').value = product.stok || 0;
        document.getElementById('editMaterial').value = product.material_frame || '';
        document.getElementById('editLensa').value = product.teknologi_lensa || '';
        document.getElementById('editBobot').value = product.bobot_frame || '';
        document.getElementById('editBonus').value = product.bonus_kelengkapan || '';
        document.getElementById('editGaransi').value = product.garansi || '';
        document.getElementById('modalEditProduct').classList.remove('hidden');
    }
</script>
@endsection
