@extends('layouts.app')

@section('title', 'OPTIFY — A Smarter Look at Tomorrow | Eyewear Collection')

@section('content')

    <!-- HERO SECTION (Vyra-Inspired Hero with Cinematic Editorial Eyewear) -->
    <section class="relative min-h-[90vh] flex items-center justify-center overflow-hidden bg-[#0d0f12]">
        <!-- High-res Editorial Eyewear Hero Background -->
        <div class="absolute inset-0 z-0">
            <img src="https://images.unsplash.com/photo-1511499767150-a48a237f0083?auto=format&fit=crop&w=2000&q=85" 
                 alt="Optify Eyewear" 
                 class="w-full h-full object-cover object-center scale-105 filter brightness-[0.55] contrast-[1.1] transition-transform duration-1000 ease-out hover:scale-100">
            <!-- Dark Vignette and Gradient Overlay -->
            <div class="absolute inset-0 bg-gradient-to-t from-[#0d0f12] via-[#0d0f12]/50 to-transparent"></div>
            <div class="absolute inset-0 bg-gradient-to-r from-[#0d0f12]/90 via-[#0d0f12]/40 to-transparent"></div>
        </div>

        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-24 w-full flex flex-col justify-between min-h-[85vh]">
            <!-- Top Tagline & Vision -->
            <div>
                <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-white/10 backdrop-blur-md border border-white/15 text-[11px] font-bold tracking-[0.25em] uppercase text-neutral-300">
                    <span class="w-2 h-2 rounded-full bg-amber-400"></span>
                    HUMAN VISION IN FOCUS
                </div>
            </div>

            <!-- Big Bold Main Headline -->
            <div class="my-auto max-w-3xl space-y-6 pt-12">
                <h1 class="font-display text-5xl sm:text-7xl lg:text-8xl font-black text-white tracking-tight uppercase leading-[0.95]">
                    A SMARTER LOOK AT <br>
                    <span class="text-transparent bg-clip-text bg-gradient-to-r from-white via-neutral-100 to-amber-300">
                        TOMORROW.
                    </span>
                </h1>
                <p class="text-lg sm:text-xl text-neutral-300 font-light max-w-xl leading-relaxed">
                    Kacamata pintar & optik berteknologi tinggi untuk dunia yang lebih terhubung, fokus, dan terbuka.
                </p>
                <div class="flex flex-wrap items-center gap-4 pt-4">
                    <a href="#koleksi" class="inline-flex items-center gap-3 px-8 py-4 rounded-full bg-white text-black text-xs font-extrabold uppercase tracking-widest hover:bg-amber-400 hover:text-black transition-all duration-300 transform hover:-translate-y-0.5 shadow-2xl">
                        <span>Discover Optify</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                    </a>
                    <a href="{{ route('products.index') }}" class="inline-flex items-center gap-2 px-7 py-4 rounded-full bg-white/10 backdrop-blur-md hover:bg-white/20 border border-white/20 text-white text-xs font-bold uppercase tracking-widest transition-all">
                        Lihat Katalog ({{ $products->count() }} Produk)
                    </a>
                </div>
            </div>

            <!-- Bottom Editorial Notes -->
            <div class="pt-12 flex flex-col sm:flex-row items-start sm:items-end justify-between border-t border-white/10 text-xs text-neutral-400 gap-4">
                <div class="flex items-center space-x-6 uppercase tracking-[0.2em] font-medium text-[11px]">
                    <span class="text-white">SEE</span>
                    <span>•</span>
                    <span class="text-white">UNDERSTAND</span>
                    <span>•</span>
                    <span class="text-white">FOCUS</span>
                    <span>•</span>
                    <span class="text-amber-400">GO FURTHER</span>
                </div>
                <div class="text-[11px] uppercase tracking-wider text-neutral-400">
                    <span class="text-white font-medium">100% Genuine Titanium</span> • 1 Year Warranty • Free Shipping
                </div>
            </div>
        </div>
    </section>

    <!-- SECTION: THE OPTIFY COLLECTION (Vyra-Inspired Light/Studio Grid) -->
    <section id="koleksi" class="py-24 bg-[#f8f8f9] text-neutral-900">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Header Grid: Title Left, Editorial Note Right -->
            <div class="flex flex-col lg:flex-row lg:items-end justify-between pb-16 border-b border-neutral-300/80 gap-6">
                <div>
                    <span class="text-xs font-bold uppercase tracking-[0.3em] text-neutral-500 block mb-2">
                        THE OPTIFY COLLECTION
                    </span>
                    <h2 class="font-display text-4xl sm:text-6xl font-black tracking-tight text-neutral-950 uppercase leading-none">
                        SAME VISION. <br>
                        YOUR STYLE.
                    </h2>
                </div>
                <div class="max-w-md">
                    <p class="text-sm text-neutral-600 leading-relaxed">
                        Personalisasi kacamata Optify Anda dengan sentuhan material titanium presisi, lensa anti blue-light adaptif, dan kenyamanan ergonomis sepanjang hari untuk gaya hidup modern.
                    </p>
                    <div class="mt-4 flex items-center gap-3">
                        <a href="{{ route('products.index') }}" class="text-xs font-extrabold uppercase tracking-widest text-black hover:text-amber-600 underline underline-offset-4">
                            Lihat Semua Koleksi &rarr;
                        </a>
                    </div>
                </div>
            </div>

            <!-- Product Showcase Cards (From PostgreSQL Database) -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 pt-12">
                @forelse($products as $product)
                    <div class="group relative bg-white rounded-2xl overflow-hidden border border-neutral-200/80 shadow-sm hover:shadow-2xl transition-all duration-300 flex flex-col">
                        <!-- Product Image Stage with Aspect Ratio -->
                        <div class="relative bg-neutral-100 h-72 overflow-hidden flex items-center justify-center p-6">
                            <img src="{{ $product->image_url }}" 
                                 alt="{{ $product->nama_produk }}" 
                                 class="w-full h-full object-cover object-center group-hover:scale-105 transition-transform duration-500 rounded-lg">
                            <!-- Stock Badge -->
                            <div class="absolute top-4 left-4">
                                <span class="px-3 py-1 rounded-full text-[11px] font-bold uppercase tracking-wider bg-white/90 backdrop-blur-sm text-neutral-800 shadow-sm">
                                    Stok: {{ $product->stok }}
                                </span>
                            </div>
                            <!-- Category Tag -->
                            @if($product->kategori)
                                <div class="absolute top-4 right-4">
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider bg-black/80 text-neutral-200">
                                        {{ $product->kategori }}
                                    </span>
                                </div>
                            @endif
                        </div>

                        <!-- Product Meta & Info -->
                        <div class="p-6 flex-1 flex flex-col justify-between space-y-4">
                            <div>
                                <h3 class="font-display text-lg font-bold text-neutral-950 group-hover:text-amber-600 transition-colors uppercase leading-snug">
                                    <a href="{{ route('products.show', $product->id) }}">
                                        {{ $product->nama_produk }}
                                    </a>
                                </h3>
                                <p class="text-xs text-neutral-500 line-clamp-2 mt-2 leading-relaxed">
                                    {{ $product->deskripsi }}
                                </p>
                            </div>

                            <div class="pt-4 border-t border-neutral-100 flex items-center justify-between">
                                <div>
                                    <span class="text-[10px] uppercase font-bold tracking-wider text-neutral-400 block">Harga</span>
                                    <span class="font-display text-xl font-black text-neutral-900">
                                        {{ $product->formatted_harga }}
                                    </span>
                                </div>
                                <a href="{{ route('products.show', $product->id) }}" 
                                   class="inline-flex items-center gap-1.5 px-4 py-2 rounded-full bg-neutral-950 text-white text-xs font-bold uppercase tracking-wider hover:bg-amber-500 hover:text-black transition-all">
                                    <span>Detail</span>
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                                </a>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-3 text-center py-12 text-neutral-500">
                        Belum ada produk di database PostgreSQL. Jalankan <code class="font-mono bg-neutral-200 px-2 py-1 rounded">php artisan db:seed</code>.
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- SECTION: FEATURES STRIP (Vyra-Inspired Icon Bar) -->
    <section class="py-16 bg-[#12151a] border-y border-white/10 text-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-2 md:grid-cols-5 gap-8 text-center">
                <!-- Feature 1 -->
                <div class="space-y-3 p-4 rounded-xl hover:bg-white/5 transition-colors">
                    <div class="w-12 h-12 mx-auto rounded-full bg-white/10 flex items-center justify-center text-amber-400">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                        </svg>
                    </div>
                    <h4 class="text-xs font-extrabold uppercase tracking-widest text-white">AI Assistant</h4>
                    <p class="text-xs text-neutral-400 leading-snug">Asisten suara cerdas terintegrasi siap menemani hari Anda.</p>
                </div>

                <!-- Feature 2 -->
                <div class="space-y-3 p-4 rounded-xl hover:bg-white/5 transition-colors">
                    <div class="w-12 h-12 mx-auto rounded-full bg-white/10 flex items-center justify-center text-amber-400">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                    </div>
                    <h4 class="text-xs font-extrabold uppercase tracking-widest text-white">Built-in Sensor</h4>
                    <p class="text-xs text-neutral-400 leading-snug">Sensor orientasi & sentuh presisi untuk navigasi instan.</p>
                </div>

                <!-- Feature 3 -->
                <div class="space-y-3 p-4 rounded-xl hover:bg-white/5 transition-colors">
                    <div class="w-12 h-12 mx-auto rounded-full bg-white/10 flex items-center justify-center text-amber-400">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M19 11a7 7 0 01-7 7m0 0a7 7 0 01-7-7m7 7v4m0 0H8m4 0h4m-4-8a3 3 0 100-6 3 3 0 000 6z"/>
                        </svg>
                    </div>
                    <h4 class="text-xs font-extrabold uppercase tracking-widest text-white">Voice Control</h4>
                    <p class="text-xs text-neutral-400 leading-snug">Kontrol audio & panggilan bebas genggam tanpa kabel.</p>
                </div>

                <!-- Feature 4 -->
                <div class="space-y-3 p-4 rounded-xl hover:bg-white/5 transition-colors">
                    <div class="w-12 h-12 mx-auto rounded-full bg-white/10 flex items-center justify-center text-amber-400">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 5h12M9 3v2m1.048 9.5A18.022 18.022 0 016.412 9m6.088 9h7M11 21l5-10 5 10M12.751 5C11.783 10.77 8.07 15.61 3 18.129"/>
                        </svg>
                    </div>
                    <h4 class="text-xs font-extrabold uppercase tracking-widest text-white">Live Translation</h4>
                    <p class="text-xs text-neutral-400 leading-snug">Dengar dan pahami berbagai bahasa secara instan.</p>
                </div>

                <!-- Feature 5 -->
                <div class="col-span-2 md:col-span-1 space-y-3 p-4 rounded-xl hover:bg-white/5 transition-colors">
                    <div class="w-12 h-12 mx-auto rounded-full bg-white/10 flex items-center justify-center text-amber-400">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                        </svg>
                    </div>
                    <h4 class="text-xs font-extrabold uppercase tracking-widest text-white">Everyday Style</h4>
                    <p class="text-xs text-neutral-400 leading-snug">Desain minimalis berbobot 14g untuk kenyamanan optimal.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- SECTION: EDITORIAL STORY & CRAFTSMANSHIP (Traxlens Inspired) -->
    <section class="py-24 bg-[#0e1014] text-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
                <!-- Left Editorial Images Carousel / Showcase -->
                <div class="relative">
                    <div class="relative z-10 rounded-3xl overflow-hidden border border-white/10 shadow-2xl">
                        <img src="https://images.unsplash.com/photo-1572635196237-14b3f281503f?auto=format&fit=crop&w=1200&q=80" 
                             alt="Optify Eyewear Engineering" 
                             class="w-full h-[480px] object-cover">
                    </div>
                    <!-- Floating Stat Badge -->
                    <div class="absolute -bottom-6 -right-6 z-20 bg-neutral-900/90 backdrop-blur-md border border-white/15 p-6 rounded-2xl shadow-2xl max-w-xs hidden sm:block">
                        <div class="text-2xl font-black font-display text-amber-400">14 Grams</div>
                        <p class="text-xs text-neutral-300 mt-1">
                            Bingkai titanium teringan di kelasnya dengan ketahanan hingga 100,000 tekukan engsel.
                        </p>
                    </div>
                </div>

                <!-- Right Copy & Editorial Pitch -->
                <div class="space-y-6">
                    <span class="text-xs font-bold uppercase tracking-[0.3em] text-amber-400">
                        OPTICAL ENGINEERING & R&D
                    </span>
                    <h2 class="font-display text-4xl sm:text-5xl font-black uppercase tracking-tight leading-tight">
                        The Sharpest Eyes <br>
                        <span class="text-neutral-400">Now Made Yours.</span>
                    </h2>
                    <p class="text-neutral-300 text-sm leading-relaxed">
                        Di Optify, setiap kacamata dirancang dengan kombinasi presisi komputasi modern dan keahlian optik artisan. Dari filter radiasi layar biru hingga lensa polarisasi tahan gores, kami memastikan mata Anda tetap terlindungi tanpa mengorbankan estetika.
                    </p>

                    <!-- 3 Step Process -->
                    <div class="space-y-4 pt-4 border-t border-white/10">
                        <div class="flex items-start gap-4">
                            <span class="w-7 h-7 rounded-full bg-amber-400 text-black font-bold text-xs flex items-center justify-center shrink-0">1</span>
                            <div>
                                <h4 class="text-sm font-bold text-white uppercase tracking-wider">Pilih Frame & Gaya</h4>
                                <p class="text-xs text-neutral-400">Pilihan bentuk Titanium Aero, Classic Amber, hingga Sport Wrap.</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-4">
                            <span class="w-7 h-7 rounded-full bg-amber-400 text-black font-bold text-xs flex items-center justify-center shrink-0">2</span>
                            <div>
                                <h4 class="text-sm font-bold text-white uppercase tracking-wider">Kustomisasi Lensa</h4>
                                <p class="text-xs text-neutral-400">Lensa Anti Blue-Light, Transition Photochromic, atau Polarized UV400.</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-4">
                            <span class="w-7 h-7 rounded-full bg-amber-400 text-black font-bold text-xs flex items-center justify-center shrink-0">3</span>
                            <div>
                                <h4 class="text-sm font-bold text-white uppercase tracking-wider">Presisi Optik Bergaransi</h4>
                                <p class="text-xs text-neutral-400">Dikalibrasi standar laboratorium dan dikirim aman ke alamat Anda.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- SECTION: MORE PERSPECTIVE EVERY DAY (Vyra-Inspired Newsletter Banner) -->
    <section class="relative py-28 overflow-hidden bg-[#0d0f12]">
        <!-- Full-bleed Background Model -->
        <div class="absolute inset-0 z-0">
            <img src="https://images.unsplash.com/photo-1508296695146-257a814070b4?auto=format&fit=crop&w=2000&q=80" 
                 alt="Optify Community Model" 
                 class="w-full h-full object-cover filter brightness-[0.35]">
            <div class="absolute inset-0 bg-gradient-to-r from-[#0d0f12] via-[#0d0f12]/80 to-transparent"></div>
        </div>

        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="max-w-xl space-y-6">
                <span class="text-xs font-bold uppercase tracking-[0.3em] text-neutral-400 block">
                    JOIN THE REVOLUTION
                </span>
                <h2 class="font-display text-4xl sm:text-6xl font-black uppercase text-white leading-tight">
                    MORE PERSPECTIVE <br>
                    EVERY DAY.
                </h2>
                <p class="text-neutral-300 text-sm sm:text-base leading-relaxed">
                    Bergabunglah bersama komunitas kreator dan profesional yang mengeksplorasi masa depan kacamata pintar dan optik presisi tinggi.
                </p>

                <!-- Newsletter Input Form -->
                <form onsubmit="handleNewsletter(event)" class="space-y-3 pt-2">
                    <div class="flex flex-col sm:flex-row gap-3">
                        <input type="email" 
                               id="newsletterEmail" 
                               required
                               placeholder="Masukkan email Anda..." 
                               class="flex-1 px-5 py-3.5 rounded-full bg-white/10 backdrop-blur-md border border-white/20 text-white placeholder-neutral-400 text-sm focus:outline-none focus:border-amber-400">
                        <button type="submit" 
                                class="px-8 py-3.5 rounded-full bg-white text-black font-extrabold text-xs uppercase tracking-widest hover:bg-amber-400 transition-all duration-300 flex items-center justify-center gap-2">
                            <span>Join Us</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                        </button>
                    </div>
                    <p id="newsletterSuccess" class="hidden text-xs text-emerald-400 font-semibold">
                        Terima kasih! Email Anda telah terdaftar dalam rilisan eksklusif Optify.
                    </p>
                </form>
            </div>
        </div>
    </section>

    <script>
        function handleNewsletter(e) {
            e.preventDefault();
            const input = document.getElementById('newsletterEmail');
            const success = document.getElementById('newsletterSuccess');
            if (input.value) {
                success.classList.remove('hidden');
                input.value = '';
                setTimeout(() => {
                    success.classList.add('hidden');
                }, 5000);
            }
        }
    </script>

@endsection
