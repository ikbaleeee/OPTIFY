@extends('layouts.app')

@section('title', 'Checkout Pembayaran — OPTIFY')

@section('content')
<section class="py-12 bg-[#0e1014] min-h-[80vh]">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
        
        <div>
            <span class="text-xs font-bold uppercase tracking-[0.3em] text-amber-400">
                CHECKOUT PESANAN
            </span>
            <h1 class="font-display text-3xl sm:text-4xl font-black text-white uppercase tracking-tight">
                Penyelesaian Pesanan
            </h1>
            <p class="text-xs text-neutral-400">Pastikan alamat pengiriman lengkap, pilihan kurir, dan metode pembayaran Anda telah sesuai.</p>
        </div>

        <!-- Free Shipping Threshold Banner (Dynamic) -->
        <div id="bannerFreeShipping" class="{{ $isFreeShipping ? '' : 'hidden' }} p-4 rounded-2xl bg-emerald-500/10 border border-emerald-500/30 flex items-center gap-3 text-xs text-emerald-300">
            <div class="w-8 h-8 rounded-full bg-emerald-500/20 text-emerald-400 flex items-center justify-center shrink-0">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
            </div>
            <div>
                <strong class="font-bold text-white uppercase tracking-wider">🎉 Selamat! Anda Mendapatkan Gratis Ongkir!</strong>
                <p class="text-[11px] text-emerald-400/90 mt-0.5">Total pesanan Anda telah mencapai &ge; Rp 1.000.000. Biaya pengiriman ke seluruh alamat adalah Rp 0.</p>
            </div>
        </div>

        <div id="bannerPaidShipping" class="{{ !$isFreeShipping ? '' : 'hidden' }} p-4 rounded-2xl bg-amber-500/10 border border-amber-500/30 flex items-center gap-3 text-xs text-amber-300">
            <div class="w-8 h-8 rounded-full bg-amber-500/20 text-amber-400 flex items-center justify-center shrink-0">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
            <div class="flex-1">
                <div class="flex justify-between items-center mb-1">
                    <strong class="font-bold text-white uppercase tracking-wider text-[11px]">Dapatkan Gratis Ongkir Belanja &ge; Rp 1.000.000</strong>
                    <span id="textRemainingFreeShipping" class="text-[11px] font-mono text-amber-400 font-bold">
                        Kurang Rp {{ number_format(max(0, 1000000 - $subtotal), 0, ',', '.') }} lagi
                    </span>
                </div>
                <!-- Progress bar -->
                <div class="w-full bg-black/50 h-2 rounded-full overflow-hidden border border-white/5">
                    <div id="progressBarFreeShipping" class="bg-amber-400 h-full rounded-full transition-all duration-500" style="width: {{ min(100, ($subtotal / 1000000) * 100) }}%"></div>
                </div>
                <p class="text-[10px] text-neutral-400 mt-1">Belanja di bawah Rp 1.000.000 dikenakan ongkos kirim standar transparan Rp 20.000 (tidak ada kenaikan biaya tak terduga).</p>
            </div>
        </div>

        <form action="{{ route('checkout.store') }}" method="POST" id="checkoutForm">
            @csrf

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 items-start">
                
                <!-- Form Inputs (2 Cols) -->
                <div class="lg:col-span-2 space-y-6">
                    
                    <!-- Section 1: Customer Information & Delivery Address -->
                    <div class="bg-neutral-900/80 border border-white/10 rounded-3xl p-6 sm:p-8 space-y-5 shadow-xl">
                        <div class="flex items-center justify-between flex-wrap gap-2">
                            <div class="flex items-center gap-2">
                                <span class="w-6 h-6 rounded-full bg-amber-400 text-black font-bold text-xs flex items-center justify-center">1</span>
                                <h2 class="font-display text-lg font-black text-white uppercase">Alamat & Lokasi Pengiriman</h2>
                            </div>

                            <!-- Auto-Detect Location Button (GPS) -->
                            <button type="button" 
                                    id="btnAutoDetect"
                                    onclick="autoDetectLocation()" 
                                    class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-amber-400/10 hover:bg-amber-400/20 border border-amber-400/30 text-amber-300 text-xs font-bold transition-all">
                                <svg class="w-3.5 h-3.5 text-amber-400 animate-pulse" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                <span id="autoDetectText">📍 Baca Alamat Otomatis (GPS)</span>
                            </button>
                        </div>

                        <!-- Auto Detect Status Notification Banner -->
                        <div id="geoNotice" class="hidden p-3 rounded-xl bg-blue-500/10 border border-blue-500/20 text-xs text-blue-300"></div>

                        <!-- Recipient Name & Phone -->
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                            <div>
                                <label class="block text-neutral-400 font-bold uppercase tracking-wider mb-1.5">Nama Penerima</label>
                                <input type="text" value="{{ $user->name }}" readonly class="w-full px-4 py-3 rounded-xl bg-black/50 border border-white/10 text-white font-medium cursor-not-allowed">
                            </div>
                            <div>
                                <label for="no_hp" class="block text-neutral-300 font-bold uppercase tracking-wider mb-1.5">
                                    Nomor Telepon / WhatsApp <span class="text-amber-400">*</span>
                                </label>
                                <input type="tel" 
                                       id="no_hp" 
                                       name="no_hp" 
                                       required 
                                       value="{{ old('no_hp', '0812') }}" 
                                       placeholder="08123456789" 
                                       class="w-full px-4 py-3 rounded-xl bg-black/50 border @error('no_hp') border-red-500 @else border-white/10 @enderror text-white placeholder-neutral-500 text-sm focus:outline-none focus:border-amber-400">
                                @error('no_hp')
                                    <p class="text-[11px] text-red-400 mt-1 font-medium">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <!-- Full Delivery Address (Wajib Isi) -->
                        <div>
                            <label for="alamat_lengkap" class="block text-neutral-300 font-bold uppercase tracking-wider text-xs mb-1.5">
                                Alamat Lengkap Pengiriman <span class="text-amber-400">* (Wajib diisi atau gunakan tombol otomatis)</span>
                            </label>
                            <textarea id="alamat_lengkap" 
                                      name="alamat_lengkap" 
                                      rows="3" 
                                      required 
                                      placeholder="Nama jalan, nomor rumah, RT/RW, kelurahan, kecamatan, kota/kabupaten, dan kode pos..." 
                                      class="w-full px-4 py-3 rounded-xl bg-black/50 border @error('alamat_lengkap') border-red-500 @else border-white/10 @enderror text-white placeholder-neutral-500 text-xs focus:outline-none focus:border-amber-400 leading-relaxed">{{ old('alamat_lengkap') }}</textarea>
                            @error('alamat_lengkap')
                                <p class="text-[11px] text-red-400 mt-1 font-medium">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Additional Notes -->
                        <div>
                            <label for="catatan" class="block text-neutral-400 font-bold uppercase tracking-wider text-xs mb-1.5">
                                Catatan Pesanan / Resep Lensa (Opsional)
                            </label>
                            <input type="text" id="catatan" name="catatan" value="{{ old('catatan') }}" placeholder="Contoh: Resep minus R: -1.25, L: -1.00 atau pesan kacamata plano (normal)" class="w-full px-4 py-3 rounded-xl bg-black/50 border border-white/10 text-white placeholder-neutral-500 text-xs focus:outline-none focus:border-amber-400">
                        </div>
                    </div>

                    <!-- Section 2: Courier & Shipping Option (Shopee Style) -->
                    <div class="bg-neutral-900/80 border border-white/10 rounded-3xl p-6 sm:p-8 space-y-4 shadow-xl">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-2">
                                <span class="w-6 h-6 rounded-full bg-amber-400 text-black font-bold text-xs flex items-center justify-center">2</span>
                                <h2 class="font-display text-lg font-black text-white uppercase">Pilihan Jasa Ekspedisi / Kurir</h2>
                            </div>
                            <span class="text-[11px] text-emerald-400 font-bold">Tarif Transparan & Pasti</span>
                        </div>
                        <p class="text-xs text-neutral-400">Pilih kurir ekspedisi untuk pengiriman kacamata Anda:</p>

                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 pt-1">
                            @foreach($courierOptions as $code => $opt)
                                <label class="relative flex flex-col p-4 rounded-2xl bg-black/40 border border-white/10 hover:border-amber-400/50 cursor-pointer transition-all has-[:checked]:border-amber-400 has-[:checked]:bg-amber-400/5">
                                    <div class="flex items-center justify-between mb-2">
                                        <input type="radio" 
                                               name="kurir" 
                                               value="{{ $code }}" 
                                               {{ $loop->first ? 'checked' : '' }} 
                                               class="text-amber-400 focus:ring-0">
                                        <span class="font-mono text-[10px] uppercase font-bold text-amber-400">
                                            {{ $isFreeShipping ? 'Rp 0' : 'Rp 20.000' }}
                                        </span>
                                    </div>
                                    <div class="text-xs font-bold text-white">{{ $opt['name'] }}</div>
                                    <div class="text-[10px] text-neutral-400 mt-0.5">{{ $opt['eta'] }}</div>
                                </label>
                            @endforeach
                        </div>
                    </div>

                    <!-- Section 3: Payment Method Selection (No COD) -->
                    <div class="bg-neutral-900/80 border border-white/10 rounded-3xl p-6 sm:p-8 space-y-4 shadow-xl">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-2">
                                <span class="w-6 h-6 rounded-full bg-amber-400 text-black font-bold text-xs flex items-center justify-center">3</span>
                                <h2 class="font-display text-lg font-black text-white uppercase">Metode Pembayaran</h2>
                            </div>
                            <span class="text-[11px] text-neutral-400">Non-Tunai Aman (COD Ditiadakan)</span>
                        </div>
                        <p class="text-xs text-neutral-400">Pilih salah satu metode pembayaran resmi di bawah ini (diverifikasi aman oleh staf Optify):</p>

                        <div class="space-y-3 pt-1">
                            <label class="flex items-center justify-between p-4 rounded-2xl bg-black/40 border border-white/10 hover:border-amber-400/50 cursor-pointer transition-all has-[:checked]:border-amber-400 has-[:checked]:bg-amber-400/5">
                                <div class="flex items-center gap-3">
                                    <input type="radio" name="metode_pembayaran" value="Transfer Bank BCA" checked class="text-amber-400 focus:ring-0">
                                    <div>
                                        <div class="text-xs font-bold text-white uppercase">Transfer Bank BCA (Virtual Account / Rekening Resmi)</div>
                                        <div class="text-[11px] text-neutral-400">Diverifikasi oleh tim staf Optify • Proses Cepat</div>
                                    </div>
                                </div>
                                <span class="font-mono text-xs font-bold text-neutral-300">BCA</span>
                            </label>

                            <label class="flex items-center justify-between p-4 rounded-2xl bg-black/40 border border-white/10 hover:border-amber-400/50 cursor-pointer transition-all has-[:checked]:border-amber-400 has-[:checked]:bg-amber-400/5">
                                <div class="flex items-center gap-3">
                                    <input type="radio" name="metode_pembayaran" value="Transfer Bank Mandiri" class="text-amber-400 focus:ring-0">
                                    <div>
                                        <div class="text-xs font-bold text-white uppercase">Transfer Bank Mandiri</div>
                                        <div class="text-[11px] text-neutral-400">Mandiri Bill Payment / Livin'</div>
                                    </div>
                                </div>
                                <span class="font-mono text-xs font-bold text-neutral-300">MANDIRI</span>
                            </label>

                            <label class="flex items-center justify-between p-4 rounded-2xl bg-black/40 border border-white/10 hover:border-amber-400/50 cursor-pointer transition-all has-[:checked]:border-amber-400 has-[:checked]:bg-amber-400/5">
                                <div class="flex items-center gap-3">
                                    <input type="radio" name="metode_pembayaran" value="QRIS (Gopay/OVO/ShopeePay)" class="text-amber-400 focus:ring-0">
                                    <div>
                                        <div class="text-xs font-bold text-white uppercase">QRIS Instant Payment</div>
                                        <div class="text-[11px] text-neutral-400">Scan via Gopay, OVO, Dana, ShopeePay, BCA Mobile</div>
                                    </div>
                                </div>
                                <span class="font-mono text-xs font-bold text-neutral-300">QRIS</span>
                            </label>
                        </div>
                    </div>

                </div>

                <!-- Order Review Card (1 Col) — With Quantity Adjustment in Checkout (Gambar 2) -->
                <div class="bg-neutral-900/80 border border-white/10 rounded-3xl p-6 sm:p-8 space-y-6 shadow-2xl backdrop-blur-md sticky top-28">
                    <div class="flex items-center justify-between">
                        <h2 class="font-display text-lg font-black text-white uppercase tracking-tight">
                            Ringkasan Pesanan
                        </h2>
                        <span class="text-[10px] text-neutral-400 font-mono">Bisa ubah jumlah</span>
                    </div>

                    <!-- Items in Checkout with Interactive + and - Buttons -->
                    <div class="divide-y divide-white/5 max-h-72 overflow-y-auto pr-1">
                        @foreach($items as $id => $item)
                            <div class="py-3 flex items-start justify-between text-xs gap-3" id="item_row_{{ $id }}">
                                <div class="flex-1">
                                    <div class="font-bold text-white leading-snug">{{ $item['nama'] }}</div>
                                    
                                    <!-- Interactive Quantity Modifier in Checkout -->
                                    <div class="flex items-center gap-2 mt-2">
                                        <div class="flex items-center border border-white/20 rounded-full bg-black/60 px-2 py-0.5">
                                            <button type="button" 
                                                    onclick="changeItemQty('{{ $id }}', 'decrease')" 
                                                    id="btn_dec_{{ $id }}"
                                                    class="text-neutral-400 hover:text-white px-2 py-0.5 font-extrabold text-xs transition-colors">-</button>
                                            <span id="qty_{{ $id }}" class="font-mono font-bold text-white text-xs px-2 min-w-[20px] text-center">
                                                {{ $item['jumlah'] }}
                                            </span>
                                            <button type="button" 
                                                    onclick="changeItemQty('{{ $id }}', 'increase')" 
                                                    id="btn_inc_{{ $id }}"
                                                    class="text-neutral-400 hover:text-white px-2 py-0.5 font-extrabold text-xs transition-colors">+</button>
                                        </div>
                                        <span class="text-[10px] text-neutral-400 font-mono">
                                            &times; Rp {{ number_format((float) $item['harga'], 0, ',', '.') }}
                                        </span>
                                    </div>
                                </div>

                                <div class="text-right">
                                    <span id="item_total_{{ $id }}" class="font-mono font-bold text-neutral-200 block text-xs">
                                        Rp {{ number_format((float) $item['harga'] * (int) $item['jumlah'], 0, ',', '.') }}
                                    </span>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div class="space-y-2.5 text-xs border-t border-white/10 pt-4">
                        <div class="flex justify-between items-center text-neutral-400">
                            <span>Subtotal Kacamata</span>
                            <span id="displaySubtotal" class="font-mono text-white">
                                Rp {{ number_format((float) $subtotal, 0, ',', '.') }}
                            </span>
                        </div>
                        <div class="flex justify-between items-center text-neutral-400">
                            <span>Biaya Pengiriman</span>
                            <span id="displayOngkir" class="font-mono font-bold {{ $isFreeShipping ? 'text-emerald-400' : 'text-amber-300' }} uppercase text-xs">
                                {{ $isFreeShipping ? 'GRATIS ONGKIR' : 'Rp ' . number_format((float) $ongkir, 0, ',', '.') }}
                            </span>
                        </div>
                        <div class="pt-3 border-t border-white/10 flex justify-between items-center text-sm font-bold text-white">
                            <span>Total Pembayaran</span>
                            <span id="displayTotal" class="font-display text-2xl font-black text-amber-400">
                                Rp {{ number_format((float) $totalPrice, 0, ',', '.') }}
                            </span>
                        </div>
                    </div>

                    <button type="submit" 
                            id="btnSubmitOrder"
                            class="w-full py-4 rounded-full bg-amber-400 hover:bg-amber-300 text-black font-extrabold text-xs uppercase tracking-widest transition-all duration-300 transform hover:scale-[1.02] shadow-xl">
                        Konfirmasi & Buat Pesanan &rarr;
                    </button>

                    <div class="text-[11px] text-neutral-500 text-center space-y-1">
                        <div>🔒 <strong>Jaminan Harga Pasti:</strong> Biaya ongkir dijamin konsisten dan tidak berubah saat konfirmasi.</div>
                        <div class="text-[10px] text-neutral-400">* Pembayaran akan dicek dan diverifikasi oleh staf operasional.</div>
                    </div>
                </div>

            </div>
        </form>

    </div>
