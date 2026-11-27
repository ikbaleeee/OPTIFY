@extends('layouts.app')

@section('title', 'Masuk ke Akun — OPTIFY')

@section('content')
<section class="py-16 md:py-24 bg-[#0d0f12] flex items-center justify-center">
    <div class="max-w-md w-full mx-auto px-4">
        
        <!-- Header -->
        <div class="text-center space-y-2 mb-8">
            <span class="text-xs font-bold uppercase tracking-[0.3em] text-amber-400">
                AKUN OPTIFY
            </span>
            <h1 class="font-display text-3xl sm:text-4xl font-black text-white uppercase tracking-tight">
                Selamat Datang
            </h1>
            <p class="text-xs text-neutral-400">
                Masuk untuk mengakses pesanan, keranjang belanja, dan penawaran eksklusif.
            </p>
        </div>

        <!-- Login Form Card -->
        <div class="bg-neutral-900/80 border border-white/10 rounded-3xl p-6 sm:p-8 shadow-2xl backdrop-blur-md">
            <form action="{{ route('login.post') }}" method="POST" class="space-y-5">
                @csrf

                <!-- Email -->
                <div>
                    <label for="email" class="block text-xs font-bold uppercase tracking-wider text-neutral-300 mb-2">
                        Alamat Email
                    </label>
                    <input type="email" 
                           id="email" 
                           name="email" 
                           value="{{ old('email') }}" 
                           required 
                           autocomplete="email"
                           autofocus
                           placeholder="nama@email.com" 
                           class="w-full px-4 py-3 rounded-xl bg-black/50 border @error('email') border-red-500 @else border-white/10 @enderror text-white placeholder-neutral-500 text-sm focus:outline-none focus:border-amber-400 transition-all">
                    @error('email')
                        <p class="text-[11px] text-red-400 mt-1.5 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Password -->
                <div>
                    <div class="flex items-center justify-between mb-2">
                        <label for="password" class="block text-xs font-bold uppercase tracking-wider text-neutral-300">
                            Kata Sandi
                        </label>
                    </div>
                    <input type="password" 
                           id="password" 
                           name="password" 
                           required 
                           placeholder="••••••••" 
                           class="w-full px-4 py-3 rounded-xl bg-black/50 border @error('password') border-red-500 @else border-white/10 @enderror text-white placeholder-neutral-500 text-sm focus:outline-none focus:border-amber-400 transition-all">
                    @error('password')
                        <p class="text-[11px] text-red-400 mt-1.5 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Remember Me -->
                <div class="flex items-center justify-between text-xs">
                    <label class="flex items-center gap-2 text-neutral-400 cursor-pointer">
                        <input type="checkbox" name="remember" class="rounded bg-black/50 border-white/20 text-amber-400 focus:ring-0">
                        <span>Ingat saya di perangkat ini</span>
                    </label>
                </div>

                <!-- Submit Button -->
                <button type="submit" 
                        class="w-full py-3.5 px-6 rounded-full bg-white text-black hover:bg-amber-400 font-extrabold text-xs uppercase tracking-widest transition-all duration-300 transform hover:scale-[1.01] shadow-xl">
                    Masuk ke Akun
                </button>
            </form>

            <div class="mt-6 pt-6 border-t border-white/10 text-center text-xs text-neutral-400">
                Belum memiliki akun? 
                <a href="{{ route('register') }}" class="text-amber-400 hover:text-amber-300 font-bold underline underline-offset-4 ml-1">
                    Daftar Sekarang &rarr;
                </a>
            </div>
        </div>

    </div>
</section>
@endsection
