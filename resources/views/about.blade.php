@extends('layouts.app')

@section('title', 'Tentang Kami — OPTIFY')

@section('content')

    <!-- Hero About -->
    <section class="py-20 bg-[#12151a] border-b border-white/10 text-center">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-4">
            <span class="text-xs font-bold uppercase tracking-[0.3em] text-amber-400">
                OUR PHILOSOPHY & VISION
            </span>
            <h1 class="font-display text-4xl sm:text-6xl font-black text-white uppercase tracking-tight">
                Matahari, Komputasi & Presisi Optik.
            </h1>
            <p class="text-sm sm:text-base text-neutral-300 leading-relaxed max-w-2xl mx-auto">
                Optify lahir dari visi sederhana: kacamata bukan sekadar alat bantu penglihatan, melainkan perpanjangan dari bagaimana kita berinteraksi dengan informasi dan dunia di sekitar kita.
            </p>
        </div>
    </section>

    <!-- Content Story -->
    <section class="py-20 bg-[#0e1014]">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 space-y-16">
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-12 items-center">
                <div class="rounded-3xl overflow-hidden border border-white/10 shadow-2xl">
                    <img src="https://images.unsplash.com/photo-1577803645773-f96470509666?auto=format&fit=crop&w=1000&q=80" 
                         alt="Optify Workshop" 
                         class="w-full h-80 object-cover">
                </div>
                <div class="space-y-4">
                    <span class="text-xs font-bold uppercase tracking-wider text-amber-400">Presisi & Material</span>
                    <h2 class="font-display text-2xl sm:text-3xl font-black text-white uppercase">
                        Titanium Jepang & Lensa Anti Radiasi
                    </h2>
                    <p class="text-xs sm:text-sm text-neutral-300 leading-relaxed">
                        Kami memilih material titanium kelas aviasi demi memastikan bobot seringan mungkin — hanya 14 gram. Dipadukan dengan teknologi pelapisan multi-layer UV400 dan filter blue-light, mata Anda terlindungi dari keletihan paparan layar digital tanpa distorsi warna.
                    </p>
                </div>
            </div>

            <!-- Authentic Brand Values Grid (Replaces Academic Tech Stack) -->
            <div class="p-8 rounded-3xl bg-neutral-900/60 border border-white/10 space-y-6">
                <div>
                    <span class="text-xs font-bold uppercase tracking-widest text-amber-400">STANDAR KUALITAS KAMI</span>
                    <h3 class="font-display text-2xl font-black text-white uppercase mt-1">
                        Komitmen Presisi & Kenyamanan Penglihatan
                    </h3>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-6 text-xs">
                    <div class="p-5 rounded-2xl bg-black/40 border border-white/5 space-y-2">
                        <span class="text-white font-bold uppercase block tracking-wider">Keahlian Artisan Hand-Finished</span>
                        <p class="text-neutral-400 leading-relaxed">
                            Setiap lekukan bingkai dan engsel dikerjakan dengan presisi mikrometer oleh optisi berpengalaman untuk memastikan keseimbangan sempurna di wajah Anda.
                        </p>
                    </div>
                    <div class="p-5 rounded-2xl bg-black/40 border border-white/5 space-y-2">
                        <span class="text-white font-bold uppercase block tracking-wider">Garansi Penggantian 12 Bulan</span>
                        <p class="text-neutral-400 leading-relaxed">
                            Semua kacamata Optify dilindungi oleh jaminan kualitas menyeluruh terhadap cacat manufaktur bingkai, pelapisan lensa, dan ketahanan engsel.
                        </p>
                    </div>
                    <div class="p-5 rounded-2xl bg-black/40 border border-white/5 space-y-2">
                        <span class="text-white font-bold uppercase block tracking-wider">Material Berkelanjutan</span>
                        <p class="text-neutral-400 leading-relaxed">
                            Menggunakan acetate bio-based ramah lingkungan dan titanium daur ulang kelas tinggi yang hipoalergenik serta nyaman dipakai berjam-jam.
                        </p>
                    </div>
                </div>
            </div>

        </div>
    </section>

@endsection
