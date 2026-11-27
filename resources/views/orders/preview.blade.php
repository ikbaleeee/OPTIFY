@extends('layouts.app')

@section('title', 'Database & Transaction Overview — Progres 1')

@section('content')

    <!-- Banner -->
    <section class="bg-[#12151a] border-b border-white/10 py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-6">
                <div>
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-emerald-500/20 text-emerald-400 border border-emerald-500/30 text-[11px] font-bold uppercase tracking-wider mb-2">
                        <span class="w-2 h-2 rounded-full bg-emerald-400 animate-ping"></span>
                        PostgreSQL Database Connected
                    </div>
                    <h1 class="font-display text-3xl sm:text-4xl font-black text-white uppercase tracking-tight">
                        Database & Relasi Transaksi (Progres 1)
                    </h1>
                    <p class="text-xs sm:text-sm text-neutral-400 mt-1 max-w-2xl leading-relaxed">
                        Halaman demonstrasi struktur database PostgreSQL yang telah dibuat (Users, Products, Orders, Order Details, Payments) tanpa modifikasi/penambahan skema tabel.
                    </p>
                </div>

                <div class="flex items-center gap-3">
                    <a href="{{ route('products.index') }}" class="px-5 py-2.5 rounded-full bg-white text-black text-xs font-bold uppercase tracking-wider hover:bg-amber-400 transition-all">
                        Katalog Produk &rarr;
                    </a>
                </div>
            </div>

            <!-- Stats Bar -->
            <div class="grid grid-cols-2 sm:grid-cols-5 gap-4 mt-8 pt-8 border-t border-white/10">
                <div class="p-4 rounded-xl bg-white/5 border border-white/5">
                    <span class="text-[10px] uppercase font-bold tracking-wider text-neutral-400 block">Tabel users</span>
                    <span class="font-display text-2xl font-black text-white">{{ \App\Models\User::count() }}</span>
                    <span class="text-[10px] text-neutral-500 block">Admin & Customer</span>
                </div>
                <div class="p-4 rounded-xl bg-white/5 border border-white/5">
                    <span class="text-[10px] uppercase font-bold tracking-wider text-neutral-400 block">Tabel products</span>
                    <span class="font-display text-2xl font-black text-amber-400">{{ \App\Models\Product::count() }}</span>
                    <span class="text-[10px] text-neutral-500 block">Kacamata Aktif</span>
                </div>
                <div class="p-4 rounded-xl bg-white/5 border border-white/5">
                    <span class="text-[10px] uppercase font-bold tracking-wider text-neutral-400 block">Tabel orders</span>
                    <span class="font-display text-2xl font-black text-white">{{ \App\Models\Order::count() }}</span>
                    <span class="text-[10px] text-neutral-500 block">Pesanan</span>
                </div>
                <div class="p-4 rounded-xl bg-white/5 border border-white/5">
                    <span class="text-[10px] uppercase font-bold tracking-wider text-neutral-400 block">Tabel order_details</span>
                    <span class="font-display text-2xl font-black text-white">{{ \App\Models\OrderDetail::count() }}</span>
                    <span class="text-[10px] text-neutral-500 block">Item Terkait</span>
                </div>
                <div class="col-span-2 sm:col-span-1 p-4 rounded-xl bg-white/5 border border-white/5">
                    <span class="text-[10px] uppercase font-bold tracking-wider text-neutral-400 block">Tabel payments</span>
                    <span class="font-display text-2xl font-black text-emerald-400">{{ \App\Models\Payment::count() }}</span>
                    <span class="text-[10px] text-neutral-500 block">Riwayat Bayar</span>
                </div>
            </div>
        </div>
    </section>

    <!-- Main Container -->
    <section class="py-12 bg-[#0e1014]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12">

            <!-- Relasi Diagram Penjelasan -->
            <div class="p-6 rounded-2xl bg-neutral-900/70 border border-white/10 space-y-3">
                <h3 class="text-xs font-bold uppercase tracking-widest text-amber-400">
                    Arsitektur Relasi Database (PostgreSQL)
                </h3>
                <div class="flex flex-wrap items-center gap-3 text-xs font-mono text-neutral-300">
                    <span class="px-3 py-1.5 rounded-lg bg-black border border-white/15">users (1)</span>
                    <span class="text-amber-400">&harr; hasMany &harr;</span>
                    <span class="px-3 py-1.5 rounded-lg bg-black border border-white/15">orders (N)</span>
                    <span class="text-amber-400">&harr; hasMany &harr;</span>
                    <span class="px-3 py-1.5 rounded-lg bg-black border border-white/15">order_details (N)</span>
                    <span class="text-amber-400">&harr; belongsTo &harr;</span>
                    <span class="px-3 py-1.5 rounded-lg bg-black border border-white/15">products (1)</span>
                </div>
                <div class="text-[11px] text-neutral-400">
                    Dan relasi <code class="text-neutral-300">orders (1) &harr; hasMany &harr; payments (N)</code> untuk pelacakan metode & status pembayaran.
                </div>
            </div>

            <!-- Orders List with Details and Payments -->
            <div class="space-y-6">
                <h2 class="font-display text-xl sm:text-2xl font-black text-white uppercase tracking-tight">
                    Data Transaksi (Orders & Payments)
                </h2>

                @forelse($orders as $order)
                    <div class="rounded-2xl bg-neutral-900/60 border border-white/10 overflow-hidden">
                        <!-- Order Header -->
                        <div class="p-5 bg-white/5 border-b border-white/10 flex flex-wrap items-center justify-between gap-4 text-xs">
                            <div class="flex items-center gap-4">
                                <span class="px-2.5 py-1 rounded bg-amber-400/20 text-amber-300 font-mono font-bold">
                                    Order #{{ $order->id }}
                                </span>
                                <div>
                                    <span class="text-neutral-400">Customer: </span>
                                    <span class="text-white font-semibold">{{ $order->user->name ?? 'User #' . $order->user_id }}</span>
                                    <span class="text-neutral-500">({{ $order->user->email ?? '-' }})</span>
                                </div>
                            </div>
                            <div class="flex items-center gap-4">
                                <div>
                                    <span class="text-neutral-400">Tanggal: </span>
                                    <span class="text-white font-medium">{{ $order->tanggal_pesanan ? $order->tanggal_pesanan->format('d M Y') : '-' }}</span>
                                </div>
                                <span class="px-2.5 py-1 rounded-full uppercase font-bold text-[10px] tracking-wider {{ $order->status === 'selesai' ? 'bg-emerald-500/20 text-emerald-400' : 'bg-amber-500/20 text-amber-300' }}">
                                    {{ $order->status }}
                                </span>
                            </div>
                        </div>

                        <!-- Order Items (order_details) -->
                        <div class="p-6 space-y-4">
                            <h4 class="text-[11px] font-bold uppercase tracking-wider text-neutral-400">
                                Rincian Item Pesanan (Tabel order_details)
                            </h4>
                            <div class="divide-y divide-white/5 text-xs">
                                @foreach($order->orderDetails as $detail)
                                    <div class="py-3 flex items-center justify-between gap-4">
                                        <div class="flex items-center gap-3">
                                            <span class="w-6 h-6 rounded bg-neutral-800 flex items-center justify-center font-mono text-[10px] text-neutral-300">
                                                {{ $loop->iteration }}
                                            </span>
                                            <div>
                                                <div class="font-bold text-white">{{ $detail->product->nama_produk ?? 'Produk ID ' . $detail->product_id }}</div>
                                                <div class="text-[11px] text-neutral-400">
                                                    {{ $detail->jumlah }} x {{ $detail->formatted_harga }}
                                                </div>
                                            </div>
                                        </div>
                                        <div class="font-mono font-bold text-neutral-200">
                                            {{ $detail->formatted_subtotal }}
                                        </div>
                                    </div>
                                @endforeach
                            </div>

                            <!-- Total & Payment Details -->
                            <div class="pt-4 border-t border-white/10 flex flex-wrap items-center justify-between gap-4">
                                <div>
                                    <span class="text-[11px] text-neutral-400 uppercase tracking-wider block">Informasi Pembayaran (Tabel payments)</span>
                                    @if($order->payment)
                                        <div class="text-xs text-neutral-300 mt-1 flex items-center gap-2">
                                            <span class="font-semibold text-white">{{ $order->payment->metode_pembayaran }}</span>
                                            <span>•</span>
                                            <span class="text-emerald-400 font-bold uppercase text-[10px]">{{ $order->payment->status_pembayaran }}</span>
                                            <span>•</span>
                                            <span class="text-neutral-400 text-[11px]">{{ $order->payment->tanggal_pembayaran ? $order->payment->tanggal_pembayaran->format('d M Y') : '-' }}</span>
                                        </div>
                                    @else
                                        <span class="text-xs text-neutral-500 italic">Belum ada riwayat pembayaran</span>
                                    @endif
                                </div>

                                <div class="text-right">
                                    <span class="text-[10px] uppercase font-bold tracking-wider text-neutral-400 block">Total Pesanan</span>
                                    <span class="font-display text-xl font-black text-amber-400">
                                        {{ $order->formatted_total }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-12 text-neutral-400 bg-neutral-900/40 rounded-2xl border border-white/5">
                        Belum ada order di tabel database.
                    </div>
                @endforelse
            </div>

            <!-- Raw Database Inspection Tabs -->
            <div class="space-y-4 pt-6 border-t border-white/10">
                <div class="flex items-center justify-between">
                    <div>
                        <h3 class="font-display text-xl font-bold text-white uppercase tracking-tight">
                            Semua Data Produk (Tabel products)
                        </h3>
                        <p class="text-xs text-neutral-400">Seluruh data yang tersimpan di database PostgreSQL lokal.</p>
                    </div>
                    <span class="text-xs font-mono text-neutral-400">Total: {{ \App\Models\Product::count() }} Baris</span>
                </div>

                <div class="overflow-x-auto rounded-2xl border border-white/10 bg-neutral-900/60">
                    <table class="w-full text-left text-xs text-neutral-300">
                        <thead class="bg-black/40 text-[10px] uppercase font-bold tracking-wider text-neutral-400 border-b border-white/10">
                            <tr>
                                <th class="p-4">ID</th>
                                <th class="p-4">Nama Produk</th>
                                <th class="p-4">Deskripsi</th>
                                <th class="p-4">Harga (Rp)</th>
                                <th class="p-4">Stok</th>
                                <th class="p-4 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-white/5">
                            @foreach(\App\Models\Product::all() as $p)
                                <tr class="hover:bg-white/5">
                                    <td class="p-4 font-mono font-bold text-amber-400">#{{ $p->id }}</td>
                                    <td class="p-4 font-semibold text-white">{{ $p->nama_produk }}</td>
                                    <td class="p-4 max-w-xs truncate text-neutral-400">{{ $p->deskripsi }}</td>
                                    <td class="p-4 font-mono font-bold text-neutral-200">{{ $p->formatted_harga }}</td>
                                    <td class="p-4">
                                        <span class="px-2 py-0.5 rounded text-[10px] font-bold {{ $p->stok > 10 ? 'bg-emerald-500/20 text-emerald-400' : 'bg-red-500/20 text-red-400' }}">
                                            {{ $p->stok }}
                                        </span>
                                    </td>
                                    <td class="p-4 text-right">
                                        <a href="{{ route('products.show', $p->id) }}" class="text-amber-400 hover:text-amber-300 font-bold uppercase text-[10px]">
                                            Lihat &rarr;
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </section>

@endsection
