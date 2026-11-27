@extends('layouts.app')

@section('title', 'Staff Portal — Operasional, Kurir & Pemenuhan Pesanan')

@section('content')
<div class="bg-[#0e1014] min-h-screen py-10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
        
        <!-- Header Banner -->
        <div class="p-6 sm:p-8 rounded-3xl bg-gradient-to-r from-blue-950/40 via-neutral-900 to-black border border-blue-500/20 flex flex-col md:flex-row md:items-center justify-between gap-6 shadow-2xl">
            <div class="space-y-2">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-blue-500/20 text-blue-300 border border-blue-500/30 text-[10px] font-bold tracking-widest uppercase">
                    <span class="w-2 h-2 rounded-full bg-blue-400 animate-pulse"></span>
                    Portal Role: Staff Operasional & Ekspedisi Kurir
                </div>
                <h1 class="font-display text-3xl sm:text-4xl font-black text-white uppercase tracking-tight">
                    Pusat Pemenuhan Pesanan & Operasional Kurir
                </h1>
                <p class="text-xs sm:text-sm text-neutral-400">
                    Verifikasi pembayaran masuk, serahkan pesanan ke kurir, update checkpoint pelacakan paket seperti Shopee, dan konfirmasi barang telah tiba.
                </p>
            </div>
            <div class="text-xs font-mono text-neutral-400 bg-white/5 px-4 py-2 rounded-2xl border border-white/10">
                Staff: <span class="text-white font-bold">{{ Auth::user()->name }}</span>
            </div>
        </div>

        <!-- Metric Cards -->
        <div class="grid grid-cols-2 lg:grid-cols-5 gap-4">
            <div class="p-5 rounded-2xl bg-neutral-900/80 border border-white/10 space-y-1">
                <span class="text-[10px] font-bold uppercase tracking-wider text-neutral-400 block">Menunggu Bayar</span>
                <div class="font-display text-2xl font-black text-amber-400">
                    {{ $pendingOrdersCount }}
                </div>
                <span class="text-[10px] text-neutral-500">Menunggu verifikasi</span>
            </div>

            <div class="p-5 rounded-2xl bg-neutral-900/80 border border-white/10 space-y-1">
                <span class="text-[10px] font-bold uppercase tracking-wider text-neutral-400 block">Sedang Dipacking</span>
                <div class="font-display text-2xl font-black text-blue-400">
                    {{ $processingOrdersCount }}
                </div>
                <span class="text-[10px] text-neutral-500">QC & Siap dikirim</span>
            </div>

            <div class="p-5 rounded-2xl bg-neutral-900/80 border border-white/10 space-y-1">
                <span class="text-[10px] font-bold uppercase tracking-wider text-neutral-400 block">Dalam Pengiriman</span>
                <div class="font-display text-2xl font-black text-indigo-400">
                    {{ $shippedOrdersCount }}
                </div>
                <span class="text-[10px] text-neutral-500">Bersama kurir</span>
            </div>

            <div class="p-5 rounded-2xl bg-neutral-900/80 border border-white/10 space-y-1">
                <span class="text-[10px] font-bold uppercase tracking-wider text-neutral-400 block">Paket Tiba</span>
                <div class="font-display text-2xl font-black text-purple-400">
                    {{ $arrivedOrdersCount }}
                </div>
                <span class="text-[10px] text-neutral-500">Menunggu ulasan / 7 hari</span>
            </div>

            <div class="p-5 rounded-2xl bg-neutral-900/80 border border-white/10 space-y-1">
                <span class="text-[10px] font-bold uppercase tracking-wider text-neutral-400 block">Verifikasi Bayar</span>
                <div class="font-display text-2xl font-black text-emerald-400">
                    {{ $pendingPaymentsCount }}
                </div>
                <span class="text-[10px] text-neutral-500">Perlu cek mutasi</span>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            
            <!-- Column Left: Active Orders Queue (2 Cols) -->
            <div class="lg:col-span-2 space-y-6">
                <div class="p-6 sm:p-8 rounded-3xl bg-neutral-900/60 border border-white/10 space-y-5">
                    <div class="flex items-center justify-between">
                        <div>
                            <h2 class="font-display text-xl font-black text-white uppercase tracking-tight">
                                Antrean Pesanan & Pelacakan Kurir
                            </h2>
                            <p class="text-xs text-neutral-400">Perbarui perjalanan paket dan konfirmasi penerimaan kacamata oleh kurir.</p>
                        </div>
                        <span class="text-xs font-mono text-neutral-400">{{ count($activeOrders) }} Antrean Aktif</span>
                    </div>

                    <div class="space-y-5">
                        @forelse($activeOrders as $order)
                            <div class="p-5 sm:p-6 rounded-2xl bg-black/40 border border-white/5 space-y-4">
                                
                                <!-- Header info -->
                                <div class="flex flex-wrap items-center justify-between gap-2 border-b border-white/5 pb-3">
                                    <div class="flex items-center gap-3">
                                        <span class="font-mono font-bold text-amber-400 text-sm">#{{ $order->id }}</span>
                                        <div>
                                            <div class="font-semibold text-white text-xs">{{ $order->user->name ?? 'Pelanggan' }}</div>
                                            <div class="text-[10px] text-neutral-500">{{ $order->tanggal_pesanan ? $order->tanggal_pesanan->format('d M Y') : '-' }}</div>
                                        </div>
                                    </div>
                                    <div class="flex items-center gap-2">
                                        @php
                                            $badgeClass = match($order->status) {
                                                'menunggu' => 'bg-amber-500/20 text-amber-300 border-amber-500/30',
                                                'diproses' => 'bg-blue-500/20 text-blue-300 border-blue-500/30',
                                                'dikirim' => 'bg-indigo-500/20 text-indigo-300 border-indigo-500/30',
                                                'tiba' => 'bg-purple-500/20 text-purple-300 border-purple-500/30',
                                                'selesai' => 'bg-emerald-500/20 text-emerald-300 border-emerald-500/30',
                                                default => 'bg-neutral-800 text-neutral-400 border-white/10',
                                            };
                                        @endphp
                                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider border {{ $badgeClass }}">
                                            Status: {{ $order->status }}
                                        </span>
                                        <span class="font-mono font-bold text-white text-xs">{{ $order->formatted_total }}</span>
                                    </div>
                                </div>

                                <!-- Ordered Items -->
                                <div class="text-xs space-y-1 text-neutral-300 bg-neutral-950/40 p-3 rounded-xl border border-white/5">
                                    @foreach($order->orderDetails as $det)
                                        <div class="flex justify-between items-center text-[11px]">
                                            <span>
                                                <strong class="text-white">{{ $det->jumlah }}x</strong> {{ $det->product->nama_produk ?? 'Kacamata' }}
                                            </span>
                                            <span class="font-mono text-neutral-400">{{ $det->formatted_subtotal }}</span>
                                        </div>
                                    @endforeach
                                </div>

                                <!-- Shipping, Courier & Delivery Address -->
                                <div class="p-3.5 rounded-xl bg-neutral-900/80 border border-white/5 text-[11px] space-y-1.5">
                                    <div class="flex flex-wrap justify-between items-center text-neutral-400 gap-2">
                                        <div>
                                            Kurir: <strong class="text-white font-mono">{{ $order->courier_name }}</strong>
                                            @if($order->tracking_number)
                                                <span class="text-neutral-500">• Resi:</span>
                                                <span class="text-amber-400 font-mono font-bold">{{ $order->tracking_number }}</span>
                                            @endif
                                        </div>
                                        <div>
                                            Ongkir: <strong class="text-emerald-400">{{ $order->formatted_ongkir }}</strong>
                                        </div>
                                    </div>
                                    <div class="text-neutral-300">
                                        <span class="text-neutral-500 font-bold uppercase text-[9px] block">Alamat Tujuan Pengiriman:</span>
                                        {{ $order->alamat_pengiriman ?? 'Alamat tercatat pada instruksi' }}
                                    </div>
                                </div>

                                <!-- Shopee-like Courier Action Panel -->
                                <div class="pt-2 border-t border-white/5 space-y-3">
                                    
                                    <!-- Case 1: Status Menunggu -->
                                    @if($order->status === 'menunggu')
                                        <div class="flex items-center justify-between text-xs">
                                            <span class="text-amber-400 text-[11px]">⏳ Menunggu pembayaran sebelum dikemas.</span>
                                            <form action="{{ route('staff.orders.status', $order->id) }}" method="POST">
                                                @csrf
                                                <input type="hidden" name="status" value="diproses">
                                                <button type="submit" class="px-3.5 py-1.5 rounded-full bg-blue-500 hover:bg-blue-400 text-white font-bold text-[10px] uppercase tracking-wider transition-all">
                                                    Mulai Packing Gudang &rarr;
                                                </button>
                                            </form>
                                        </div>

                                    <!-- Case 2: Status Diproses -> Dispatch to Courier with Resi -->
                                    @elseif($order->status === 'diproses')
                                        <div class="p-3.5 rounded-xl bg-blue-500/10 border border-blue-500/20 space-y-2">
                                            <div class="text-xs font-bold text-blue-300">📦 Kacamata Siap Kirim — Serahkan ke Kurir Ekspedisi:</div>
                                            <form action="{{ route('staff.orders.ship', $order->id) }}" method="POST" class="flex flex-wrap items-center gap-2">
                                                @csrf
                                                <select name="courier" class="px-3 py-1.5 rounded-lg bg-black/60 border border-white/10 text-white text-xs focus:outline-none focus:border-amber-400">
                                                    <option value="J&T Express" {{ $order->courier_name === 'J&T Express' ? 'selected' : '' }}>J&T Express</option>
                                                    <option value="SiCepat Express" {{ $order->courier_name === 'SiCepat Express' ? 'selected' : '' }}>SiCepat Express</option>
                                                    <option value="Optify Express" {{ $order->courier_name === 'Optify Express' ? 'selected' : '' }}>Optify Express</option>
                                                    <option value="JNE Reguler" {{ $order->courier_name === 'JNE Reguler' ? 'selected' : '' }}>JNE Reguler</option>
                                                </select>
                                                <input type="text" 
                                                       name="tracking_number" 
                                                       value="{{ $order->tracking_number }}" 
                                                       placeholder="Nomor Resi (Opsional, auto)" 
                                                       class="flex-1 min-w-[140px] px-3 py-1.5 rounded-lg bg-black/60 border border-white/10 text-white font-mono text-xs focus:outline-none focus:border-amber-400">
                                                <button type="submit" class="px-4 py-1.5 rounded-lg bg-indigo-500 hover:bg-indigo-400 text-white font-bold text-xs uppercase tracking-wider transition-all shadow-md">
                                                    Kirim Paket &rarr;
                                                </button>
                                            </form>
                                        </div>

                                    <!-- Case 3: Status Dikirim -> Live Location Update & Confirm Arrival by Courier -->
                                    @elseif($order->status === 'dikirim')
                                        <div class="space-y-3">
                                            <!-- Update tracking checkpoint -->
                                            <div class="p-3.5 rounded-xl bg-neutral-900/90 border border-white/10 space-y-2">
                                                <div class="text-[11px] font-bold text-neutral-300 flex items-center justify-between">
                                                    <span>📍 Update Posisi Paket Terkini (Shopee Tracking)</span>
                                                    <span class="font-mono text-[10px] text-amber-400">{{ $order->courier_name }} ({{ $order->tracking_number }})</span>
                                                </div>
                                                <form action="{{ route('staff.orders.checkpoint', $order->id) }}" method="POST" class="flex flex-wrap gap-2">
                                                    @csrf
                                                    <input type="text" name="title" placeholder="Status (misal: Sedang Transit di Hub Sortir)" required class="w-full sm:w-1/3 px-3 py-1.5 rounded-lg bg-black/60 border border-white/10 text-white text-xs">
                                                    <input type="text" name="desc" placeholder="Rincian (misal: Paket diteruskan ke kurir pengantar terdekat)" required class="flex-1 px-3 py-1.5 rounded-lg bg-black/60 border border-white/10 text-white text-xs">
                                                    <button type="submit" class="px-3.5 py-1.5 rounded-lg bg-white/10 hover:bg-white/20 text-white font-bold text-xs">
                                                        + Update Posisi
                                                    </button>
                                                </form>
                                            </div>

                                            <!-- Courier arrival confirmation button -->
                                            <div class="flex items-center justify-between gap-3 pt-1">
                                                <span class="text-[11px] text-neutral-400">Paket sedang diantar kurir ke alamat pelanggan.</span>
                                                <form action="{{ route('staff.orders.confirmArrival', $order->id) }}" method="POST">
                                                    @csrf
                                                    <button type="submit" class="px-4 py-2 rounded-full bg-purple-500 hover:bg-purple-400 text-white font-bold text-xs uppercase tracking-wider transition-all shadow-lg flex items-center gap-2">
                                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                                        <span>✓ Konfirmasi Kurir: Paket Telah Sampai</span>
                                                    </button>
                                                </form>
                                            </div>
                                        </div>

                                    <!-- Case 4: Status Tiba -> Awaiting Customer Completion or 1-Week Auto Complete -->
                                    @elseif($order->status === 'tiba')
                                        <div class="p-4 rounded-xl bg-purple-500/10 border border-purple-500/20 space-y-3">
                                            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                                                <div>
                                                    <div class="text-xs font-bold text-purple-300">
                                                        ✓ Paket Telah Sampai ke Penerima (Dikonfirmasi Kurir)
                                                    </div>
                                                    <div class="text-[11px] text-neutral-400 mt-0.5">
                                                        Waktu Tiba: {{ $order->arrived_at ? $order->arrived_at->format('d M Y, H:i') : '-' }} • Countdown otomatis selesai: <strong class="text-amber-400">{{ $order->days_until_auto_complete }} hari lagi</strong>.
                                                    </div>
                                                </div>

                                                <!-- Simulation button for university presentation -->
                                                <form action="{{ route('staff.orders.simulateTimeout', $order->id) }}" method="POST">
                                                    @csrf
                                                    <button type="submit" title="Simulasikan 7 hari lewat agar pesanan otomatis selesai tanpa menunggu kalender" class="px-3 py-1.5 rounded-full bg-amber-400/20 hover:bg-amber-400/30 border border-amber-400/40 text-amber-300 text-[10px] font-bold uppercase tracking-wider transition-all">
                                                        ⚡ Simulasikan 7 Hari Lewat (Auto-Complete)
                                                    </button>
                                                </form>
                                            </div>
                                        </div>
                                    @endif

                                </div>

                            </div>
                        @empty
                            <div class="text-center py-12 text-neutral-500">
                                Tidak ada antrean pesanan aktif saat ini. Semua pesanan telah diproses.
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>

            <!-- Column Right: Fast Payment Verification & Low Stock Alert -->
            <div class="space-y-6">
                
                <!-- Pending Payment Verification -->
                <div class="p-6 rounded-3xl bg-neutral-900/60 border border-white/10 space-y-4">
                    <div class="flex items-center justify-between">
                        <h3 class="font-display text-base font-black text-white uppercase">
                            Verifikasi Pembayaran
                        </h3>
                        <span class="text-[10px] px-2 py-0.5 rounded-full bg-amber-400/20 text-amber-300 font-bold">
                            {{ count($pendingPayments) }} Menunggu
                        </span>
                    </div>
                    <p class="text-xs text-neutral-400">Verifikasi bukti transfer dari customer agar pesanan dapat segera dipacking.</p>

                    <div class="space-y-3">
                        @forelse($pendingPayments as $pay)
                            <div class="p-3.5 rounded-2xl bg-black/40 border border-white/5 space-y-2 text-xs">
                                <div class="flex justify-between items-center">
                                    <span class="font-bold text-white">Order #{{ $pay->order_id }}</span>
                                    <span class="font-mono text-amber-400 font-bold">{{ $pay->formatted_jumlah }}</span>
                                </div>
                                <div class="text-[11px] text-neutral-400">
                                    Metode: <strong class="text-white">{{ $pay->metode_pembayaran }}</strong>
                                </div>
                                <form action="{{ route('staff.payments.verify', $pay->id) }}" method="POST" class="pt-1">
                                    @csrf
                                    <button type="submit" class="w-full py-2 rounded-lg bg-emerald-500/20 hover:bg-emerald-500/30 border border-emerald-500/40 text-emerald-300 font-bold text-[10px] uppercase tracking-wider transition-all text-center">
                                        ✓ Konfirmasi Pembayaran Lunas
                                    </button>
                                </form>
                            </div>
                        @empty
                            <div class="text-center py-6 text-neutral-500 text-xs">
                                Tidak ada pembayaran yang menunggu verifikasi.
                            </div>
                        @endforelse
                    </div>
                </div>

                <!-- Low Stock Inventory Alert -->
                <div class="p-6 rounded-3xl bg-neutral-900/60 border border-white/10 space-y-4">
                    <h3 class="font-display text-base font-black text-white uppercase flex items-center gap-2">
                        <span class="w-2 h-2 rounded-full bg-red-400 animate-pulse"></span>
                        Stok Kacamata Menipis
                    </h3>
                    <p class="text-xs text-neutral-400">Kacamata dengan stok di bawah 20 unit untuk diinformasikan ke gudang.</p>

                    <div class="space-y-2">
                        @forelse($lowStockProducts as $low)
                            <div class="p-3 rounded-xl bg-black/40 border border-white/5 flex items-center justify-between text-xs">
                                <div>
                                    <div class="font-bold text-white truncate max-w-[150px]">{{ $low->nama_produk }}</div>
                                    <div class="text-[10px] font-mono text-neutral-400">{{ $low->formatted_harga }}</div>
                                </div>
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-red-500/20 text-red-400 border border-red-500/30">
                                    Sisa {{ $low->stok }}
                                </span>
                            </div>
                        @empty
                            <div class="text-center py-4 text-neutral-500 text-xs">
                                Semua stok produk berada di batas aman.
                            </div>
                        @endforelse
                    </div>
                </div>

            </div>

        </div>

    </div>
</div>
@endsection
