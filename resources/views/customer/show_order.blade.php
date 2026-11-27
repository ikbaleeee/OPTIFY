@extends('layouts.app')

@section('title', 'Faktur & Lacak Pesanan #' . $order->id . ' — OPTIFY')

@section('content')
<div class="bg-[#0e1014] min-h-screen py-10">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
        
        <!-- Breadcrumb / Back Navigation -->
        <div class="flex items-center justify-between">
            <a href="{{ route('customer.orders') }}" class="inline-flex items-center gap-2 text-xs font-semibold text-neutral-400 hover:text-white transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                <span>Kembali ke Riwayat Pesanan</span>
            </a>
            <span class="text-xs font-mono text-neutral-500">Invoice ID: OPTIFY-{{ str_pad($order->id, 5, '0', STR_PAD_LEFT) }}</span>
        </div>

        <!-- 1. Shopee-Style Live Package Tracking Stepper & Timeline Card -->
        <div class="bg-neutral-900/80 border border-white/10 rounded-3xl p-6 sm:p-8 shadow-2xl space-y-6 backdrop-blur-md">
            
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-b border-white/10 pb-6">
                <div>
                    <div class="flex items-center gap-2">
                        <span class="px-2.5 py-1 rounded-full bg-amber-400/10 border border-amber-400/30 text-amber-300 font-mono text-[10px] font-bold uppercase tracking-wider">
                            Shopee-Style Live Tracking
                        </span>
                        <span class="text-xs text-neutral-400">Ekspedisi: <strong class="text-white">{{ $order->courier_name }}</strong></span>
                    </div>
                    <h2 class="font-display text-xl sm:text-2xl font-black text-white uppercase tracking-tight mt-1">
                        Pelacakan Perjalanan Paket
                    </h2>
                </div>

                <div class="bg-black/50 border border-white/10 rounded-2xl px-4 py-2 flex items-center justify-between sm:justify-end gap-3 text-xs">
                    <div>
                        <span class="text-[10px] text-neutral-500 uppercase block font-bold">Nomor Resi</span>
                        <span class="font-mono font-bold text-amber-400 text-sm tracking-wider" id="trackingResiText">{{ $order->tracking_number }}</span>
                    </div>
                    <button type="button" 
                            onclick="navigator.clipboard.writeText('{{ $order->tracking_number }}'); alert('Nomor resi berhasil disalin!');" 
                            class="px-2.5 py-1 rounded-lg bg-white/10 hover:bg-white/20 text-neutral-300 hover:text-white text-[10px] font-bold transition-all">
                        Salin
                    </button>
                </div>
            </div>

            <!-- Stepper Progress Bar (Shopee Style) -->
            @php
                $stepIndex = match($order->status) {
                    'menunggu' => 1,
                    'diproses' => 2,
                    'dikirim' => 3,
                    'tiba' => 4,
                    'selesai' => 5,
                    default => 1,
                };
            @endphp
            <div class="relative py-4">
                <div class="hidden sm:block absolute top-1/2 left-0 right-0 h-1 bg-white/10 -translate-y-1/2 z-0"></div>
                <div class="hidden sm:block absolute top-1/2 left-0 h-1 bg-amber-400 -translate-y-1/2 z-0 transition-all duration-500" 
                     style="width: {{ ($stepIndex - 1) * 25 }}%"></div>

                <div class="grid grid-cols-2 sm:grid-cols-5 gap-4 relative z-10 text-center">
                    <!-- Step 1: Pesanan Dibuat -->
                    <div class="flex flex-col items-center">
                        <div class="w-8 h-8 rounded-full flex items-center justify-center text-xs font-bold transition-all {{ $stepIndex >= 1 ? 'bg-amber-400 text-black shadow-lg shadow-amber-400/30' : 'bg-neutral-800 text-neutral-500' }}">
                            1
                        </div>
                        <span class="text-[11px] font-bold mt-2 {{ $stepIndex >= 1 ? 'text-white' : 'text-neutral-500' }}">Pesanan Dibuat</span>
                        <span class="text-[9px] text-neutral-400 font-mono">{{ $order->created_at ? $order->created_at->format('d/m H:i') : '-' }}</span>
                    </div>

                    <!-- Step 2: Bayar / Gudang -->
                    <div class="flex flex-col items-center">
                        <div class="w-8 h-8 rounded-full flex items-center justify-center text-xs font-bold transition-all {{ $stepIndex >= 2 ? 'bg-amber-400 text-black shadow-lg shadow-amber-400/30' : 'bg-neutral-800 text-neutral-500' }}">
                            2
                        </div>
                        <span class="text-[11px] font-bold mt-2 {{ $stepIndex >= 2 ? 'text-white' : 'text-neutral-500' }}">Packing Gudang</span>
                        <span class="text-[9px] text-neutral-400">QC Lensa & Frame</span>
                    </div>

                    <!-- Step 3: Dikirim Kurir -->
                    <div class="flex flex-col items-center">
                        <div class="w-8 h-8 rounded-full flex items-center justify-center text-xs font-bold transition-all {{ $stepIndex >= 3 ? 'bg-amber-400 text-black shadow-lg shadow-amber-400/30' : 'bg-neutral-800 text-neutral-500' }}">
                            3
                        </div>
                        <span class="text-[11px] font-bold mt-2 {{ $stepIndex >= 3 ? 'text-white' : 'text-neutral-500' }}">Sedang Dikirim</span>
                        <span class="text-[9px] text-neutral-400">{{ $order->courier_name }}</span>
                    </div>

                    <!-- Step 4: Paket Tiba -->
                    <div class="flex flex-col items-center">
                        <div class="w-8 h-8 rounded-full flex items-center justify-center text-xs font-bold transition-all {{ $stepIndex >= 4 ? 'bg-purple-500 text-white shadow-lg shadow-purple-500/30' : 'bg-neutral-800 text-neutral-500' }}">
                            4
                        </div>
                        <span class="text-[11px] font-bold mt-2 {{ $stepIndex >= 4 ? 'text-purple-300' : 'text-neutral-500' }}">Paket Tiba</span>
                        <span class="text-[9px] text-neutral-400">Konfirmasi Kurir</span>
                    </div>

                    <!-- Step 5: Selesai -->
                    <div class="flex flex-col items-center col-span-2 sm:col-span-1">
                        <div class="w-8 h-8 rounded-full flex items-center justify-center text-xs font-bold transition-all {{ $stepIndex >= 5 ? 'bg-emerald-500 text-black shadow-lg shadow-emerald-500/30' : 'bg-neutral-800 text-neutral-500' }}">
                            5
                        </div>
                        <span class="text-[11px] font-bold mt-2 {{ $stepIndex >= 5 ? 'text-emerald-400' : 'text-neutral-500' }}">Pesanan Selesai</span>
                        <span class="text-[9px] text-neutral-400">Ulasan & Garansi</span>
                    </div>
                </div>
            </div>

            <!-- Checkpoint History Timeline (Shopee Style Log) -->
            <div class="bg-black/40 border border-white/5 rounded-2xl p-5 space-y-4">
                <div class="flex items-center justify-between text-xs">
                    <span class="font-bold text-white uppercase tracking-wider text-[11px]">Riwayat Perjalanan Paket</span>
                    <span class="text-[10px] text-emerald-400 font-mono">Live Terkoneksi Sistem Kurir</span>
                </div>

                <div class="space-y-4 relative border-l-2 border-white/10 ml-3 pl-4">
                    @forelse(array_reverse($order->tracking_checkpoints) as $index => $cp)
                        <div class="relative group">
                            <!-- Bullet Indicator -->
                            <div class="absolute -left-[23px] top-1 w-3 h-3 rounded-full {{ $loop->first ? 'bg-amber-400 ring-4 ring-amber-400/20' : 'bg-neutral-700' }}"></div>
                            <div class="space-y-0.5">
                                <div class="flex items-center justify-between gap-2">
                                    <span class="text-xs font-bold {{ $loop->first ? 'text-amber-300' : 'text-neutral-300' }}">
                                        {{ $cp['title'] }}
                                    </span>
                                    <span class="text-[10px] font-mono text-neutral-500 shrink-0">{{ $cp['time'] }}</span>
                                </div>
                                <p class="text-[11px] text-neutral-400 leading-relaxed">{{ $cp['desc'] }}</p>
                            </div>
                        </div>
                    @empty
                        <div class="text-xs text-neutral-500 py-2">
                            Belum ada checkpoint pengiriman. Paket sedang disiapkan oleh staf Optify.
                        </div>
                    @endforelse
                </div>
            </div>

            <!-- 2. Courier Arrival Notification & 1-Week Auto-Completion Notice (Foto 2) -->
            @if($order->status === 'tiba')
                <div class="p-5 rounded-2xl bg-purple-500/10 border border-purple-500/30 space-y-4">
                    <div class="flex items-start gap-3">
                        <div class="w-10 h-10 rounded-full bg-purple-500/20 text-purple-300 flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        </div>
                        <div class="space-y-1">
                            <h3 class="font-bold text-white text-sm">
                                📦 Paket Kacamata Anda Telah Tiba di Alamat Tujuan!
                            </h3>
                            <p class="text-xs text-purple-200/90 leading-relaxed">
                                Pihak kurir <strong>{{ $order->courier_name }}</strong> telah mengonfirmasi bahwa kacamata pesanan Anda telah sampai dan diterima dengan baik pada <strong>{{ $order->arrived_at ? $order->arrived_at->format('d F Y, H:i') : now()->format('d F Y') }}</strong>.
                            </p>
                            <p class="text-[11px] text-neutral-300 mt-2 bg-black/40 p-2.5 rounded-xl border border-white/5">
                                ⏳ <strong>Aturan Otomatis Selesai:</strong> Jika Anda tidak menyelesaikan pesanan secara mandiri, sistem Optify akan otomatis menyelesaikan pesanan dalam <strong>{{ $order->days_until_auto_complete }} hari ke depan</strong> (Batas waktu: {{ $order->auto_complete_deadline ? $order->auto_complete_deadline->format('d F Y, H:i') : '' }}).
                            </p>
                        </div>
                    </div>

                    <!-- Customer Manual Complete Button -->
                    <form action="{{ route('customer.orders.complete', $order->id) }}" method="POST">
                        @csrf
                        <button type="submit" class="w-full py-3.5 rounded-full bg-emerald-500 hover:bg-emerald-400 text-black font-extrabold text-xs uppercase tracking-widest transition-all shadow-lg">
                            ✓ Konfirmasi Kacamata Diterima & Beri Ulasan
                        </button>
                    </form>
                </div>
            @endif

            <!-- If Already Completed Banner -->
            @if($order->status === 'selesai')
                <div class="p-4 rounded-2xl bg-emerald-500/10 border border-emerald-500/30 flex items-center gap-3 text-xs text-emerald-300">
                    <svg class="w-5 h-5 text-emerald-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <div>
                        <strong class="font-bold text-white uppercase tracking-wider">✓ Pesanan Telah Selesai</strong>
                        <p class="text-[11px] text-emerald-400/90">Kacamata Anda bergaransi resmi 1 tahun. Anda dapat memberikan atau melihat ulasan produk Anda di bawah.</p>
                    </div>
                </div>
            @endif

        </div>

        <!-- 3. Customer Product Reviews & Ratings (Foto 2 Requirement) -->
        @if(in_array($order->status, ['tiba', 'selesai'], true))
            <div class="bg-neutral-900/80 border border-white/10 rounded-3xl p-6 sm:p-8 shadow-2xl space-y-6 backdrop-blur-md">
                <div class="flex items-center justify-between border-b border-white/10 pb-4">
                    <div>
                        <span class="text-[10px] font-bold uppercase tracking-wider text-amber-400 font-mono">Ulasan Pelanggan</span>
                        <h2 class="font-display text-xl font-black text-white uppercase tracking-tight">
                            Beri Penilaian & Komentar Kacamata
                        </h2>
                    </div>
                    <span class="text-xs text-neutral-400">Pembeli Terverifikasi</span>
                </div>

                <div class="space-y-6">
                    @foreach($order->orderDetails as $item)
                        @php
                            $existingReview = $orderReviews[$item->product_id] ?? null;
                        @endphp

                        <div class="p-5 rounded-2xl bg-black/40 border border-white/5 space-y-4">
                            <div class="flex items-center gap-4">
                                <div class="w-14 h-14 rounded-xl bg-neutral-950 overflow-hidden shrink-0 border border-white/10">
                                    @if($item->product)
                                        <img src="{{ $item->product->image_url }}" alt="{{ $item->product->nama_produk }}" class="w-full h-full object-cover">
                                    @endif
                                </div>
                                <div>
                                    <h4 class="font-bold text-white text-sm">{{ $item->product->nama_produk ?? 'Kacamata' }}</h4>
                                    <div class="text-xs text-neutral-400">{{ $item->jumlah }} unit &times; {{ $item->formatted_harga }}</div>
                                </div>
                            </div>

                            @if($existingReview)
                                <!-- Already Submitted Review -->
                                <div class="p-4 rounded-xl bg-neutral-900/90 border border-emerald-500/30 space-y-2">
                                    <div class="flex items-center justify-between">
                                        <div class="flex items-center gap-2">
                                            <div class="text-amber-400 text-sm">
                                                @for($s = 1; $s <= 5; $s++)
                                                    {{ $s <= $existingReview['rating'] ? '★' : '☆' }}
                                                @endfor
                                            </div>
                                            <span class="text-xs font-bold text-white font-mono">{{ $existingReview['rating'] }}/5</span>
                                        </div>
                                        <span class="text-[10px] text-emerald-400 font-bold uppercase">✓ Ulasan Anda Telah Terbit</span>
                                    </div>
                                    <p class="text-xs text-neutral-200 leading-relaxed italic">
                                        "{{ $existingReview['comment'] }}"
                                    </p>
                                    <div class="text-[10px] text-neutral-500 font-mono">
                                        Diulas pada: {{ $existingReview['created_at'] }}
                                    </div>
                                </div>
                            @else
                                <!-- Review Form -->
                                <form action="{{ route('customer.orders.review', $order->id) }}" method="POST" class="space-y-3">
                                    @csrf
                                    <input type="hidden" name="product_id" value="{{ $item->product_id }}">

                                    <div>
                                        <label class="block text-xs font-bold uppercase text-neutral-300 mb-1.5">
                                            Penilaian Kualitas Produk (1-5 Bintang) <span class="text-amber-400">*</span>
                                        </label>
                                        <div class="flex items-center gap-4 text-xs">
                                            @for($i = 5; $i >= 1; $i--)
                                                <label class="flex items-center gap-1.5 cursor-pointer text-neutral-300 hover:text-amber-400">
                                                    <input type="radio" name="rating" value="{{ $i }}" {{ $i === 5 ? 'checked' : '' }} class="text-amber-400 focus:ring-0">
                                                    <span class="font-bold">{{ $i }} ★</span>
                                                </label>
                                            @endfor
                                        </div>
                                    </div>

                                    <div>
                                        <label for="comment_{{ $item->product_id }}" class="block text-xs font-bold uppercase text-neutral-300 mb-1.5">
                                            Komentar Ulasan Kacamata <span class="text-amber-400">*</span>
                                        </label>
                                        <textarea id="comment_{{ $item->product_id }}" 
                                                  name="comment" 
                                                  rows="3" 
                                                  required 
                                                  placeholder="Bagaimana kejernihan lensa, kenyamanan bingkai frame di hidung & telinga, serta kualitas packaging kacamata Optify Anda?" 
                                                  class="w-full px-4 py-3 rounded-xl bg-neutral-900 border border-white/10 text-white placeholder-neutral-500 text-xs focus:outline-none focus:border-amber-400 leading-relaxed"></textarea>
                                    </div>

                                    <button type="submit" class="px-5 py-2.5 rounded-full bg-amber-400 hover:bg-amber-300 text-black font-extrabold text-xs uppercase tracking-wider transition-all">
                                        Kirim Ulasan & Penilaian &rarr;
                                    </button>
                                </form>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        <!-- 4. Main Invoice & Billing Card -->
        <div class="bg-neutral-900/80 border border-white/10 rounded-3xl p-6 sm:p-10 shadow-2xl space-y-8 backdrop-blur-md">
            
            <!-- Invoice Header -->
            <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-6 border-b border-white/10 pb-8">
                <div>
                    <div class="flex items-center gap-2 mb-2">
                        <span class="font-display text-2xl font-black tracking-widest text-white">OPTIFY</span>
                        <span class="w-1.5 h-1.5 rounded-full bg-amber-400"></span>
                    </div>
                    <p class="text-xs text-neutral-400">PT Optify Visionary Optical Indonesia</p>
                    <p class="text-xs text-neutral-400">Layanan Pelanggan: support@optify.id • 0800-1-OPTIFY</p>
                </div>

                <div class="sm:text-right space-y-1">
                    <span class="px-3 py-1 rounded-full text-xs font-mono font-bold bg-white/10 text-amber-400">
                        Pesanan #{{ $order->id }}
                    </span>
                    <div class="text-xs text-neutral-400 pt-1">
                        Tanggal: <strong class="text-white">{{ $order->tanggal_pesanan ? $order->tanggal_pesanan->format('d F Y') : '-' }}</strong>
                    </div>
                    <div>
                        @php
                            $statusStyle = match($order->status) {
                                'menunggu' => 'bg-amber-500/20 text-amber-300 border-amber-500/30',
                                'diproses' => 'bg-blue-500/20 text-blue-300 border-blue-500/30',
                                'dikirim' => 'bg-indigo-500/20 text-indigo-300 border-indigo-500/30',
                                'tiba' => 'bg-purple-500/20 text-purple-300 border-purple-500/30',
                                'selesai' => 'bg-emerald-500/20 text-emerald-300 border-emerald-500/30',
                                default => 'bg-neutral-800 text-neutral-400 border-white/10',
                            };
                        @endphp
                        <span class="inline-block mt-2 px-3 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider border {{ $statusStyle }}">
                            Status Pesanan: {{ $order->status }}
                        </span>
                    </div>
                </div>
            </div>

            <!-- Customer & Delivery Info -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 p-5 rounded-2xl bg-black/40 border border-white/5 text-xs">
                <div>
                    <span class="text-neutral-500 font-bold uppercase tracking-wider block mb-1">Informasi Pemesan</span>
                    <div class="font-bold text-white text-sm">{{ $order->user->name ?? 'Pelanggan' }}</div>
                    <div class="text-neutral-300">{{ $order->user->email ?? '-' }}</div>
                </div>
                <div>
                    <span class="text-neutral-500 font-bold uppercase tracking-wider block mb-1">Tujuan Pengiriman & Kurir</span>
                    <div class="text-neutral-200 font-medium leading-relaxed">
                        {{ $order->alamat_pengiriman ?? 'Alamat dicatat pada instruksi pengiriman kurir.' }}
                    </div>
                    <div class="text-neutral-400 mt-1">Kurir: <strong class="text-white font-mono">{{ $order->courier_name }} ({{ $order->tracking_number }})</strong></div>
                    <div class="text-neutral-400">Metode Bayar: <strong class="text-white">{{ $order->metode_bayar_utama }}</strong></div>
                </div>
            </div>

            <!-- Itemized Table -->
            <div class="space-y-4">
                <h3 class="text-xs font-bold uppercase tracking-widest text-neutral-300">Rincian Kacamata yang Dipesan</h3>
                <div class="divide-y divide-white/5 border border-white/10 rounded-2xl overflow-hidden bg-black/30">
                    @foreach($order->orderDetails as $item)
                        <div class="p-4 flex items-center justify-between gap-4 text-xs">
                            <div class="flex items-center gap-4">
                                <div class="w-14 h-14 rounded-xl bg-neutral-950 overflow-hidden shrink-0 border border-white/10">
                                    @if($item->product)
                                        <img src="{{ $item->product->image_url }}" alt="{{ $item->product->nama_produk }}" class="w-full h-full object-cover">
                                    @endif
                                </div>
                                <div>
                                    <div class="font-bold text-white text-sm">{{ $item->product->nama_produk ?? 'Kacamata' }}</div>
                                    <div class="text-neutral-400">{{ $item->jumlah }} unit &times; {{ $item->formatted_harga }}</div>
                                </div>
                            </div>
                            <div class="font-mono font-bold text-white text-sm">
                                {{ $item->formatted_subtotal }}
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Accurate Subtotal, Ongkir & Total Breakdown (100% Guaranteed Consistency) -->
            <div class="p-5 rounded-2xl bg-black/40 border border-white/5 space-y-2.5 text-xs">
                <div class="flex justify-between items-center text-neutral-400">
                    <span>Subtotal Kacamata</span>
                    <span class="font-mono text-white">{{ $order->formatted_subtotal }}</span>
                </div>
                <div class="flex justify-between items-center text-neutral-400">
                    <span>Biaya Pengiriman ({{ $order->courier_name }})</span>
                    @if($order->ongkir <= 0)
                        <span class="text-emerald-400 font-bold uppercase text-[11px]">Gratis Ongkir (Belanja &ge; Rp 1.000.000)</span>
                    @else
                        <span class="font-mono text-amber-300 font-semibold">{{ $order->formatted_ongkir }}</span>
                    @endif
                </div>
                <div class="pt-3 border-t border-white/10 flex justify-between items-center text-sm">
                    <span class="font-bold text-white uppercase tracking-wider">Total Pembayaran</span>
                    <span class="font-display text-2xl font-black text-amber-400">
                        {{ $order->formatted_total }}
                    </span>
                </div>
            </div>

            <!-- Payment Status & Staff Verification Note -->
            <div class="p-6 rounded-2xl bg-neutral-900 border border-white/10 space-y-4">
                <div class="flex items-center justify-between">
                    <h3 class="text-xs font-bold uppercase tracking-widest text-neutral-300">
                        Status & Instruksi Pembayaran
                    </h3>
                    @if($order->payment && $order->payment->status_pembayaran === 'lunas')
                        <span class="px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider bg-emerald-500/20 text-emerald-300 border border-emerald-500/30">
                            ✓ Pembayaran Terverifikasi Lunas
                        </span>
                    @else
                        <span class="px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider bg-amber-500/20 text-amber-300 border border-amber-500/30">
                            ⏳ Menunggu Verifikasi Staf
                        </span>
                    @endif
                </div>

                @if($order->payment && $order->payment->status_pembayaran === 'lunas')
                    <div class="p-4 rounded-xl bg-emerald-500/10 border border-emerald-500/20 text-xs text-emerald-300 space-y-2">
                        <div class="flex items-center gap-2 font-bold">
                            <svg class="w-4 h-4 text-emerald-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            <span>Pembayaran Anda telah diverifikasi lunas oleh staf Optify.</span>
                        </div>
                        <div class="text-[11px] text-emerald-400/90 leading-relaxed">
                            Diverifikasi pada: {{ $order->payment->tanggal_pembayaran ? $order->payment->tanggal_pembayaran->format('d F Y') : now()->format('d F Y') }}. Kacamata Anda sedang dalam penyiapan paket & pengiriman kurir.
                        </div>
                        @if($order->payment->bukti_transfer_url)
                            <div class="pt-2 border-t border-emerald-500/20 flex items-center justify-between">
                                <span class="text-[11px] text-neutral-400">Struk Pembayaran:</span>
                                <a href="{{ $order->payment->bukti_transfer_url }}" target="_blank" class="inline-flex items-center gap-1.5 px-3 py-1 rounded-lg bg-emerald-500/20 hover:bg-emerald-500/30 text-emerald-300 font-semibold text-[11px] transition-all">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                    Lihat Struk
                                </a>
                            </div>
                        @endif
                    </div>
                @else
                    <!-- Unpaid Instructions -->
                    <div class="p-4 rounded-xl bg-black/60 border border-white/10 text-xs space-y-3">
                        <div class="text-neutral-300">
                            Silakan lakukan transfer sejumlah <strong class="text-amber-400 font-mono text-sm">{{ $order->formatted_total }}</strong> ke rekening resmi:
                        </div>
                        <div class="p-3 rounded-lg bg-neutral-900 border border-white/10 flex items-center justify-between">
                            <div>
                                <span class="text-neutral-500 text-[10px] uppercase block">{{ $order->metode_bayar_utama }}</span>
                                <span class="font-mono text-base font-bold text-white tracking-widest">8271 0812 3456 7890</span>
                            </div>
                            <span class="text-[10px] font-bold text-neutral-400">A.N. PT OPTIFY VISION</span>
                        </div>
                    </div>

                    @if($order->payment && $order->payment->hasBuktiTransfer())
                        <!-- Receipt Already Uploaded Card -->
                        <div class="p-4 rounded-xl bg-amber-500/10 border border-amber-500/30 text-xs space-y-3">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-2 text-amber-300 font-bold">
                                    <svg class="w-4 h-4 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                    <span>Struk Transfer Telah Terkirim</span>
                                </div>
                                <span class="text-[10px] px-2 py-0.5 rounded bg-amber-400/20 text-amber-300 font-mono">Sedang Diverifikasi</span>
                            </div>

                            <div class="flex items-center gap-4 bg-black/40 p-3 rounded-lg border border-white/5">
                                <a href="{{ $order->payment->bukti_transfer_url }}" target="_blank" class="w-16 h-16 rounded-lg bg-neutral-950 border border-white/10 overflow-hidden shrink-0 group relative block">
                                    <img src="{{ $order->payment->bukti_transfer_url }}" alt="Struk Transfer" class="w-full h-full object-cover group-hover:scale-110 transition-transform">
                                    <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 flex items-center justify-center transition-opacity">
                                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                                    </div>
                                </a>
                                <div class="space-y-1">
                                    <div class="text-[11px] text-neutral-300 font-semibold">Tangkapan Layar / Foto Struk</div>
                                    @if($order->payment->catatan_transfer)
                                        <div class="text-[10px] text-neutral-400 italic">"{{ $order->payment->catatan_transfer }}"</div>
                                    @endif
                                    <a href="{{ $order->payment->bukti_transfer_url }}" target="_blank" class="text-amber-400 hover:text-amber-300 text-[11px] font-bold inline-flex items-center gap-1 underline underline-offset-2">
                                        Buka Gambar Ukuran Penuh &rarr;
                                    </a>
                                </div>
                            </div>

                            <div class="text-[11px] text-neutral-400">
                                ℹ️ Tim staf operasional Optify sedang memeriksa mutasi rekening. Anda tidak perlu mengunggah ulang kecuali struk yang dikirimkan salah.
                            </div>

                            <button type="button" 
                                    onclick="document.getElementById('formReuploadReceipt').classList.toggle('hidden')" 
                                    class="text-[11px] text-neutral-400 hover:text-white underline underline-offset-2 transition-colors">
                                Perlu ganti atau unggah ulang struk baru?
                            </button>
                        </div>
                    @endif

                    <!-- Upload Form (Always visible if no receipt, or toggled if re-uploading) -->
                    <div id="formReuploadReceipt" class="{{ $order->payment && $order->payment->hasBuktiTransfer() ? 'hidden' : '' }} p-4 rounded-xl bg-neutral-950 border border-white/10 space-y-4">
                        <div class="space-y-1">
                            <h4 class="text-xs font-bold text-white uppercase tracking-wider">
                                Unggah Struk Bukti Transfer
                            </h4>
                            <p class="text-[11px] text-neutral-400">
                                Lampirkan tangkapan layar m-banking atau foto bukti transfer ATM Anda agar staf dapat memvalidasi lebih cepat.
                            </p>
                        </div>

                        <form action="{{ route('customer.orders.pay', $order->id) }}" method="POST" enctype="multipart/form-data" class="space-y-3">
                            @csrf
                            
                            <!-- File Input with preview -->
                            <div>
                                <label for="receiptFileInput" class="block border-2 border-dashed border-white/20 hover:border-amber-400/50 rounded-xl p-4 text-center cursor-pointer transition-colors group bg-black/40">
                                    <div id="receiptPreviewBox" class="hidden mb-2 flex justify-center">
                                        <img id="receiptPreviewImg" src="" alt="Preview Struk" class="max-h-36 rounded-lg object-contain border border-white/20">
                                    </div>
                                    <div id="receiptPlaceholder" class="space-y-1">
                                        <svg class="w-8 h-8 text-neutral-500 group-hover:text-amber-400 mx-auto transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                        <div class="text-xs font-bold text-neutral-300 group-hover:text-amber-400 transition-colors">
                                            Klik untuk Memilih Foto Struk Transfer
                                        </div>
                                        <div class="text-[10px] text-neutral-500">
                                            Format JPG, PNG, atau WEBP (Maksimal 5MB)
                                        </div>
                                    </div>
                                    <input type="file" 
                                           id="receiptFileInput" 
                                           name="bukti_transfer" 
                                           accept="image/jpeg,image/png,image/jpg,image/webp" 
                                           required 
                                           class="hidden" 
                                           onchange="previewReceiptImage(this)">
                                </label>
                                @error('bukti_transfer')
                                    <p class="text-[11px] text-red-400 mt-1 font-medium">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Optional Note -->
                            <div>
                                <label for="catatan_transfer" class="block text-[10px] font-bold uppercase tracking-wider text-neutral-400 mb-1">
                                    Catatan Pengirim (Opsional)
                                </label>
                                <input type="text" 
                                       id="catatan_transfer" 
                                       name="catatan_transfer" 
                                       placeholder="Contoh: Transfer via BCA a.n. Budi Santoso" 
                                       maxlength="255"
                                       class="w-full px-3 py-2 rounded-xl bg-black/60 border border-white/10 text-white placeholder-neutral-500 text-xs focus:outline-none focus:border-amber-400 transition-all">
                            </div>

                            <!-- Submit Button -->
                            <button type="submit" class="w-full py-3 rounded-full bg-amber-400 hover:bg-amber-300 text-black font-extrabold text-xs uppercase tracking-widest transition-all flex items-center justify-center gap-2 shadow-lg">
                                <svg class="w-4 h-4 text-black" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/></svg>
                                <span>Kirim Struk Bukti Transfer</span>
                            </button>
                        </form>
                    </div>

                    <script>
                        function previewReceiptImage(input) {
                            if (input.files && input.files[0]) {
                                const reader = new FileReader();
                                reader.onload = function(e) {
                                    document.getElementById('receiptPreviewImg').src = e.target.result;
                                    document.getElementById('receiptPreviewBox').classList.remove('hidden');
                                    document.getElementById('receiptPlaceholder').classList.add('hidden');
                                };
                                reader.readAsDataURL(input.files[0]);
                            }
                        }
                    </script>
                @endif
            </div>

            <!-- Footer note -->
            <div class="text-center text-[11px] text-neutral-500">
                Terima kasih telah memilih kacamata presisi OPTIFY. Seluruh produk kami dilindungi garansi 1 tahun.
            </div>

        </div>

    </div>
</div>
@endsection
