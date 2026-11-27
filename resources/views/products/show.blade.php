@extends('layouts.app')

@section('title', $product->nama_produk . ' — OPTIFY')

@section('content')

    <!-- Breadcrumb -->
    <nav aria-label="Breadcrumb" class="bg-[#12151a] border-b border-white/10 py-4">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-xs text-neutral-400 flex items-center space-x-2">
            <a href="{{ route('home') }}" class="hover:text-white">Beranda</a>
            <span>/</span>
            <a href="{{ route('products.index') }}" class="hover:text-white">Koleksi Kacamata</a>
            <span>/</span>
            <span class="text-amber-400 font-medium truncate max-w-xs">{{ $product->nama_produk }}</span>
        </div>
    </nav>

    <!-- Product Detail Container -->
    <section class="py-16 bg-[#0e1014]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 lg:gap-16 items-start">
                
                <!-- Left: Product Image Stage -->
                <div class="space-y-4">
                    <div class="relative bg-neutral-900/80 rounded-3xl border border-white/10 overflow-hidden shadow-2xl">
                        <img src="{{ $product->image_url }}" 
                             alt="{{ $product->nama_produk }}" 
                             class="w-full h-[420px] sm:h-[500px] object-cover object-center">
                        <div class="absolute top-4 left-4">
                            <span class="px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider bg-black/80 backdrop-blur-md text-white border border-white/10">
                                Stok: {{ $product->stok }} Tersedia
                            </span>
                        </div>
                        @if($product->bonus_kelengkapan)
                            <div class="absolute top-4 right-4">
                                <span class="px-3 py-1 rounded-full text-[11px] font-bold uppercase tracking-wider bg-amber-400 text-black shadow-lg">
                                    🎁 {{ $product->bonus_kelengkapan }}
                                </span>
                            </div>
                        @endif
                    </div>

                    <!-- Quality Guarantee Micro-Badges -->
                    <div class="grid grid-cols-3 gap-3 text-center text-xs">
                        <div class="p-3.5 rounded-2xl bg-neutral-900/50 border border-white/5">
                            <span class="text-amber-400 block font-bold">{{ $product->material_frame ?? 'Titanium' }}</span>
                            <span class="text-[10px] text-neutral-400">{{ $product->bobot_frame ?? 'Ultralight' }}</span>
                        </div>
                        <div class="p-3.5 rounded-2xl bg-neutral-900/50 border border-white/5">
                            <span class="text-amber-400 block font-bold">{{ $product->teknologi_lensa ?? 'UV400 Shield' }}</span>
                            <span class="text-[10px] text-neutral-400">Proteksi Optik</span>
                        </div>
                        <div class="p-3.5 rounded-2xl bg-neutral-900/50 border border-white/5">
                            <span class="text-amber-400 block font-bold">{{ $product->garansi ?? 'Garansi 1 Tahun' }}</span>
                            <span class="text-[10px] text-neutral-400">Resmi Optify ID</span>
                        </div>
                    </div>
                </div>

                <!-- Right: Product Information & Purchase Flow -->
                <div class="space-y-6">
                    <div>
                        <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/5 border border-white/10 text-[10px] font-bold uppercase tracking-widest text-neutral-300 mb-3">
                            {{ $product->kategori ?? 'Koleksi Kacamata Optik Presisi' }}
                        </div>
                        <h1 class="font-display text-3xl sm:text-4xl lg:text-5xl font-black text-white uppercase tracking-tight leading-tight">
                            {{ $product->nama_produk }}
                        </h1>
                        <div class="mt-4 flex items-baseline gap-4">
                            <span class="font-display text-3xl font-black text-amber-400">
                                {{ $product->formatted_harga }}
                            </span>
                            <span class="text-xs text-neutral-400 line-through">
                                Rp {{ number_format((float) $product->harga * 1.25, 0, ',', '.') }}
                            </span>
                            <span class="text-[11px] font-bold px-2 py-0.5 rounded bg-emerald-500/20 text-emerald-400 border border-emerald-500/30">
                                Diskon 20%
                            </span>
                        </div>
                    </div>

                    <!-- Description -->
                    <div class="space-y-2 border-y border-white/10 py-6">
                        <h3 class="text-xs font-bold uppercase tracking-widest text-neutral-300">Deskripsi Kacamata</h3>
                        <p class="text-sm text-neutral-300 leading-relaxed">
                            {{ $product->deskripsi }}
                        </p>
                    </div>

                    <!-- Authentic Specifications Table (Manual by Admin) -->
                    @php
                        $hasSpecs = $product->material_frame || $product->teknologi_lensa || $product->bobot_frame || $product->bonus_kelengkapan || $product->garansi;
                    @endphp

                    @if($hasSpecs)
                        <div class="space-y-3">
                            <h3 class="text-xs font-bold uppercase tracking-widest text-neutral-300">Spesifikasi Material & Fitur Kacamata</h3>
                            <dl class="grid grid-cols-2 gap-3 text-xs">
                                @if($product->material_frame)
                                    <div class="p-3 rounded-xl bg-neutral-900/60 border border-white/5">
                                        <dt class="text-neutral-500">Material Frame</dt>
                                        <dd class="text-white font-semibold mt-0.5">{{ $product->material_frame }}</dd>
                                    </div>
                                @endif

                                @if($product->teknologi_lensa)
                                    <div class="p-3 rounded-xl bg-neutral-900/60 border border-white/5">
                                        <dt class="text-neutral-500">Teknologi Lensa</dt>
                                        <dd class="text-amber-400 font-semibold mt-0.5">{{ $product->teknologi_lensa }}</dd>
                                    </div>
                                @endif

                                @if($product->bobot_frame)
                                    <div class="p-3 rounded-xl bg-neutral-900/60 border border-white/5">
                                        <dt class="text-neutral-500">Bobot Frame</dt>
                                        <dd class="text-white font-semibold mt-0.5">{{ $product->bobot_frame }}</dd>
                                    </div>
                                @endif

                                @if($product->bonus_kelengkapan)
                                    <div class="p-3 rounded-xl bg-amber-400/10 border border-amber-400/30">
                                        <dt class="text-amber-300 font-bold uppercase text-[10px]">🎁 Bonus Pembelian (Opsional)</dt>
                                        <dd class="text-amber-200 font-semibold mt-0.5">{{ $product->bonus_kelengkapan }}</dd>
                                    </div>
                                @endif

                                @if($product->garansi)
                                    <div class="p-3 rounded-xl bg-neutral-900/60 border border-white/5">
                                        <dt class="text-neutral-500">Jaminan Garansi</dt>
                                        <dd class="text-emerald-400 font-semibold mt-0.5">{{ $product->garansi }}</dd>
                                    </div>
                                @endif
                            </dl>
                        </div>
                    @endif

                    <!-- Purchase Form: Blocked for Admin, Enabled for Customers/Guests -->
                    <div class="pt-4 space-y-4">
                        @if(Auth::check() && Auth::user()->isAdmin())
                            <!-- Admin View: Cannot Buy or Order -->
                            <div class="p-5 rounded-2xl bg-purple-950/40 border border-purple-500/30 space-y-3">
                                <div class="flex items-center gap-2 text-purple-300 font-bold text-xs uppercase tracking-wider">
                                    <span class="w-2 h-2 rounded-full bg-purple-400 animate-pulse"></span>
                                    <span>Mode Administrator Aktif</span>
                                </div>
                                <p class="text-xs text-neutral-300 leading-relaxed">
                                    Akun Administrator berfokus pada manajemen katalog, stok, dan operasional. Pemesanan kacamata dinonaktifkan untuk akun admin.
                                </p>
                                <div class="pt-1">
                                    <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full bg-purple-600 hover:bg-purple-500 text-white font-extrabold text-xs uppercase tracking-wider transition-all shadow-lg">
                                        <span>Buka Admin Center &rarr;</span>
                                    </a>
                                </div>
                            </div>
                        @else
                            <!-- Customer & Guest Ordering -->
                            @if($product->stok > 0)
                                <form action="{{ route('cart.add') }}" method="POST" class="space-y-4">
                                    @csrf
                                    <input type="hidden" name="product_id" value="{{ $product->id }}">

                                    <div class="flex items-center gap-4">
                                        <div class="flex items-center border border-white/15 rounded-full bg-white/5 px-3 py-2">
                                            <button type="button" onclick="decrementQty()" class="text-neutral-400 hover:text-white px-2 py-1 font-bold">-</button>
                                            <input type="number" id="orderQty" name="jumlah" value="1" min="1" max="{{ $product->stok }}" class="w-12 bg-transparent text-center font-bold text-white text-sm focus:outline-none">
                                            <button type="button" onclick="incrementQty({{ $product->stok }})" class="text-neutral-400 hover:text-white px-2 py-1 font-bold">+</button>
                                        </div>

                                        <button type="submit" 
                                                class="flex-1 py-3.5 px-6 rounded-full bg-white/10 hover:bg-white/20 border border-white/20 text-white font-bold text-xs uppercase tracking-widest transition-all flex items-center justify-center gap-2">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                                            <span>+ Keranjang</span>
                                        </button>
                                    </div>

                                    <!-- Beli Sekarang Button (Requires Login) -->
                                    <button type="submit" 
                                            name="buy_now" 
                                            value="1" 
                                            class="w-full py-4 rounded-full bg-white text-black hover:bg-amber-400 font-extrabold text-xs uppercase tracking-widest transition-all duration-300 transform hover:scale-[1.01] shadow-2xl flex items-center justify-center gap-2">
                                        <span>Beli Sekarang</span>
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                                    </button>
                                </form>
                            @else
                                <div class="p-4 rounded-2xl bg-red-500/10 border border-red-500/20 text-red-400 text-xs font-bold text-center">
                                    Stok kacamata ini sedang habis. Silakan cek kembali dalam beberapa hari.
                                </div>
                            @endif

                            @guest
                                <p class="text-[11px] text-neutral-400 italic text-center">
                                    🔒 Pembelian mewajibkan akun terdaftar. Anda akan diarahkan untuk login sebelum checkout.
                                </p>
                            @endguest
                        @endif
                    </div>

                </div>
            </div>

            <!-- Customer Reviews Section -->
            <div class="mt-20 pt-12 border-t border-white/10 space-y-6">
                <div class="flex items-center justify-between">
                    <div>
                        <span class="text-xs font-bold uppercase tracking-widest text-amber-400 font-mono">Ulasan Pembeli Terverifikasi</span>
                        <h2 class="font-display text-2xl font-black text-white uppercase mt-0.5">Penilaian & Ulasan Pelanggan</h2>
                    </div>
                    <div class="flex items-center gap-2 bg-neutral-900/80 px-3.5 py-1.5 rounded-full border border-white/10">
                        <span class="text-amber-400 font-bold text-sm">★ 5.0</span>
                        <span class="text-[11px] text-neutral-400 font-mono">({{ count($reviews) }} ulasan)</span>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    @forelse($reviews as $rev)
                        <div class="p-5 rounded-2xl bg-neutral-900/50 border border-white/5 space-y-3">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-2">
                                    <div class="w-7 h-7 rounded-full bg-amber-400/20 text-amber-400 font-bold text-xs flex items-center justify-center font-mono">
                                        {{ substr($rev['user_name'] ?? 'P', 0, 1) }}
                                    </div>
                                    <div>
                                        <div class="text-xs font-bold text-white">{{ $rev['user_name'] ?? 'Pelanggan Optify' }}</div>
                                        <div class="text-[10px] text-emerald-400 flex items-center gap-1">
                                            <span>✓</span> Pembeli Terverifikasi
                                        </div>
                                    </div>
                                </div>
                                <div class="text-amber-400 text-xs">
                                    @for($i = 1; $i <= ($rev['rating'] ?? 5); $i++)
                                        ★
                                    @endfor
                                </div>
                            </div>
                            <p class="text-xs text-neutral-300 leading-relaxed italic">
                                "{{ $rev['comment'] ?? '' }}"
                            </p>
                            <div class="text-[10px] text-neutral-500 font-mono">
                                {{ $rev['created_at'] ?? 'Baru saja' }}
                            </div>
                        </div>
                    @empty
                        <div class="col-span-2 text-center py-8 text-neutral-500 text-xs">
                            Belum ada ulasan untuk kacamata ini. Jadilah yang pertama memberikan ulasan!
                        </div>
                    @endforelse
                </div>
            </div>

            <!-- Related Products Section -->
            @if($relatedProducts->count() > 0)
                <div class="mt-24 pt-16 border-t border-white/10">
                    <div class="flex items-center justify-between mb-8">
                        <div>
                            <span class="text-xs font-bold uppercase tracking-widest text-neutral-500">Rekomendasi Lain</span>
                            <h2 class="font-display text-2xl font-black text-white uppercase">Koleksi Terkait</h2>
                        </div>
                        <a href="{{ route('products.index') }}" class="text-xs uppercase font-bold tracking-wider text-amber-400 hover:text-amber-300">
                            Lihat Semua &rarr;
                        </a>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                        @foreach($relatedProducts as $rel)
                            <div class="group bg-neutral-900/40 rounded-2xl border border-white/10 overflow-hidden hover:border-amber-400/40 transition-all">
                                <div class="h-48 bg-neutral-950 overflow-hidden">
                                    <img src="{{ $rel->image_url }}" alt="{{ $rel->nama_produk }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                                </div>
                                <div class="p-5 space-y-2">
                                    <h3 class="font-display text-sm font-bold text-white uppercase truncate">
                                        <a href="{{ route('products.show', $rel->id) }}">{{ $rel->nama_produk }}</a>
                                    </h3>
                                    <div class="flex items-center justify-between pt-2">
                                        <span class="text-amber-400 font-bold text-sm">{{ $rel->formatted_harga }}</span>
                                        <a href="{{ route('products.show', $rel->id) }}" class="text-xs uppercase tracking-wider font-semibold text-white hover:text-amber-400">
                                            Lihat &rarr;
                                        </a>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

        </div>
    </section>

    <script>
        function incrementQty(max) {
            const input = document.getElementById('orderQty');
            let current = parseInt(input.value) || 1;
            if (current < max) {
                input.value = current + 1;
            }
        }

        function decrementQty() {
            const input = document.getElementById('orderQty');
            let current = parseInt(input.value) || 1;
            if (current > 1) {
                input.value = current - 1;
            }
        }
    </script>

@endsection
