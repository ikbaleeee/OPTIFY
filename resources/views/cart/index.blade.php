@extends('layouts.app')

@section('title', 'Keranjang Belanja — OPTIFY')

@section('content')
<section class="py-12 bg-[#0e1014] min-h-[75vh]">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
        
        <div>
            <span class="text-xs font-bold uppercase tracking-[0.3em] text-amber-400">
                KERANJANG BELANJA
            </span>
            <h1 class="font-display text-3xl sm:text-4xl font-black text-white uppercase tracking-tight">
                Koleksi Pilihan Anda
            </h1>
        </div>

        @if(count($cart) > 0)
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 items-start">
                
                <!-- Items Table (2 Columns) -->
                <div class="lg:col-span-2 space-y-4">
                    <div class="bg-neutral-900/70 border border-white/10 rounded-3xl p-6 divide-y divide-white/5 space-y-4 shadow-xl">
                        @foreach($cart as $id => $item)
                            <div class="pt-4 first:pt-0 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                                <div class="flex items-center gap-4">
                                    <div class="w-20 h-20 rounded-2xl bg-neutral-950 overflow-hidden shrink-0 border border-white/10">
                                        <img src="{{ $item['image'] ?? 'https://images.unsplash.com/photo-1572635196237-14b3f281503f?auto=format&fit=crop&w=500&q=80' }}" 
                                             alt="{{ $item['nama'] }}" 
                                             class="w-full h-full object-cover">
                                    </div>
                                    <div>
                                        <h3 class="font-display text-base font-bold text-white uppercase">
                                            <a href="{{ route('products.show', $id) }}" class="hover:text-amber-400 transition-colors">
                                                {{ $item['nama'] }}
                                            </a>
                                        </h3>
                                        <div class="font-mono text-xs text-amber-400 font-bold mt-1">
                                            Rp {{ number_format((float) $item['harga'], 0, ',', '.') }}
                                        </div>
                                    </div>
                                </div>

                                <div class="flex items-center justify-between sm:justify-end gap-6">
                                    <!-- Quantity form -->
                                    <form action="{{ route('cart.update') }}" method="POST" class="flex items-center border border-white/15 rounded-full bg-white/5 px-2 py-1">
                                        @csrf
                                        <input type="hidden" name="product_id" value="{{ $id }}">
                                        <input type="number" name="jumlah" value="{{ $item['jumlah'] }}" min="1" max="99" 
                                               onchange="this.form.submit()" 
                                               class="w-12 bg-transparent text-center font-bold text-white text-xs focus:outline-none">
                                    </form>

                                    <!-- Subtotal -->
                                    <div class="font-mono text-sm font-bold text-white min-w-[100px] text-right">
                                        Rp {{ number_format((float) $item['harga'] * $item['jumlah'], 0, ',', '.') }}
                                    </div>

                                    <!-- Remove -->
                                    <form action="{{ route('cart.remove') }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="product_id" value="{{ $id }}">
                                        <button type="submit" class="text-neutral-400 hover:text-red-400 p-1" title="Hapus item">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div class="flex justify-between items-center px-2">
                        <a href="{{ route('products.index') }}" class="text-xs text-neutral-400 hover:text-white uppercase font-bold tracking-wider">
                            &larr; Lanjut Belanja
                        </a>
                        <form action="{{ route('cart.clear') }}" method="POST">
                            @csrf
                            <button type="submit" class="text-xs text-red-400 hover:text-red-300 font-semibold">
                                Kosongkan Keranjang
                            </button>
                        </form>
                    </div>
                </div>

                <!-- Order Summary Card (1 Column) -->
                <div class="bg-neutral-900/80 border border-white/10 rounded-3xl p-6 sm:p-8 space-y-6 shadow-2xl backdrop-blur-md">
                    <h2 class="font-display text-lg font-black text-white uppercase tracking-tight">
                        Ringkasan Belanja
                    </h2>

                    <div class="space-y-3 text-xs divide-y divide-white/5">
                        <div class="flex justify-between items-center text-neutral-300 pt-2">
                            <span>Total Item ({{ array_sum(array_column($cart, 'jumlah')) }})</span>
                            <span class="font-mono font-bold text-white">Rp {{ number_format((float) $totalPrice, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between items-center text-neutral-300 pt-3">
                            <span>Pengiriman</span>
                            @if($totalPrice >= 1000000)
                                <span class="text-emerald-400 font-bold uppercase text-[11px]">Gratis Ongkir</span>
                            @else
                                <span class="text-amber-400 font-medium text-[11px]">Sesuai Jarak Alamat</span>
                            @endif
                        </div>
                        @if($totalPrice < 1000000)
                            <div class="p-3 rounded-xl bg-amber-400/10 border border-amber-400/20 text-[11px] text-amber-300 space-y-1">
                                <div class="flex justify-between font-bold">
                                    <span>Tambah Rp {{ number_format(1000000 - $totalPrice, 0, ',', '.') }} lagi</span>
                                    <span>Gratis Ongkir</span>
                                </div>
                                <div class="w-full bg-black/50 h-1.5 rounded-full overflow-hidden">
                                    <div class="bg-amber-400 h-full rounded-full" style="width: {{ min(100, ($totalPrice / 1000000) * 100) }}%"></div>
                                </div>
                            </div>
                        @endif
                        <div class="flex justify-between items-center text-neutral-300 pt-3">
                            <span>Proteksi Kemasan & Hardcase</span>
                            <span class="text-emerald-400 font-bold uppercase text-[11px]">Termasuk</span>
                        </div>
                        <div class="flex justify-between items-center pt-4 text-base font-bold text-white">
                            <span>Subtotal Belanja</span>
                            <span class="font-display text-xl font-black text-amber-400">
                                Rp {{ number_format((float) $totalPrice, 0, ',', '.') }}
                            </span>
                        </div>
                    </div>

                    <!-- Checkout Button -->
                    @auth
                        <a href="{{ route('checkout.index') }}" 
                           class="block text-center w-full py-4 rounded-full bg-white text-black hover:bg-amber-400 font-extrabold text-xs uppercase tracking-widest transition-all duration-300 transform hover:scale-[1.02] shadow-xl">
                            Lanjut ke Checkout &rarr;
                        </a>
                    @else
                        <a href="{{ route('checkout.index') }}" 
                           class="block text-center w-full py-4 rounded-full bg-amber-400 text-black hover:bg-amber-300 font-extrabold text-xs uppercase tracking-widest transition-all duration-300 transform hover:scale-[1.02] shadow-xl">
                            Login untuk Memesan &rarr;
                        </a>
                        <p class="text-[11px] text-center text-neutral-400 italic">
                            * Anda harus masuk (login) terlebih dahulu sebelum dapat menyelesaikan pesanan.
                        </p>
                    @endauth
                </div>

            </div>
        @else
            <!-- Empty Cart -->
            <div class="p-16 text-center rounded-3xl bg-neutral-900/40 border border-white/10 space-y-4">
                <div class="w-16 h-16 mx-auto rounded-full bg-white/5 flex items-center justify-center text-neutral-400">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                </div>
                <h3 class="font-display text-xl font-black text-white uppercase">Keranjang Anda Masih Kosong</h3>
                <p class="text-xs text-neutral-400 max-w-sm mx-auto">
                    Koleksi kacamata pintar dan optik titanium terbaik kami siap untuk Anda jelajahi.
                </p>
                <div class="pt-2">
                    <a href="{{ route('products.index') }}" class="inline-flex px-8 py-3.5 rounded-full bg-amber-400 text-black font-extrabold text-xs uppercase tracking-wider hover:bg-amber-300 transition-all">
                        Jelajahi Koleksi Kacamata &rarr;
                    </a>
                </div>
            </div>
        @endif

    </div>
</section>
@endsection
