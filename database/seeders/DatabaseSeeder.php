<?php

namespace Database\Seeders;

use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\Payment;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Seed Users (with UUIDs generated automatically)
        $admin = User::firstOrCreate(
            ['email' => 'admin@optify.com'],
            [
                'name' => 'Admin Optify',
                'password' => Hash::make('password'),
                'role' => 'admin',
            ]
        );

        $owner = User::firstOrCreate(
            ['email' => 'owner@optify.com'],
            [
                'name' => 'Owner Optify (Pemilik)',
                'password' => Hash::make('password'),
                'role' => 'owner',
            ]
        );

        $customer = User::firstOrCreate(
            ['email' => 'customer@optify.com'],
            [
                'name' => 'Budi Santoso',
                'password' => Hash::make('password'),
                'role' => 'customer',
            ]
        );

        // 2. Seed Products with customizable fields
        $productsData = [
            [
                'nama_produk' => 'Optify Horizon Pro (AI Smart Glasses)',
                'kategori' => 'Smart Glasses',
                'deskripsi' => 'Kacamata pintar generasi terbaru dengan speaker konduksi audio jernih, built-in voice assistant, lensa adaptif UV400, dan desain ultra-sleek futuristik untuk produktivitas modern.',
                'harga' => 2499000,
                'stok' => 15,
                'material_frame' => 'Titanium Grade 5 Aviasi',
                'teknologi_lensa' => 'UV400 + BlueCut Filter',
                'bobot_frame' => 'Ultra-ringan 14 Gram',
                'bonus_kelengkapan' => 'Free Hardcase & Lap Microfiber Premium',
                'garansi' => '12 Bulan Penggantian Baru',
            ],
            [
                'nama_produk' => 'Optify Titanium Aero (Classic Amber)',
                'kategori' => 'Eyeglasses',
                'deskripsi' => 'Bingkai titanium murni kelas penerbangan ultra-ringan hanya 14 gram. Dilengkapi lensa filter blue-light anti silau serta balutan warna classic amber berkelas.',
                'harga' => 1250000,
                'stok' => 28,
                'material_frame' => 'Titanium Pure Japanese',
                'teknologi_lensa' => 'Anti-Reflective Lenses',
                'bobot_frame' => '14 Gram',
                'bonus_kelengkapan' => 'Free Hardcase Eksklusif',
                'garansi' => '12 Bulan Garansi Toko',
            ],
            [
                'nama_produk' => 'Optify Mirage Smoke (Matte Black)',
                'kategori' => 'Sunglasses',
                'deskripsi' => 'Kacamata hitam berdesain wrap-around aerodinamis dengan lensa polarized smoke grey. Sangat tangguh untuk aktivitas luar ruangan dengan proteksi maksimal sinar UV.',
                'harga' => 1050000,
                'stok' => 22,
                'material_frame' => 'TR90 Swiss Flexible',
                'teknologi_lensa' => 'Polarized UV400',
                'bobot_frame' => '18 Gram',
                'bonus_kelengkapan' => 'Free Hardcase & Pouch Sport',
                'garansi' => '12 Bulan Garansi Resmi',
            ],
            [
                'nama_produk' => 'Optify Lucid Clear (Computer Shield)',
                'kategori' => 'Computer Glasses',
                'deskripsi' => 'Lensa bening berteknologi anti radiasi blue-violet light dan anti pantulan tinggi. Dibuat khusus bagi profesional, programmer, dan gamer yang menatap layar sepanjang hari.',
                'harga' => 750000,
                'stok' => 35,
                'material_frame' => 'Stainless Steel Ultralight',
                'teknologi_lensa' => 'Blue-Violet Shield 90%',
                'bobot_frame' => '16 Gram',
                'bonus_kelengkapan' => 'Free Hardcase Box & Kain Pembersih',
                'garansi' => '6 Bulan Garansi Optik',
            ],
            [
                'nama_produk' => 'Optify Amber Tortoise (Vintage Round)',
                'kategori' => 'Vintage Eyewear',
                'deskripsi' => 'Perpaduan estetika vintage klasik dan material acetate premium hand-finished. Memberikan kenyamanan ergonomis sepanjang hari serta gaya editorial yang ikonik.',
                'harga' => 899000,
                'stok' => 20,
                'material_frame' => 'Italian Handcrafted Acetate',
                'teknologi_lensa' => 'CR-39 Clarity Lens',
                'bobot_frame' => '22 Gram',
                'bonus_kelengkapan' => 'Free Hardcase Kulit Vintage',
                'garansi' => '12 Bulan Garansi Resmi',
            ],
            [
                'nama_produk' => 'Optify Neo Sport (Adaptive Tint)',
                'kategori' => 'Activewear',
                'deskripsi' => 'Kacamata transisi photochromic yang otomatis menggelap di bawah sinar matahari langsung dan kembali bening di dalam ruangan. Frame polikarbonat fleksibel tahan benturan.',
                'harga' => 1650000,
                'stok' => 18,
                'material_frame' => 'Impact Resistant Polycarbonate',
                'teknologi_lensa' => 'Adaptive Photochromic Transition',
                'bobot_frame' => '19 Gram',
                'bonus_kelengkapan' => 'Free Hardcase & Strap Anti-Lepas',
                'garansi' => '12 Bulan Garansi Toko',
            ],
        ];

        $createdProducts = [];
        foreach ($productsData as $item) {
            $createdProducts[] = Product::firstOrCreate(
                ['nama_produk' => $item['nama_produk']],
                $item
            );
        }

        // 3. Seed Sample Orders and Order Details if none exist
        if (Order::count() === 0 && count($createdProducts) >= 2) {
            $p1 = $createdProducts[0];
            $p2 = $createdProducts[1];

            $order = Order::create([
                'user_id' => $customer->id,
                'tanggal_pesanan' => now()->toDateString(),
                'total_harga' => $p1->harga + ($p2->harga * 2),
                'status' => 'diproses',
            ]);

            OrderDetail::create([
                'order_id' => $order->id,
                'product_id' => $p1->id,
                'jumlah' => 1,
                'harga' => $p1->harga,
                'subtotal' => $p1->harga,
            ]);

            OrderDetail::create([
                'order_id' => $order->id,
                'product_id' => $p2->id,
                'jumlah' => 2,
                'harga' => $p2->harga,
                'subtotal' => $p2->harga * 2,
            ]);

            Payment::create([
                'order_id' => $order->id,
                'metode_pembayaran' => 'Transfer Bank (BCA) • Kurir: J&T Express • Alamat: Jl. Thamrin No. 10 Jakarta',
                'jumlah_bayar' => $order->total_harga,
                'status_pembayaran' => 'lunas',
                'tanggal_pembayaran' => now()->toDateString(),
            ]);
        }
    }
}
