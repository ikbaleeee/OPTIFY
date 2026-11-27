@extends('layouts.app')

@section('title', 'Pesanan Saya — Akun Pelanggan OPTIFY')

@section('content')
<div class="bg-[#0e1014] min-h-screen py-10">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
        
        <!-- Customer Profile Card -->
        <div class="p-6 sm:p-8 rounded-3xl bg-neutral-900/80 border border-white/10 flex flex-col sm:flex-row sm:items-center justify-between gap-6 shadow-2xl backdrop-blur-md">
            <div class="flex items-center gap-4">
                <div class="w-16 h-16 rounded-2xl bg-amber-400/10 text-amber-400 border border-amber-400/20 flex items-center justify-center font-display text-2xl font-black">
                    {{ strtoupper(substr($user->name, 0, 1)) }}
                </div>
                <div>
                    <div class="inline-flex items-center gap-2 px-2.5 py-0.5 rounded-full bg-emerald-500/20 text-emerald-300 border border-emerald-500/30 text-[10px] font-bold uppercase tracking-wider mb-1">
                        Pelanggan Terverifikasi
                    </div>
                    <h1 class="font-display text-2xl sm:text-3xl font-black text-white uppercase tracking-tight">
                        {{ $user->name }}
                    </h1>
                    <p class="text-xs text-neutral-400">{{ $user->email }}</p>
                </div>
            </div>

            <!-- Fast Stats -->
            <div class="flex items-center gap-6 border-t sm:border-t-0 sm:border-l border-white/10 pt-4 sm:pt-0 sm:pl-6 text-xs">
                <div>
                    <span class="text-neutral-500 block text-[10px] uppercase font-bold tracking-wider">Pesanan Aktif</span>
                    <span class="font-display text-xl font-black text-amber-400">{{ $activeOrdersCount }}</span>
                </div>
                <div>
                    <span class="text-neutral-500 block text-[10px] uppercase font-bold tracking-wider">Total Belanja</span>
                    <span class="font-display text-xl font-black text-white">Rp {{ number_format((float) $totalSpent, 0, ',', '.') }}</span>
                </div>
            </div>
        </div>

        <!-- Orders Section -->
        <div class="space-y-6">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="font-display text-xl sm:text-2xl font-black text-white uppercase tracking-tight">
                        Riwayat Pesanan Kacamata
                    </h2>
                    <p class="text-xs text-neutral-400">Pantau proses perakitan lensa, pengiriman, dan faktur pembayaran Anda.</p>
                </div>
                <a href="{{ route('products.index') }}" class="px-5 py-2.5 rounded-full bg-white text-black hover:bg-amber-400 text-xs font-bold uppercase tracking-wider transition-all">
                    + Belanja Lagi
                </a>
            </div>

            <div class="space-y-4">
                @forelse($orders as $order)
                    <div class="p-6 rounded-3xl bg-neutral-900/60 border border-white/10 hover:border-amber-400/40 transition-all space-y-4">
                        <!-- Order Top Header -->
                        <div class="flex flex-wrap items-center justify-between gap-4 pb-4 border-b border-white/10 text-xs">
                            <div class="flex items-center gap-4">
                                <span class="px-3 py-1 rounded-full bg-white/10 font-mono font-bold text-amber-400">
                                    Pesanan #{{ strtoupper(substr($order->id, 0, 8)) }}
                                </span>
                                <span class="text-neutral-400">
                                    Tanggal: <strong class="text-white">{{ $order->tanggal_pesanan ? $order->tanggal_pesanan->format('d F Y') : '-' }}</strong>
                                </span>
                            </div>

                            <div class="flex items-center gap-3">
                                <!-- Order Status -->
                                @php
                                    $statusStyle = match($order->status) {
                                        'menunggu' => 'bg-amber-500/20 text-amber-300 border-amber-500/30',
                                        'diproses' => 'bg-blue-500/20 text-blue-300 border-blue-500/30',
                                        'dikirim' => 'bg-indigo-500/20 text-indigo-300 border-indigo-500/30',
                                        'selesai' => 'bg-emerald-500/20 text-emerald-300 border-emerald-500/30',
                                        default => 'bg-neutral-800 text-neutral-400 border-white/10',
                                    };
                                @endphp
                                <span class="px-3 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider border {{ $statusStyle }}">
                                    {{ $order->status }}
                                </span>

                                <!-- Payment Status -->
                                @if($order->payment && $order->payment->status_pembayaran === 'lunas')
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider bg-emerald-500/20 text-emerald-400 border border-emerald-500/30">
                                        ✓ Lunas
                                    </span>
                                @else
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider bg-amber-500/20 text-amber-300 border border-amber-500/30">
                                        Belum Bayar
                                    </span>
                                @endif
                            </div>
                        </div>

                        <!-- Product Items Details -->
                        <div class="divide-y divide-white/5">
                            @foreach($order->orderDetails as $detail)
                                <div class="py-3 flex items-center justify-between gap-4">
                                    <div class="flex items-center gap-4">
                                        <div class="w-16 h-16 rounded-xl bg-neutral-950 overflow-hidden shrink-0 border border-white/10">
                                            @if($detail->product)
                                                <img src="{{ $detail->product->image_url }}" alt="{{ $detail->product->nama_produk }}" class="w-full h-full object-cover">
                                            @else
                                                <div class="w-full h-full flex items-center justify-center text-neutral-600 text-xs font-mono">OPTIFY</div>
                                            @endif
                                        </div>
                                        <div>
                                            <h4 class="font-bold text-white text-sm">
                                                {{ $detail->product->nama_produk ?? 'Kacamata Optify' }}
                                            </h4>
                                            <div class="text-xs text-neutral-400 mt-0.5">
                                                {{ $detail->jumlah }} unit &times; {{ $detail->formatted_harga }}
                                            </div>
                                        </div>
                                    </div>

                                    <div class="text-right">
                                        <span class="font-mono font-bold text-white text-sm">
                                            {{ $detail->formatted_subtotal }}
                                        </span>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <!-- Order Bottom Summary & Actions -->
                        <div class="pt-4 border-t border-white/10 flex flex-wrap items-center justify-between gap-4">
                            <div class="text-xs text-neutral-400">
                                Metode Pembayaran: <strong class="text-white">{{ $order->payment->metode_pembayaran ?? 'Transfer Bank' }}</strong>
                            </div>

                            <div class="flex items-center gap-4">
                                <div class="text-right">
                                    <span class="text-[10px] uppercase font-bold tracking-wider text-neutral-500 block">Total Pesanan</span>
                                    <span class="font-display text-xl font-black text-amber-400">
                                        {{ $order->formatted_total }}
                                    </span>
                                </div>
                                <a href="{{ route('customer.orders.show', $order->id) }}" class="px-5 py-2.5 rounded-full bg-white text-black hover:bg-amber-400 font-extrabold text-xs uppercase tracking-wider transition-all">
                                    Rincian & Faktur &rarr;
                                </a>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="p-12 text-center rounded-3xl bg-neutral-900/40 border border-white/10 space-y-4">
                        <div class="w-16 h-16 mx-auto rounded-full bg-white/5 flex items-center justify-center text-neutral-400">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                        </div>
                        <h3 class="font-display text-lg font-bold text-white uppercase">Belum Ada Pesanan</h3>
                        <p class="text-xs text-neutral-400 max-w-sm mx-auto">
                            Anda belum pernah melakukan pemesanan kacamata. Jelajahi katalog kacamata pintar dan optik presisi kami sekarang.
                        </p>
                        <div>
                            <a href="{{ route('products.index') }}" class="inline-flex px-6 py-3 rounded-full bg-amber-400 text-black font-extrabold text-xs uppercase tracking-wider hover:bg-amber-300 transition-all">
                                Mulai Belanja Sekarang &rarr;
                            </a>
                        </div>
                    </div>
                @endforelse
            </div>

            <div>
                {{ $orders->links() }}
            </div>
        </div>

    </div>
</div>
@endsection
