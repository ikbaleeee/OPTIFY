@extends('layouts.app')

@section('title', 'Teknologi & Inovasi — OPTIFY')

@section('content')

    <!-- Header -->
    <section class="py-20 bg-[#12151a] border-b border-white/10 text-center">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-4">
            <span class="text-xs font-bold uppercase tracking-[0.3em] text-amber-400">
                INNOVATION AT EYE LEVEL
            </span>
            <h1 class="font-display text-4xl sm:text-6xl font-black text-white uppercase tracking-tight">
                Teknologi Kacamata Generasi Berikutnya.
            </h1>
            <p class="text-sm sm:text-base text-neutral-300 leading-relaxed max-w-2xl mx-auto">
                Eksplorasi bagaimana kami mengintegrasikan mikrospeaker konduksi audio, sensor cerdas, dan lapisan optik presisi tinggi ke dalam frame yang tetap ramping dan elegan.
            </p>
        </div>
    </section>

    <!-- Tech Grid -->
    <section class="py-20 bg-[#0e1014]">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 space-y-16">
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <!-- Tech 1 -->
                <div class="p-8 rounded-3xl bg-neutral-900/60 border border-white/10 space-y-4 hover:border-amber-400/40 transition-all">
                    <div class="w-12 h-12 rounded-2xl bg-amber-400/10 text-amber-400 flex items-center justify-center">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11a7 7 0 01-7 7m0 0a7 7 0 01-7-7m7 7v4m0 0H8m4 0h4m-4-8a3 3 0 100-6 3 3 0 000 6z"/></svg>
                    </div>
                    <h3 class="font-display text-lg font-bold text-white uppercase">Open-Ear Audio System</h3>
                    <p class="text-xs text-neutral-400 leading-relaxed">
                        Nikmati musik, instruksi navigasi, dan panggilan telepon tanpa menyumbat telinga. Anda tetap waspada terhadap lingkungan sekitar dengan privasi suara yang terarah.
                    </p>
                </div>

                <!-- Tech 2 -->
                <div class="p-8 rounded-3xl bg-neutral-900/60 border border-white/10 space-y-4 hover:border-amber-400/40 transition-all">
                    <div class="w-12 h-12 rounded-2xl bg-amber-400/10 text-amber-400 flex items-center justify-center">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                    </div>
                    <h3 class="font-display text-lg font-bold text-white uppercase">Photochromic Adaptive Tint</h3>
                    <p class="text-xs text-neutral-400 leading-relaxed">
                        Lensa cerdas yang merespons intensitas sinar ultraviolet matahari dalam hitungan detik. Berpindah mulus dari lensa bening di dalam kantor menjadi kacamata hitam di luar.
                    </p>
                </div>

                <!-- Tech 3 -->
                <div class="p-8 rounded-3xl bg-neutral-900/60 border border-white/10 space-y-4 hover:border-amber-400/40 transition-all">
                    <div class="w-12 h-12 rounded-2xl bg-amber-400/10 text-amber-400 flex items-center justify-center">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                    </div>
                    <h3 class="font-display text-lg font-bold text-white uppercase">Aerospace Grade Titanium</h3>
                    <p class="text-xs text-neutral-400 leading-relaxed">
                        Diproduksi menggunakan titanium Grade 5 yang hipoalergenik, anti korosi, dan sangat lentur, memberikan durabilitas tinggi dengan bobot minimal.
                    </p>
                </div>
            </div>

            <!-- Call to action -->
            <div class="p-10 rounded-3xl bg-gradient-to-r from-neutral-900 to-neutral-800 border border-white/15 text-center space-y-4">
                <h3 class="font-display text-2xl font-black text-white uppercase">Rasakan Sendiri Kualitas Optify</h3>
                <p class="text-xs text-neutral-400 max-w-md mx-auto">
                    Kunjungi katalog produk kami dan temukan kacamata yang paling sesuai dengan gaya serta kebutuhan harian Anda.
                </p>
                <div>
                    <a href="{{ route('products.index') }}" class="inline-flex px-8 py-3.5 rounded-full bg-amber-400 text-black font-extrabold text-xs uppercase tracking-wider hover:bg-amber-300 transition-all">
                        Jelajahi Koleksi Kacamata &rarr;
                    </a>
                </div>
            </div>

        </div>
    </section>

@endsection
