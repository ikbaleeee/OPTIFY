<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Payment;
use App\Models\Product;
use App\Models\User;
use App\Services\OrderTrackingService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class AdminController extends Controller
{
    /**
     * Admin Backoffice Dashboard.
     */
    public function dashboard(Request $request): View
    {
        $totalRevenue = Payment::where('status_pembayaran', 'lunas')->sum('jumlah_bayar');
        $totalOrders = Order::count();
        $pendingOrders = Order::where('status', 'menunggu')->count();
        $totalProducts = Product::count();
        $totalCustomers = User::where('role', 'customer')->count();

        // Orders with filtering
        $ordersQuery = Order::with(['user', 'orderDetails.product', 'payment'])
            ->orderBy('created_at', 'desc');

        if ($status = $request->input('status')) {
            $ordersQuery->where('status', $status);
        }

        $orders = $ordersQuery->paginate(10)->withQueryString();

        // Products list
        $products = Product::orderBy('created_at', 'desc')->get();

        // Customers list with aggregated statistics (UUIDs)
        $customers = User::where('role', 'customer')
            ->withCount('orders')
            ->with(['orders' => function ($q) {
                $q->where('status', '!=', 'dibatalkan');
            }])
            ->orderBy('created_at', 'desc')
            ->get();

        // All users for administrative reference
        $allUsers = User::orderBy('created_at', 'desc')->get();

        // Pending payments awaiting verification
        $pendingPayments = Payment::with(['order.user'])
            ->where('status_pembayaran', 'menunggu')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('admin.dashboard', compact(
            'totalRevenue',
            'totalOrders',
            'pendingOrders',
            'totalProducts',
            'totalCustomers',
            'orders',
            'products',
            'customers',
            'allUsers',
            'pendingPayments'
        ));
    }

    /**
     * Store a newly created product (with image upload and full manual specs).
     */
    public function storeProduct(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama_produk' => ['required', 'string', 'max:255'],
            'kategori' => ['nullable', 'string', 'max:100'],
            'deskripsi' => ['nullable', 'string'],
            'harga' => ['required', 'numeric', 'min:0'],
            'stok' => ['required', 'integer', 'min:0'],
            'gambar' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp,svg', 'max:4096'],
            'material_frame' => ['nullable', 'string', 'max:255'],
            'teknologi_lensa' => ['nullable', 'string', 'max:255'],
            'bobot_frame' => ['nullable', 'string', 'max:100'],
            'bonus_kelengkapan' => ['nullable', 'string', 'max:255'],
            'garansi' => ['nullable', 'string', 'max:255'],
        ], [
            'nama_produk.required' => 'Nama produk kacamata wajib diisi.',
            'harga.required' => 'Harga kacamata wajib diisi.',
            'stok.required' => 'Stok unit awal wajib diisi.',
            'gambar.image' => 'File gambar harus berupa format foto (JPG, PNG, WEBP).',
        ]);

        // Handle uploaded image
        if ($request->hasFile('gambar')) {
            $file = $request->file('gambar');
            $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $destination = public_path('uploads/products');

            if (! File::isDirectory($destination)) {
                File::makeDirectory($destination, 0755, true);
            }

            $file->move($destination, $filename);
            $validated['gambar'] = $filename;
        }

        $product = Product::create($validated);

        return back()->with('success', 'Kacamata "' . $product->nama_produk . '" berhasil ditambahkan dengan ID UUID: ' . $product->id);
    }

    /**
     * Update product details (specs, stock, and optional image replacement).
     */
    public function updateProduct(Request $request, string $id): RedirectResponse
    {
        $product = Product::findOrFail($id);

        $validated = $request->validate([
            'nama_produk' => ['required', 'string', 'max:255'],
            'kategori' => ['nullable', 'string', 'max:100'],
            'deskripsi' => ['nullable', 'string'],
            'harga' => ['required', 'numeric', 'min:0'],
            'stok' => ['required', 'integer', 'min:0'],
            'gambar' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp,svg', 'max:4096'],
            'material_frame' => ['nullable', 'string', 'max:255'],
            'teknologi_lensa' => ['nullable', 'string', 'max:255'],
            'bobot_frame' => ['nullable', 'string', 'max:100'],
            'bonus_kelengkapan' => ['nullable', 'string', 'max:255'],
            'garansi' => ['nullable', 'string', 'max:255'],
        ]);

        // Handle uploaded replacement image
        if ($request->hasFile('gambar')) {
            $file = $request->file('gambar');
            $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $destination = public_path('uploads/products');

            if (! File::isDirectory($destination)) {
                File::makeDirectory($destination, 0755, true);
            }

            $file->move($destination, $filename);
            $validated['gambar'] = $filename;
        }

        $product->update($validated);

        return back()->with('success', 'Data kacamata "' . $product->nama_produk . '" berhasil diperbarui.');
    }

    /**
     * Quick update stock for a product.
     */
    public function updateStock(Request $request, string $id): RedirectResponse
    {
        $request->validate([
            'stok' => ['required', 'integer', 'min:0'],
        ]);

        $product = Product::findOrFail($id);
        $product->update(['stok' => (int) $request->input('stok')]);

        return back()->with('success', 'Stok kacamata "' . $product->nama_produk . '" berhasil diperbarui menjadi ' . $product->stok . ' unit.');
    }

    /**
     * Delete a product from catalog.
     */
    public function destroyProduct(string $id): RedirectResponse
    {
        $product = Product::findOrFail($id);
        $nama = $product->nama_produk;
        $product->delete();

        return back()->with('success', 'Produk "' . $nama . '" berhasil dihapus dari katalog.');
    }

    /**
     * Update order status.
     */
    public function updateOrderStatus(Request $request, string $id): RedirectResponse
    {
        $request->validate([
            'status' => ['required', 'string', 'in:menunggu,diproses,dikirim,tiba,selesai,dibatalkan'],
        ]);

        $order = Order::findOrFail($id);
        $newStatus = $request->input('status');

        if ($newStatus === 'dikirim') {
            OrderTrackingService::shipOrder($order, $order->courier_name, $order->tracking_number);
        } elseif ($newStatus === 'tiba') {
            OrderTrackingService::confirmArrival($order);
        } elseif ($newStatus === 'selesai') {
            OrderTrackingService::completeOrder($order);
        } else {
            $order->update(['status' => $newStatus]);
        }

        return back()->with('success', 'Status Pesanan ID ' . $order->short_id . ' diperbarui menjadi: ' . strtoupper($newStatus));
    }

    /**
     * Dispatch order to courier with tracking number (Admin kurir & paket).
     */
    public function shipOrder(Request $request, string $id): RedirectResponse
    {
        $request->validate([
            'courier' => ['required', 'string', 'max:50'],
            'tracking_number' => ['nullable', 'string', 'max:50'],
        ]);

        $order = Order::findOrFail($id);
        $courier = $request->input('courier');
        $trackingNumber = $request->input('tracking_number');

        OrderTrackingService::shipOrder($order, $courier, $trackingNumber);

        return back()->with('success', 'Pesanan #' . $order->short_id . ' berhasil diserahkan ke kurir ' . $courier . ' dengan Resi: ' . $order->fresh()->tracking_number);
    }

    /**
     * Add tracking checkpoint update (Shopee-like package location monitoring).
     */
    public function addCheckpoint(Request $request, string $id): RedirectResponse
    {
        $request->validate([
            'title' => ['required', 'string', 'max:100'],
            'desc' => ['required', 'string', 'max:255'],
        ]);

        $order = Order::findOrFail($id);
        OrderTrackingService::addCheckpoint($order, $request->input('title'), $request->input('desc'), 'truck');

        return back()->with('success', 'Posisi pelacakan paket Pesanan #' . $order->short_id . ' berhasil diperbarui.');
    }

    /**
     * Courier/Admin confirms that the package has physically arrived and delivered to customer.
     */
    public function confirmArrival(string $id): RedirectResponse
    {
        $order = Order::findOrFail($id);
        OrderTrackingService::confirmArrival($order);

        return back()->with('success', 'Konfirmasi Kurir Berhasil: Paket Pesanan #' . $order->short_id . ' telah tiba di penerima. Countdown otomatis selesai 7 hari diaktifkan.');
    }

    /**
     * Simulate 1-week timeout expiration (for university presentation / demo).
     */
    public function simulateTimeout(string $id): RedirectResponse
    {
        $order = Order::findOrFail($id);
        OrderTrackingService::simulateWeekPassed($order);

        return back()->with('success', 'Simulasi Berhasil: 7 hari telah disimulasikan berlalu. Pesanan #' . $order->short_id . ' otomatis diselesaikan oleh sistem.');
    }

    /**
     * Fast verify payment by Admin.
     */
    public function verifyPayment(string $id): RedirectResponse
    {
        $payment = Payment::findOrFail($id);
        $payment->update([
            'status_pembayaran' => 'lunas',
            'tanggal_pembayaran' => now()->toDateString(),
        ]);

        if ($payment->order) {
            if ($payment->order->status === 'menunggu') {
                $payment->order->update(['status' => 'diproses']);
            }
            OrderTrackingService::addCheckpoint(
                $payment->order,
                'Pembayaran Terverifikasi Lunas',
                'Pembayaran telah diverifikasi lunas oleh Administrator. Pesanan masuk antrean perakitan kacamata.',
                'payment'
            );
        }

        return back()->with('success', 'Pembayaran untuk Pesanan #' . substr($payment->order_id, 0, 8) . ' telah diverifikasi LUNAS.');
    }

    /**
     * Fast confirm or reject payment by Admin.
     */
    public function updatePaymentStatus(Request $request, string $id): RedirectResponse
    {
        $request->validate([
            'status_pembayaran' => ['required', 'string', 'in:menunggu,lunas,ditolak'],
        ]);

        $payment = Payment::with('order')->findOrFail($id);
        $status = $request->input('status_pembayaran');

        $payment->update([
            'status_pembayaran' => $status,
            'tanggal_pembayaran' => $status === 'lunas' ? now()->toDateString() : $payment->tanggal_pembayaran,
        ]);

        if ($status === 'lunas' && $payment->order && $payment->order->status === 'menunggu') {
            $payment->order->update(['status' => 'diproses']);
            OrderTrackingService::addCheckpoint(
                $payment->order,
                'Pembayaran Dikonfirmasi Admin',
                'Pembayaran telah diverifikasi lunas oleh Administrator. Pesanan sedang disiapkan.',
                'payment'
            );
        }

        return back()->with('success', 'Status Pembayaran #' . substr($payment->id, 0, 8) . ' berhasil diubah menjadi: ' . strtoupper($status));
    }
}
