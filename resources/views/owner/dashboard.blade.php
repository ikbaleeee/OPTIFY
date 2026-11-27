@extends('layouts.owner')

@section('title', 'Executive Dashboard — Pemilik & Analitik Bisnis OPTIFY')

@section('content')
<div class="bg-[#0b0d11] min-h-screen py-8 text-neutral-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10">
        
        <!-- Header Banner: Owner Oversight Console -->
        <div class="p-6 sm:p-8 rounded-3xl bg-gradient-to-r from-amber-950/40 via-neutral-900 to-black border border-amber-500/30 flex flex-col lg:flex-row lg:items-center justify-between gap-6 shadow-2xl">
            <div class="space-y-2">
                <div class="flex items-center gap-2 flex-wrap">
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-amber-500/20 text-amber-300 border border-amber-500/30 text-[10px] font-bold tracking-widest uppercase">
                        <span class="w-2 h-2 rounded-full bg-amber-400 animate-pulse"></span>
                        Executive Business Board
                    </span>
                    <span class="px-3 py-1 rounded-full bg-black/60 border border-white/10 text-neutral-400 font-mono text-[10px]">
                        Owner ID: <span class="text-amber-400 font-bold">{{ substr(Auth::user()->id, 0, 8) }}</span>
                    </span>
                </div>
                <h1 class="font-display text-3xl sm:text-4xl font-black text-white uppercase tracking-tight">
                    Ringkasan Eksekutif Pemilik
                </h1>
                <p class="text-xs sm:text-sm text-neutral-400 max-w-2xl leading-relaxed">
                    Akses pemantauan kinerja bisnis Optify: data penjualan, laporan transaksi keuangan, total pendapatan, monitoring kondisi stok, serta pengawasan data pesanan secara komprehensif.
                </p>
            </div>

            <!-- Quick Status Timestamp -->
            <div class="flex flex-col sm:flex-row items-start sm:items-center gap-4 bg-white/5 border border-white/10 p-4 rounded-2xl text-xs">
                <div>
                    <span class="text-neutral-400 block text-[10px] uppercase font-bold tracking-wider">Status Sistem</span>
                    <span class="text-emerald-400 font-bold flex items-center gap-1.5 mt-0.5">
                        <span class="w-2 h-2 rounded-full bg-emerald-400 animate-ping"></span>
                        PostgreSQL Terhubung
                    </span>
                </div>
                <div class="sm:border-l sm:border-white/10 sm:pl-4">
                    <span class="text-neutral-400 block text-[10px] uppercase font-bold tracking-wider">Pembaruan Terakhir</span>
                    <span class="text-white font-mono font-bold">{{ now()->format('d M Y, H:i') }} WIB</span>
                </div>
            </div>
        </div>

        <!-- Section 1: Total Pendapatan (KPI Metric Cards) -->
        <div id="section-revenue" class="space-y-4">
            <div class="flex items-center justify-between">
                <div>
                    <span class="text-[10px] font-bold uppercase tracking-widest text-amber-400">FINANCIAL OVERVIEW</span>
                    <h2 class="font-display text-2xl font-black text-white uppercase tracking-tight">Total Pendapatan & Omset</h2>
                </div>
                <span class="text-xs text-neutral-400 font-mono">Berdasarkan Pembayaran Lunas</span>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <!-- Total Pendapatan Lunas -->
                <div class="p-6 rounded-2xl bg-neutral-900/80 border border-emerald-500/30 space-y-2 shadow-lg relative overflow-hidden">
                    <div class="absolute -right-4 -bottom-4 text-emerald-500/10 font-display text-8xl font-black pointer-events-none">Rp</div>
                    <span class="text-[10px] font-bold uppercase tracking-wider text-neutral-400 block">Total Omset Bersih</span>
                    <div class="font-display text-2xl sm:text-3xl font-black text-emerald-400">
                        Rp {{ number_format($totalRevenue, 0, ',', '.') }}
                    </div>
                    <div class="text-[11px] text-neutral-400 flex items-center gap-1 pt-1 border-t border-white/5">
                        <span class="text-emerald-400 font-bold">&check; {{ $completedOrdersCount }}</span> pesanan selesai lunas
                    </div>
                </div>

                <!-- Omset Bulan Ini -->
                <div class="p-6 rounded-2xl bg-neutral-900/80 border border-white/10 space-y-2 shadow-lg">
                    <span class="text-[10px] font-bold uppercase tracking-wider text-neutral-400 block">Pendapatan Bulan Ini ({{ now()->format('F') }})</span>
                    <div class="font-display text-2xl sm:text-3xl font-black text-white">
                        Rp {{ number_format($monthRevenue, 0, ',', '.') }}
                    </div>
                    <div class="text-[11px] text-neutral-400 pt-1 border-t border-white/5">
                        Hari ini: <strong class="text-amber-400">Rp {{ number_format($todayRevenue, 0, ',', '.') }}</strong>
                    </div>
                </div>

                <!-- Pending Revenue -->
                <div class="p-6 rounded-2xl bg-neutral-900/80 border border-white/10 space-y-2 shadow-lg">
                    <span class="text-[10px] font-bold uppercase tracking-wider text-neutral-400 block">Menunggu Konfirmasi</span>
                    <div class="font-display text-2xl sm:text-3xl font-black text-amber-400">
                        Rp {{ number_format($pendingRevenue, 0, ',', '.') }}
                    </div>
                    <div class="text-[11px] text-neutral-400 pt-1 border-t border-white/5">
                        Sedang dalam proses verifikasi Admin
                    </div>
                </div>

                <!-- Average Order Value (AOV) -->
                <div class="p-6 rounded-2xl bg-neutral-900/80 border border-white/10 space-y-2 shadow-lg">
                    <span class="text-[10px] font-bold uppercase tracking-wider text-neutral-400 block">Rata-Rata Nilai Belanja (AOV)</span>
                    <div class="font-display text-2xl sm:text-3xl font-black text-blue-400">
                        Rp {{ number_format($averageOrderValue, 0, ',', '.') }}
                    </div>
                    <div class="text-[11px] text-neutral-400 pt-1 border-t border-white/5">
                        Dari {{ $totalOrdersCount }} transaksi pesanan
                    </div>
                </div>
            </div>
        </div>

        <!-- Section 2: Data Penjualan (Sales Metrics & Best Sellers) -->
        <div id="section-sales" class="p-6 sm:p-8 rounded-3xl bg-neutral-900/70 border border-white/10 space-y-6 shadow-xl">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <span class="text-[10px] font-bold uppercase tracking-widest text-amber-400">SALES ANALYTICS</span>
                    <h2 class="font-display text-2xl font-black text-white uppercase tracking-tight mt-0.5">
                        Data Penjualan Kacamata
                    </h2>
                    <p class="text-xs text-neutral-400">Statistik performa produk kacamata dan jumlah unit yang berhasil terjual ke pelanggan.</p>
                </div>
                <div class="px-4 py-2 rounded-2xl bg-white/5 border border-white/10 text-xs">
                    <span class="text-neutral-400">Akumulasi Penjualan:</span>
                    <strong class="text-amber-400 ml-1 font-mono">{{ $totalUnitsSold }} Unit Terjual</strong>
                </div>
            </div>

            <!-- Best Sellers Grid -->
            <div>
                <h3 class="text-xs font-bold uppercase tracking-wider text-neutral-300 mb-3">Top 5 Kacamata Paling Diminati</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-4">
                    @forelse($bestSellingProducts as $index => $prod)
                        <div class="p-4 rounded-2xl bg-black/40 border border-white/10 space-y-3 flex flex-col justify-between">
                            <div class="space-y-2">
                                <div class="flex items-center justify-between">
                                    <span class="w-6 h-6 rounded-full bg-amber-400/20 text-amber-300 font-bold text-xs flex items-center justify-center">
                                        #{{ $index + 1 }}
                                    </span>
                                    <span class="text-[10px] font-bold uppercase px-2 py-0.5 rounded bg-white/5 text-neutral-300">
                                        {{ $prod->kategori ?? 'Kacamata' }}
                                    </span>
                                </div>
                                <div class="h-28 rounded-xl bg-neutral-950 overflow-hidden flex items-center justify-center">
                                    <img src="{{ $prod->image_url }}" alt="{{ $prod->nama_produk }}" class="w-full h-full object-cover">
                                </div>
                                <h4 class="font-bold text-white text-xs truncate" title="{{ $prod->nama_produk }}">
                                    {{ $prod->nama_produk }}
                                </h4>
                            </div>
                            <div class="pt-2 border-t border-white/5 flex items-center justify-between text-xs font-mono">
                                <span class="text-neutral-400">{{ $prod->formatted_harga }}</span>
                                <span class="text-amber-400 font-bold">{{ $prod->total_terjual ?? 0 }} unit</span>
                            </div>
                        </div>
                    @empty
                        <div class="col-span-5 p-8 text-center text-neutral-500 bg-black/20 rounded-2xl">
                            Belum ada data penjualan tercatat.
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Section 3: Laporan Transaksi (Filterable Transaction Table) -->
        <div id="section-transactions" class="p-6 sm:p-8 rounded-3xl bg-neutral-900/70 border border-white/10 space-y-6 shadow-xl">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <span class="text-[10px] font-bold uppercase tracking-widest text-amber-400">TRANSACTION REPORT</span>
                    <h2 class="font-display text-2xl font-black text-white uppercase tracking-tight mt-0.5">
                        Laporan Transaksi Pembayaran
                    </h2>
                    <p class="text-xs text-neutral-400">Rekapitulasi transaksi keuangan lengkap dengan status mutasi pembayaran pelanggan.</p>
                </div>
                <div class="text-right">
                    <span class="text-xs text-neutral-400">Total Nilai Filter:</span>
                    <span class="font-display text-lg font-black text-emerald-400 block">
                        Rp {{ number_format($filteredTransactionsSum, 0, ',', '.') }}
                    </span>
                </div>
            </div>

            <!-- Transaction Filter Form -->
            <form action="{{ route('owner.dashboard') }}#section-transactions" method="GET" class="p-4 rounded-2xl bg-black/40 border border-white/10 grid grid-cols-1 sm:grid-cols-4 gap-3 text-xs">
                <div>
                    <label class="block text-neutral-400 font-bold uppercase tracking-wider mb-1">Status Pembayaran</label>
                    <select name="status_pembayaran" class="w-full px-3 py-2 rounded-xl bg-neutral-900 border border-white/10 text-white focus:outline-none focus:border-amber-400">
                        <option value="">Semua Status</option>
                        <option value="lunas" {{ request('status_pembayaran') === 'lunas' ? 'selected' : '' }}>Lunas</option>
                        <option value="menunggu" {{ request('status_pembayaran') === 'menunggu' ? 'selected' : '' }}>Menunggu</option>
                        <option value="ditolak" {{ request('status_pembayaran') === 'ditolak' ? 'selected' : '' }}>Ditolak</option>
                    </select>
                </div>

                <div>
                    <label class="block text-neutral-400 font-bold uppercase tracking-wider mb-1">Mulai Tanggal</label>
                    <input type="date" name="start_date" value="{{ request('start_date') }}" class="w-full px-3 py-2 rounded-xl bg-neutral-900 border border-white/10 text-white focus:outline-none focus:border-amber-400">
                </div>

                <div>
                    <label class="block text-neutral-400 font-bold uppercase tracking-wider mb-1">Sampai Tanggal</label>
                    <input type="date" name="end_date" value="{{ request('end_date') }}" class="w-full px-3 py-2 rounded-xl bg-neutral-900 border border-white/10 text-white focus:outline-none focus:border-amber-400">
                </div>

                <div class="flex items-end gap-2">
                    <button type="submit" class="flex-1 py-2 rounded-xl bg-amber-400 hover:bg-amber-300 text-black font-extrabold uppercase tracking-wider transition-all">
                        Terapkan
                    </button>
                    <a href="{{ route('owner.dashboard') }}#section-transactions" class="px-3 py-2 rounded-xl bg-neutral-800 text-neutral-300 hover:text-white font-semibold transition-all">
                        Reset
                    </a>
                </div>
            </form>

            <!-- Transaction Table -->
            <div class="overflow-x-auto rounded-2xl border border-white/10 bg-black/40">
                <table class="w-full text-left text-xs text-neutral-300">
                    <thead class="bg-white/5 uppercase text-[10px] font-bold tracking-wider text-neutral-400 border-b border-white/10">
                        <tr>
                            <th class="p-4">ID Pembayaran</th>
                            <th class="p-4">Customer & Pesanan</th>
                            <th class="p-4">Metode Pembayaran</th>
                            <th class="p-4">Jumlah Bayar</th>
                            <th class="p-4">Status</th>
                            <th class="p-4">Waktu Transaksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-white/5">
                        @forelse($transactions as $tx)
                            <tr class="hover:bg-white/5 transition-colors">
                                <td class="p-4 font-mono font-bold text-amber-400">
                                    #{{ substr($tx->id, 0, 8) }}
                                </td>
                                <td class="p-4">
                                    <div class="font-bold text-white">{{ $tx->order->user->name ?? 'Customer' }}</div>
                                    <div class="text-[10px] text-neutral-500 font-mono">Pesanan #{{ substr($tx->order_id, 0, 8) }}</div>
                                </td>
                                <td class="p-4">
                                    <span class="px-2.5 py-1 rounded-full bg-white/5 border border-white/10 text-neutral-200 font-semibold text-[11px]">
                                        {{ $tx->metode_pembayaran }}
                                    </span>
                                </td>
                                <td class="p-4 font-mono font-bold text-white text-sm">
                                    Rp {{ number_format($tx->jumlah_bayar, 0, ',', '.') }}
                                </td>
                                <td class="p-4">
                                    @php
                                        $txBadge = match($tx->status_pembayaran) {
                                            'lunas' => 'bg-emerald-500/20 text-emerald-400 border-emerald-500/30',
                                            'menunggu' => 'bg-amber-500/20 text-amber-300 border-amber-500/30',
                                            'ditolak' => 'bg-red-500/20 text-red-400 border-red-500/30',
                                            default => 'bg-neutral-800 text-neutral-400',
                                        };
                                    @endphp
                                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider border {{ $txBadge }}">
                                        {{ $tx->status_pembayaran }}
                                    </span>
                                </td>
                                <td class="p-4 text-neutral-400 text-[11px]">
                                    {{ $tx->created_at ? $tx->created_at->format('d M Y, H:i') : '-' }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="p-8 text-center text-neutral-500">
                                    Tidak ada data transaksi yang cocok dengan filter.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="pt-2">
                {{ $transactions->links() }}
            </div>
        </div>

        <!-- Section 4: Kondisi Stok (Inventory Monitoring) -->
        <div id="section-stock" class="p-6 sm:p-8 rounded-3xl bg-neutral-900/70 border border-white/10 space-y-6 shadow-xl">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <span class="text-[10px] font-bold uppercase tracking-widest text-amber-400">INVENTORY MONITORING</span>
                    <h2 class="font-display text-2xl font-black text-white uppercase tracking-tight mt-0.5">
                        Kondisi Stok Kacamata
                    </h2>
                    <p class="text-xs text-neutral-400">Pemantauan ketersediaan unit frame di gudang serta valuasi aset persediaan kacamata.</p>
                </div>
                <div class="text-right">
                    <span class="text-xs text-neutral-400">Valuasi Persediaan:</span>
                    <span class="font-display text-lg font-black text-amber-400 block">
                        Rp {{ number_format($inventoryValuation, 0, ',', '.') }}
                    </span>
                </div>
            </div>

            <!-- Stock Condition Metric Pills -->
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 text-xs">
                <a href="{{ route('owner.dashboard') }}#section-stock" class="p-4 rounded-2xl bg-black/40 border {{ !request('kondisi_stok') ? 'border-amber-400' : 'border-white/10' }} transition-all">
                    <span class="text-neutral-400 block text-[10px] uppercase font-bold">Total Model</span>
                    <span class="font-display text-xl font-black text-white">{{ $totalProductsCount }} Model</span>
                    <span class="text-[10px] text-neutral-500 block mt-1">{{ $totalStockUnits }} total unit frame</span>
                </a>

                <a href="{{ route('owner.dashboard', ['kondisi_stok' => 'aman']) }}#section-stock" class="p-4 rounded-2xl bg-black/40 border {{ request('kondisi_stok') === 'aman' ? 'border-emerald-400' : 'border-white/10' }} transition-all">
                    <span class="text-neutral-400 block text-[10px] uppercase font-bold">Stok Aman (&ge; 20)</span>
                    <span class="font-display text-xl font-black text-emerald-400">{{ $safeStockCount }} Model</span>
                    <span class="text-[10px] text-emerald-500/80 block mt-1">Ketersediaan optimal</span>
                </a>

                <a href="{{ route('owner.dashboard', ['kondisi_stok' => 'menipis']) }}#section-stock" class="p-4 rounded-2xl bg-black/40 border {{ request('kondisi_stok') === 'menipis' ? 'border-amber-400' : 'border-white/10' }} transition-all">
                    <span class="text-neutral-400 block text-[10px] uppercase font-bold">Stok Menipis (&lt; 20)</span>
                    <span class="font-display text-xl font-black text-amber-400">{{ $lowStockCount }} Model</span>
                    <span class="text-[10px] text-amber-500/80 block mt-1">Perlu restock segera</span>
                </a>

                <a href="{{ route('owner.dashboard', ['kondisi_stok' => 'habis']) }}#section-stock" class="p-4 rounded-2xl bg-black/40 border {{ request('kondisi_stok') === 'habis' ? 'border-red-400' : 'border-white/10' }} transition-all">
                    <span class="text-neutral-400 block text-[10px] uppercase font-bold">Stok Habis (0)</span>
                    <span class="font-display text-xl font-black text-red-400">{{ $outOfStockCount }} Model</span>
                    <span class="text-[10px] text-red-500/80 block mt-1">Stok kosong</span>
                </a>
            </div>

            <!-- Stock Condition Table (Read-Only) -->
            <div class="overflow-x-auto rounded-2xl border border-white/10 bg-black/40">
                <table class="w-full text-left text-xs text-neutral-300">
                    <thead class="bg-white/5 uppercase text-[10px] font-bold tracking-wider text-neutral-400 border-b border-white/10">
                        <tr>
                            <th class="p-4">Foto & Nama Kacamata</th>
                            <th class="p-4">Kategori</th>
                            <th class="p-4">Harga Satuan</th>
                            <th class="p-4">Sisa Unit</th>
                            <th class="p-4">Status Kondisi</th>
                            <th class="p-4 text-right">Nilai Aset Stok</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-white/5">
                        @forelse($stockProducts as $p)
                            <tr class="hover:bg-white/5 transition-colors">
                                <td class="p-4 flex items-center gap-3">
                                    <div class="w-12 h-12 rounded-xl bg-neutral-950 overflow-hidden shrink-0 border border-white/10">
                                        <img src="{{ $p->image_url }}" alt="{{ $p->nama_produk }}" class="w-full h-full object-cover">
                                    </div>
                                    <div>
                                        <span class="font-bold text-white text-xs block">{{ $p->nama_produk }}</span>
                                        <span class="text-[10px] text-neutral-500">{{ $p->material_frame ?? 'Titanium' }}</span>
                                    </div>
                                </td>
                                <td class="p-4">
                                    <span class="px-2.5 py-0.5 rounded-full bg-white/5 border border-white/10 text-neutral-300 text-[10px] font-semibold">
                                        {{ $p->kategori ?? 'Kacamata' }}
                                    </span>
                                </td>
                                <td class="p-4 font-mono font-bold text-white">
                                    {{ $p->formatted_harga }}
                                </td>
                                <td class="p-4 font-mono font-extrabold text-sm {{ $p->stok <= 0 ? 'text-red-400' : ($p->stok < 20 ? 'text-amber-400' : 'text-emerald-400') }}">
                                    {{ $p->stok }} unit
                                </td>
                                <td class="p-4">
                                    @if($p->stok <= 0)
                                        <span class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase bg-red-500/20 text-red-300 border border-red-500/30">
                                            Habis
                                        </span>
                                    @elseif($p->stok < 20)
                                        <span class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase bg-amber-500/20 text-amber-300 border border-amber-500/30">
                                            Menipis
                                        </span>
                                    @else
                                        <span class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase bg-emerald-500/20 text-emerald-300 border border-emerald-500/30">
                                            Aman
                                        </span>
                                    @endif
                                </td>
                                <td class="p-4 font-mono font-bold text-white text-right">
                                    Rp {{ number_format($p->harga * $p->stok, 0, ',', '.') }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="p-8 text-center text-neutral-500">
                                    Tidak ada data produk pada filter kondisi stok ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="pt-2">
                {{ $stockProducts->links() }}
            </div>
        </div>

        <!-- Section 5: Data Pesanan (Read-only Monitoring of Customer Orders) -->
        <div id="section-orders" class="p-6 sm:p-8 rounded-3xl bg-neutral-900/70 border border-white/10 space-y-6 shadow-xl">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <span class="text-[10px] font-bold uppercase tracking-widest text-amber-400">ORDER MONITORING</span>
                    <h2 class="font-display text-2xl font-black text-white uppercase tracking-tight mt-0.5">
                        Data Pesanan Pelanggan
                    </h2>
                    <p class="text-xs text-neutral-400">Pengawasan seluruh pesanan customer, rincian kacamata yang dibeli, serta status pengiriman kurir.</p>
                </div>

                <!-- Status Filter Pills -->
                <div class="flex flex-wrap items-center gap-2">
                    <a href="{{ route('owner.dashboard') }}#section-orders" class="px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider {{ !request('order_status') ? 'bg-white text-black' : 'bg-white/5 text-neutral-400 hover:text-white' }}">
                        Semua
                    </a>
                    <a href="{{ route('owner.dashboard', ['order_status' => 'menunggu']) }}#section-orders" class="px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider {{ request('order_status') === 'menunggu' ? 'bg-amber-400 text-black' : 'bg-white/5 text-neutral-400 hover:text-white' }}">
                        Menunggu
                    </a>
                    <a href="{{ route('owner.dashboard', ['order_status' => 'diproses']) }}#section-orders" class="px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider {{ request('order_status') === 'diproses' ? 'bg-blue-400 text-black' : 'bg-white/5 text-neutral-400 hover:text-white' }}">
                        Diproses
                    </a>
                    <a href="{{ route('owner.dashboard', ['order_status' => 'dikirim']) }}#section-orders" class="px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider {{ request('order_status') === 'dikirim' ? 'bg-indigo-400 text-black' : 'bg-white/5 text-neutral-400 hover:text-white' }}">
                        Dikirim
                    </a>
                    <a href="{{ route('owner.dashboard', ['order_status' => 'tiba']) }}#section-orders" class="px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider {{ request('order_status') === 'tiba' ? 'bg-purple-400 text-black' : 'bg-white/5 text-neutral-400 hover:text-white' }}">
                        Tiba
                    </a>
                    <a href="{{ route('owner.dashboard', ['order_status' => 'selesai']) }}#section-orders" class="px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider {{ request('order_status') === 'selesai' ? 'bg-emerald-400 text-black' : 'bg-white/5 text-neutral-400 hover:text-white' }}">
                        Selesai
                    </a>
                </div>
            </div>

            <!-- Orders Table -->
            <div class="overflow-x-auto rounded-2xl border border-white/10 bg-black/40">
                <table class="w-full text-left text-xs text-neutral-300">
                    <thead class="bg-white/5 uppercase text-[10px] font-bold tracking-wider text-neutral-400 border-b border-white/10">
                        <tr>
                            <th class="p-4">ID & Tanggal</th>
                            <th class="p-4">Customer</th>
                            <th class="p-4">Rincian Item</th>
                            <th class="p-4">Total Belanja</th>
                            <th class="p-4">Pembayaran</th>
                            <th class="p-4">Status Pesanan</th>
                            <th class="p-4">Ekspedisi Kurir</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-white/5">
                        @forelse($orders as $ord)
                            <tr class="hover:bg-white/5 transition-colors">
                                <td class="p-4">
                                    <div class="font-mono font-bold text-amber-400">#{{ $ord->short_id }}</div>
                                    <div class="text-[10px] text-neutral-400">{{ $ord->tanggal_pesanan ? $ord->tanggal_pesanan->format('d M Y') : '-' }}</div>
                                </td>
                                <td class="p-4">
                                    <div class="font-bold text-white">{{ $ord->user->name ?? 'Customer' }}</div>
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
                                <td class="p-4 font-mono font-bold text-white text-sm">
                                    {{ $ord->formatted_total }}
                                </td>
                                <td class="p-4">
                                    @if($ord->payment)
                                        <span class="px-2.5 py-0.5 rounded text-[10px] font-bold uppercase {{ $ord->payment->status_pembayaran === 'lunas' ? 'bg-emerald-500/20 text-emerald-400 border border-emerald-500/30' : 'bg-amber-500/20 text-amber-300 border border-amber-500/30' }}">
                                            {{ $ord->payment->status_pembayaran }}
                                        </span>
                                    @else
                                        <span class="text-neutral-500">-</span>
                                    @endif
                                </td>
                                <td class="p-4">
                                    @php
                                        $ordBadge = match($ord->status) {
                                            'menunggu' => 'bg-amber-500/20 text-amber-300 border-amber-500/30',
                                            'diproses' => 'bg-blue-500/20 text-blue-300 border-blue-500/30',
                                            'dikirim' => 'bg-indigo-500/20 text-indigo-300 border-indigo-500/30',
                                            'tiba' => 'bg-purple-500/20 text-purple-300 border-purple-500/30',
                                            'selesai' => 'bg-emerald-500/20 text-emerald-300 border-emerald-500/30',
                                            default => 'bg-neutral-800 text-neutral-400',
                                        };
                                    @endphp
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider border {{ $ordBadge }}">
                                        {{ $ord->status }}
                                    </span>
                                </td>
                                <td class="p-4 text-xs font-mono">
                                    @if($ord->courier_name)
                                        <div class="text-white font-bold">{{ $ord->courier_name }}</div>
                                        <div class="text-[10px] text-amber-400">{{ $ord->tracking_number ?? 'Resi Aktif' }}</div>
                                    @else
                                        <span class="text-neutral-500 text-[11px]">Belum dikirim</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="p-8 text-center text-neutral-500">
                                    Tidak ada data pesanan pada filter ini.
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

    </div>
</div>
@endsection
