@extends('layouts.app')

@section('title', 'Katalog Kacamata — OPTIFY')

@section('content')

    <!-- Catalog Header Banner -->
    <section class="bg-[#12151a] border-b border-white/10 py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="max-w-2xl space-y-3">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-amber-400/10 border border-amber-400/20 text-[11px] font-bold tracking-widest uppercase text-amber-300">
                    Koleksi Lengkap Optify
                </div>
                <h1 class="font-display text-4xl sm:text-5xl font-black text-white uppercase tracking-tight">
                    Koleksi Kacamata Optify
                </h1>
                <p class="text-sm text-neutral-400 leading-relaxed">
                    Jelajahi seluruh seri kacamata pintar, bingkai titanium aviasi, dan lensa anti radiasi UV400 BlueCut.
                </p>
            </div>

            <!-- Search & Filter Controls -->
            <form action="{{ route('products.index') }}" method="GET" class="mt-8 flex flex-col md:flex-row gap-4 items-stretch md:items-center justify-between">
                <!-- Search Box -->
                <div class="relative flex-1 max-w-md">
                    <input type="text" 
                           name="q" 
                           value="{{ request('q') }}" 
                           placeholder="Cari nama kacamata, deskripsi..." 
                           class="w-full pl-11 pr-4 py-3 rounded-full bg-white/5 border border-white/15 text-white placeholder-neutral-500 text-sm focus:outline-none focus:border-amber-400 focus:bg-white/10 transition-colors">
                    <svg class="w-5 h-5 text-neutral-400 absolute left-4 top-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                    @if(request('q'))
                        <a href="{{ route('products.index') }}" class="absolute right-4 top-3.5 text-xs text-neutral-400 hover:text-white">
                            Reset
                        </a>
                    @endif
                </div>

                <!-- Sorting Dropdown -->
                <div class="flex items-center gap-3">
                    <label for="sort" class="text-xs font-semibold uppercase tracking-wider text-neutral-400 hidden sm:inline">Urutkan:</label>
                    <select name="sort" 
                            id="sort" 
                            onchange="this.form.submit()" 
                            class="px-4 py-3 rounded-full bg-white/5 border border-white/15 text-white text-xs font-semibold uppercase tracking-wider focus:outline-none focus:border-amber-400">
                        <option value="terbaru" class="bg-neutral-900 text-white" {{ request('sort') == 'terbaru' ? 'selected' : '' }}>Terbaru</option>
                        <option value="termurah" class="bg-neutral-900 text-white" {{ request('sort') == 'termurah' ? 'selected' : '' }}>Harga Termurah</option>
                        <option value="termahal" class="bg-neutral-900 text-white" {{ request('sort') == 'termahal' ? 'selected' : '' }}>Harga Termahal</option>
                        <option value="nama_az" class="bg-neutral-900 text-white" {{ request('sort') == 'nama_az' ? 'selected' : '' }}>Nama (A - Z)</option>
                    </select>
                </div>
            </form>
        </div>
    </section>

    <!-- Product Grid Section -->
    <section class="py-16 bg-[#0e1014]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            @if(request('q'))
                <div class="mb-6 text-xs text-neutral-400">
                    Hasil pencarian untuk "<span class="text-white font-semibold">{{ request('q') }}</span>" ({{ $products->total() }} produk ditemukan)
                </div>
            @endif

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @forelse($products as $product)
                    <div class="group bg-neutral-900/60 rounded-2xl border border-white/10 overflow-hidden hover:border-amber-400/40 hover:shadow-xl transition-all duration-300 flex flex-col">
                        <!-- Product Image Stage -->
                        <div class="relative bg-neutral-950/80 h-64 overflow-hidden flex items-center justify-center p-4">
                            <img src="{{ $product->image_url }}" 
                                 alt="{{ $product->nama_produk }}" 
                                 class="w-full h-full object-cover object-center group-hover:scale-105 transition-transform duration-500 rounded-lg">
                            <div class="absolute top-3 left-3">
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider bg-black/70 backdrop-blur-sm text-neutral-300 border border-white/10">
                                    Stok: {{ $product->stok }}
                                </span>
                            </div>
                            @if($product->kategori)
                                <div class="absolute top-3 right-3">
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider bg-black/80 backdrop-blur-sm text-neutral-300 border border-white/10">
                                        {{ $product->kategori }}
                                    </span>
                                </div>
                            @endif
                        </div>

                        <!-- Product Content -->
                        <div class="p-6 flex-1 flex flex-col justify-between space-y-4">
                            <div>
                                <h3 class="font-display text-base sm:text-lg font-bold text-white group-hover:text-amber-400 transition-colors uppercase leading-snug">
                                    <a href="{{ route('products.show', $product->id) }}">
                                        {{ $product->nama_produk }}
                                    </a>
                                </h3>
                                <p class="text-xs text-neutral-400 line-clamp-3 mt-2 leading-relaxed">
                                    {{ $product->deskripsi }}
                                </p>
                            </div>

                            <div class="pt-4 border-t border-white/10 flex items-center justify-between">
                                <div>
                                    <span class="text-[10px] uppercase font-bold tracking-wider text-neutral-500 block">Harga</span>
                                    <span class="font-display text-lg font-black text-amber-400">
                                        {{ $product->formatted_harga }}
                                    </span>
                                </div>
                                <a href="{{ route('products.show', $product->id) }}" 
                                   class="inline-flex items-center gap-1 px-4 py-2 rounded-full bg-white text-black hover:bg-amber-400 transition-colors text-xs font-bold uppercase tracking-wider">
                                    <span>Detail</span>
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                                </a>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-3 text-center py-20 bg-neutral-900/40 rounded-2xl border border-white/10">
                        <div class="w-12 h-12 mx-auto rounded-full bg-white/5 flex items-center justify-center text-neutral-400 mb-3">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </div>
                        <h4 class="text-base font-bold text-white">Tidak ada produk ditemukan</h4>
                        <p class="text-xs text-neutral-400 mt-1">Coba kata kunci lain atau bersihkan filter pencarian Anda.</p>
                        <a href="{{ route('products.index') }}" class="inline-block mt-4 px-5 py-2 rounded-full bg-white/10 text-xs font-bold uppercase tracking-wider text-white hover:bg-white/20">
                            Tampilkan Semua
                        </a>
                    </div>
                @endforelse
            </div>

            <!-- Pagination -->
            <div class="mt-12">
                {{ $products->links() }}
            </div>
        </div>
    </section>

@endsection
