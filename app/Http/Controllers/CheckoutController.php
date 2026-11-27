<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\Payment;
use App\Models\Product;
use App\Services\OrderTrackingService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CheckoutController extends Controller
{
    /**
     * Threshold for Free Shipping in IDR.
     */
    public const FREE_SHIPPING_MIN = 1000000;

    /**
     * Standard shipping cost when order is below 1 million (Rp 20.000 transparent flat rate).
     */
    public const STANDARD_SHIPPING_FEE = 20000;

    /**
     * Retrieve the active checkout items (prioritizing direct 'Beli Sekarang' or regular cart).
     *
     * @return array<string, array<string, mixed>>
     */
    private function getCheckoutItems(): array
    {
        if (session()->has('direct_checkout')) {
            return session()->get('direct_checkout', []);
        }

        return session()->get('cart', []);
    }

    /**
     * Display checkout page (requires customer authentication, blocked for Admin).
     */
    public function index(): View|RedirectResponse
    {
        $user = Auth::user();

        if ($user->isAdmin()) {
            return redirect()->route('admin.dashboard')
                ->with('error', 'Administrator tidak diperbolehkan melakukan pemesanan kacamata.');
        }

        if ($user->isOwner()) {
            return redirect()->route('owner.dashboard')
                ->with('error', 'Owner tidak diperbolehkan melakukan pemesanan kacamata.');
        }

        $items = $this->getCheckoutItems();

        if (empty($items)) {
            return redirect()->route('products.index')
                ->with('warning', 'Keranjang belanja Anda masih kosong. Silakan pilih kacamata terlebih dahulu.');
        }

        $subtotal = 0;
        foreach ($items as $item) {
            $subtotal += (float) $item['harga'] * (int) $item['jumlah'];
        }

        $freeShippingMin = self::FREE_SHIPPING_MIN;
        $isFreeShipping = $subtotal >= $freeShippingMin;
        $standardShippingFee = self::STANDARD_SHIPPING_FEE;
        $ongkir = $isFreeShipping ? 0 : $standardShippingFee;
        $totalPrice = $subtotal + $ongkir;

        $courierOptions = [
            'J&T Express' => [
                'name' => 'J&T Express (Reguler)',
                'eta' => 'Estimasi 1-2 hari tiba',
                'fee' => $ongkir,
            ],
            'SiCepat Express' => [
                'name' => 'SiCepat Express (Best)',
                'eta' => 'Estimasi 1-2 hari tiba',
                'fee' => $ongkir,
            ],
            'Optify Express' => [
                'name' => 'Optify Courier Direct',
                'eta' => 'Estimasi Same Day / 1 hari',
                'fee' => $ongkir,
            ],
        ];

        return view('checkout.index', compact(
            'items',
            'subtotal',
            'user',
            'freeShippingMin',
            'isFreeShipping',
            'standardShippingFee',
            'ongkir',
            'totalPrice',
            'courierOptions'
        ));
    }

    /**
     * Update quantity of an item directly inside the Checkout Page.
     */
    public function updateQty(Request $request): JsonResponse
    {
        $request->validate([
            'product_id' => ['required', 'exists:products,id'],
            'action' => ['required', 'in:increase,decrease'],
        ]);

        $productId = (string) $request->input('product_id');
        $action = $request->input('action');
        $product = Product::findOrFail($productId);

        $sessionKey = session()->has('direct_checkout') ? 'direct_checkout' : 'cart';
        $items = session()->get($sessionKey, []);

        if (! isset($items[$productId])) {
            return response()->json(['error' => 'Item tidak ditemukan dalam pesanan.'], 404);
        }

        $currentQty = (int) $items[$productId]['jumlah'];

        if ($action === 'increase') {
            if ($currentQty >= $product->stok) {
                return response()->json(['error' => 'Stok produk maksimal tersisa ' . $product->stok . ' unit.'], 400);
            }
            $items[$productId]['jumlah'] = $currentQty + 1;
        } elseif ($action === 'decrease') {
            if ($currentQty > 1) {
                $items[$productId]['jumlah'] = $currentQty - 1;
            }
        }

        session()->put($sessionKey, $items);

        // Recalculate totals
        $subtotal = 0;
        foreach ($items as $item) {
            $subtotal += (float) $item['harga'] * (int) $item['jumlah'];
        }

        $isFreeShipping = $subtotal >= self::FREE_SHIPPING_MIN;
        $ongkir = $isFreeShipping ? 0 : self::STANDARD_SHIPPING_FEE;
        $total = $subtotal + $ongkir;

        return response()->json([
            'success' => true,
            'product_id' => $productId,
            'qty' => $items[$productId]['jumlah'],
            'item_subtotal' => 'Rp ' . number_format($items[$productId]['harga'] * $items[$productId]['jumlah'], 0, ',', '.'),
            'subtotal' => 'Rp ' . number_format($subtotal, 0, ',', '.'),
            'subtotal_raw' => $subtotal,
            'is_free_shipping' => $isFreeShipping,
            'ongkir' => $isFreeShipping ? 'GRATIS ONGKIR' : 'Rp ' . number_format($ongkir, 0, ',', '.'),
            'ongkir_raw' => $ongkir,
            'total' => 'Rp ' . number_format($total, 0, ',', '.'),
            'total_raw' => $total,
            'needed_for_free_shipping' => max(0, self::FREE_SHIPPING_MIN - $subtotal),
            'formatted_needed' => 'Rp ' . number_format(max(0, self::FREE_SHIPPING_MIN - $subtotal), 0, ',', '.'),
            'progress_percent' => min(100, round(($subtotal / self::FREE_SHIPPING_MIN) * 100)),
        ]);
    }

    /**
     * Process order submission and save to PostgreSQL database.
     * Blocked for Administrator.
     */
    public function store(Request $request): RedirectResponse
    {
        $user = Auth::user();

        if ($user->isAdmin()) {
            return redirect()->route('admin.dashboard')
                ->with('error', 'Administrator tidak dapat melakukan checkout pesanan.');
        }

        if ($user->isOwner()) {
            return redirect()->route('owner.dashboard')
                ->with('error', 'Owner tidak dapat melakukan checkout pesanan.');
        }

        $isDirect = session()->has('direct_checkout');
        $items = $this->getCheckoutItems();

        if (empty($items)) {
            return redirect()->route('products.index')
                ->with('warning', 'Pesanan Anda kosong. Silakan pilih kacamata terlebih dahulu.');
        }

        // Validate
        $validated = $request->validate([
            'alamat_lengkap' => ['required', 'string', 'min:10', 'max:500'],
            'no_hp' => ['required', 'string', 'min:8', 'max:25'],
            'kurir' => ['nullable', 'string', 'max:50'],
            'metode_pembayaran' => [
                'required',
                'string',
                'not_in:COD (Bayar di Tempat),COD',
                'max:100',
            ],
            'catatan' => ['nullable', 'string', 'max:500'],
        ], [
            'alamat_lengkap.required' => 'Alamat lengkap pengiriman wajib diisi.',
            'alamat_lengkap.min' => 'Alamat terlalu singkat. Mohon cantumkan nama jalan, nomor, kecamatan, dan kota.',
            'no_hp.required' => 'Nomor telepon/WhatsApp penerima wajib diisi.',
            'metode_pembayaran.required' => 'Pilih salah satu metode pembayaran transfer bank atau QRIS resmi.',
            'metode_pembayaran.not_in' => 'Metode COD tidak didukung demi keamanan transaksi dan pencegahan retur fiktif.',
        ]);

        // Calculate subtotal and verify stock
        $subtotal = 0;
        foreach ($items as $productId => $item) {
            $product = Product::find($productId);
            if (! $product || $product->stok < $item['jumlah']) {
                return back()->with('error', 'Maaf, stok produk "' . ($product?->nama_produk ?? 'Kacamata') . '" tidak mencukupi.');
            }
            $subtotal += (float) $item['harga'] * (int) $item['jumlah'];
        }

        // Consistent shipping calculation
        $isFreeShipping = $subtotal >= self::FREE_SHIPPING_MIN;
        $ongkir = $isFreeShipping ? 0 : self::STANDARD_SHIPPING_FEE;
        $totalHarga = $subtotal + $ongkir;

        $chosenCourier = $validated['kurir'] ?? 'J&T Express';

        $order = DB::transaction(function () use ($user, $items, $totalHarga, $ongkir, $chosenCourier, $validated) {
            // 1. Create Order (UUID assigned automatically)
            $order = Order::create([
                'user_id' => $user->id,
                'tanggal_pesanan' => now()->toDateString(),
                'total_harga' => $totalHarga,
                'status' => 'menunggu',
            ]);

            // 2. Create Order Details and decrement product stock
            foreach ($items as $productId => $item) {
                $product = Product::findOrFail($productId);

                OrderDetail::create([
                    'order_id' => $order->id,
                    'product_id' => $product->id,
                    'jumlah' => $item['jumlah'],
                    'harga' => $item['harga'],
                    'subtotal' => (float) $item['harga'] * (int) $item['jumlah'],
                ]);

                // Reduce inventory stock
                $product->decrement('stok', $item['jumlah']);
            }

            // 3. Create composite payment record
            $ongkirInfo = $ongkir > 0 ? 'Rp ' . number_format($ongkir, 0, ',', '.') : 'Gratis Ongkir';
            $compositeMethod = $validated['metode_pembayaran'] .
                ' • Kurir: ' . $chosenCourier .
                ' • Ongkir: ' . $ongkirInfo .
                ' • Alamat: ' . $validated['alamat_lengkap'] . ' (No. HP: ' . $validated['no_hp'] . ')';

            Payment::create([
                'order_id' => $order->id,
                'metode_pembayaran' => $compositeMethod,
                'jumlah_bayar' => $totalHarga,
                'status_pembayaran' => 'menunggu',
                'tanggal_pembayaran' => null,
            ]);

            // 4. Initialize package tracking
            OrderTrackingService::getTracking($order);
            $allTracking = OrderTrackingService::allTracking();
            $allTracking[$order->id]['courier'] = $chosenCourier;
            OrderTrackingService::saveTracking($allTracking);

            return $order;
        });

        // Clear appropriate session
        if ($isDirect) {
            session()->forget('direct_checkout');
        } else {
            session()->forget('cart');
        }

        return redirect()->route('customer.orders.show', $order->id)
            ->with('success', 'Pesanan #' . $order->short_id . ' berhasil dibuat! Biaya ongkir konsisten Rp ' . number_format($ongkir, 0, ',', '.') . '. Silakan lakukan pembayaran dan pantau perjalanan paket Anda.');
    }
}
