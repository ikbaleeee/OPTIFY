@extends('layouts.app')

@section('title', 'Daftar Akun Baru — OPTIFY')

@section('content')
<section class="py-16 md:py-24 bg-[#0d0f12] flex items-center justify-center">
    <div class="max-w-md w-full mx-auto px-4">
        
        <!-- Header -->
        <div class="text-center space-y-2 mb-8">
            <span class="text-xs font-bold uppercase tracking-[0.3em] text-amber-400">
                GABUNG BERSAMA KAMI
            </span>
            <h1 class="font-display text-3xl sm:text-4xl font-black text-white uppercase tracking-tight">
                Buat Akun Optify
            </h1>
            <p class="text-xs text-neutral-400">
                Daftar sekarang untuk memesan kacamata, melacak pengiriman, dan mendapatkan garansi resmi.
            </p>
        </div>

        <!-- Register Form Card -->
        <div class="bg-neutral-900/80 border border-white/10 rounded-3xl p-6 sm:p-8 shadow-2xl backdrop-blur-md">
            <form action="{{ route('register.post') }}" method="POST" class="space-y-4">
                @csrf

                <!-- Name -->
                <div>
                    <label for="name" class="block text-xs font-bold uppercase tracking-wider text-neutral-300 mb-1.5">
                        Nama Lengkap
                    </label>
                    <input type="text" 
                           id="name" 
                           name="name" 
                           value="{{ old('name') }}" 
                           required 
                           autofocus
                           placeholder="Contoh: Budi Pratama" 
                           class="w-full px-4 py-3 rounded-xl bg-black/50 border @error('name') border-red-500 @else border-white/10 @enderror text-white placeholder-neutral-500 text-sm focus:outline-none focus:border-amber-400 transition-all">
                    @error('name')
                        <p class="text-[11px] text-red-400 mt-1 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Email -->
                <div>
                    <label for="email" class="block text-xs font-bold uppercase tracking-wider text-neutral-300 mb-1.5">
                        Alamat Email
                    </label>
                    <input type="email" 
                           id="email" 
                           name="email" 
                           value="{{ old('email') }}" 
                           required 
                           placeholder="nama@email.com" 
                           class="w-full px-4 py-3 rounded-xl bg-black/50 border @error('email') border-red-500 @else border-white/10 @enderror text-white placeholder-neutral-500 text-sm focus:outline-none focus:border-amber-400 transition-all">
                    @error('email')
                        <p class="text-[11px] text-red-400 mt-1 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Password -->
                <div>
                    <label for="password" class="block text-xs font-bold uppercase tracking-wider text-neutral-300 mb-1.5">
                        Kata Sandi
                    </label>
                    <input type="password" 
                           id="password" 
                           name="password" 
                           required 
                           placeholder="Minimal 6 karakter" 
                           class="w-full px-4 py-3 rounded-xl bg-black/50 border @error('password') border-red-500 @else border-white/10 @enderror text-white placeholder-neutral-500 text-sm focus:outline-none focus:border-amber-400 transition-all">
                    @error('password')
                        <p class="text-[11px] text-red-400 mt-1 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Password Confirmation -->
                <div>
                    <label for="password_confirmation" class="block text-xs font-bold uppercase tracking-wider text-neutral-300 mb-1.5">
                        Konfirmasi Kata Sandi
                    </label>
                    <input type="password" 
                           id="password_confirmation" 
                           name="password_confirmation" 
                           required 
                           placeholder="Ulangi kata sandi" 
                           class="w-full px-4 py-3 rounded-xl bg-black/50 border border-white/10 text-white placeholder-neutral-500 text-sm focus:outline-none focus:border-amber-400 transition-all">
                </div>

                <div class="pt-2">
                    <button type="submit" 
                            class="w-full py-3.5 px-6 rounded-full bg-white text-black hover:bg-amber-400 font-extrabold text-xs uppercase tracking-widest transition-all duration-300 transform hover:scale-[1.01] shadow-xl">
                        Daftar Sebagai Pelanggan
                    </button>
                </div>
            </form>

            <div class="mt-6 pt-6 border-t border-white/10 text-center text-xs text-neutral-400">
                Sudah memiliki akun? 
                <a href="{{ route('login') }}" class="text-amber-400 hover:text-amber-300 font-bold underline underline-offset-4 ml-1">
                    Masuk di sini &rarr;
                </a>
            </div>
        </div>

    </div>
</section>
@endsection