</section>

<!-- Dynamic Quantity Modifier & Geolocation Script -->
<script>
    const csrfToken = '{{ csrf_token() }}';

    // Interactive Quantity Modifier directly in Checkout (Gambar 2)
    async function changeItemQty(productId, action) {
        const btnInc = document.getElementById(`btn_inc_${productId}`);
        const btnDec = document.getElementById(`btn_dec_${productId}`);

        if (btnInc) btnInc.disabled = true;
        if (btnDec) btnDec.disabled = true;

        try {
            const response = await fetch('{{ route("checkout.update.qty") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                },
                body: JSON.stringify({
                    product_id: productId,
                    action: action
                })
            });

            const data = await response.json();

            if (data.success) {
                // Update item qty & subtotal in DOM
                const qtySpan = document.getElementById(`qty_${productId}`);
                const itemTotalSpan = document.getElementById(`item_total_${productId}`);
                if (qtySpan) qtySpan.innerText = data.qty;
                if (itemTotalSpan) itemTotalSpan.innerText = data.item_subtotal;

                // Update summary box
                document.getElementById('displaySubtotal').innerText = data.subtotal;
                document.getElementById('displayOngkir').innerText = data.ongkir;
                document.getElementById('displayTotal').innerText = data.total;

                if (data.is_free_shipping) {
                    document.getElementById('displayOngkir').className = 'font-mono font-bold text-emerald-400 uppercase text-xs';
                    document.getElementById('bannerFreeShipping').classList.remove('hidden');
                    document.getElementById('bannerPaidShipping').classList.add('hidden');
                } else {
                    document.getElementById('displayOngkir').className = 'font-mono font-bold text-amber-300 uppercase text-xs';
                    document.getElementById('bannerFreeShipping').classList.add('hidden');
                    document.getElementById('bannerPaidShipping').classList.remove('hidden');
                    document.getElementById('textRemainingFreeShipping').innerText = `Kurang ${data.formatted_needed} lagi`;
                    document.getElementById('progressBarFreeShipping').style.width = `${data.progress_percent}%`;
                }
            } else if (data.error) {
                alert(data.error);
            }
        } catch (e) {
            console.error('Gagal memperbarui jumlah item:', e);
        } finally {
            if (btnInc) btnInc.disabled = false;
            if (btnDec) btnDec.disabled = false;
        }
    }

    // Auto-detect customer location via HTML5 Geolocation and reverse geocoding
    // Reads address cleanly without inflating shipping fee
    function autoDetectLocation() {
        const btn = document.getElementById('btnAutoDetect');
        const btnText = document.getElementById('autoDetectText');
        const notice = document.getElementById('geoNotice');
        const alamatInput = document.getElementById('alamat_lengkap');

        if (!navigator.geolocation) {
            alert('Browser Anda tidak mendukung deteksi lokasi otomatis. Silakan ketik alamat manual.');
            return;
        }

        btnText.innerText = '⏳ Mendeteksi GPS...';
        btn.classList.add('opacity-75');

        navigator.geolocation.getCurrentPosition(
            async function(position) {
                const userLat = position.coords.latitude;
                const userLon = position.coords.longitude;

                // Reverse Geocoding with OSM Nominatim
                try {
                    const response = await fetch(`https://nominatim.openstreetmap.org/reverse?format=json&lat=${userLat}&lon=${userLon}&zoom=18&addressdetails=1`, {
                        headers: { 'Accept-Language': 'id' }
                    });
                    const data = await response.json();
                    if (data && data.display_name) {
                        alamatInput.value = data.display_name;
                        notice.innerHTML = `📍 <strong>Lokasi Berhasil Terbaca:</strong> ${data.display_name}. Biaya ongkir tetap konsisten sesuai ketentuan.`;
                        notice.classList.remove('hidden');
                    } else {
                        alamatInput.value = `Koordinat GPS: ${userLat.toFixed(5)}, ${userLon.toFixed(5)}`;
                        notice.innerHTML = `📍 <strong>Koordinat Terdeteksi:</strong> ${userLat.toFixed(5)}, ${userLon.toFixed(5)}. Silakan lengkapi nomor rumah & patokan.`;
                        notice.classList.remove('hidden');
                    }
                } catch (e) {
                    alamatInput.value = `Lokasi Terdeteksi GPS (${userLat.toFixed(4)}, ${userLon.toFixed(4)})`;
                    notice.innerHTML = `📍 Lokasi GPS terbaca. Silakan lengkapi nama jalan & nomor rumah.`;
                    notice.classList.remove('hidden');
                }

                btnText.innerText = '✓ Lokasi Terdeteksi';
                btn.classList.remove('opacity-75');
            },
            function(error) {
                btnText.innerText = '📍 Baca Alamat Otomatis (GPS)';
                btn.classList.remove('opacity-75');
                notice.innerHTML = `⚠️ Akses lokasi browser tidak diizinkan. Silakan tulis alamat lengkap pengiriman secara manual.`;
                notice.classList.remove('hidden');
            },
            { timeout: 10000, enableHighAccuracy: true }
        );
    }
</script>
@endsection
