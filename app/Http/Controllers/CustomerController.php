<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Payment;
use App\Services\OrderTrackingService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;

class CustomerController extends Controller
{
    /**
     * Customer Orders & Dashboard.
     */
    public function orders(): View|RedirectResponse
    {
        $user = Auth::user();

        if ($user->isAdmin()) {
            return redirect()->route('admin.dashboard')
                ->with('info', 'Anda dialihkan ke Control Center Admin.');
        }

        if ($user->isOwner() || $user->isStaff()) {
            return redirect()->route('owner.dashboard')
                ->with('info', 'Anda dialihkan ke Executive Dashboard Owner.');
        }

        // Trigger auto-completion check on arrived orders
        $allCustomerOrders = Order::where('user_id', $user->id)->where('status', 'tiba')->get();
        foreach ($allCustomerOrders as $ord) {
            OrderTrackingService::getTracking($ord);
        }

        $orders = Order::with(['orderDetails.product', 'payment'])
            ->where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        $totalSpent = Order::where('user_id', $user->id)
            ->where('status', '!=', 'dibatalkan')
            ->sum('total_harga');

        $activeOrdersCount = Order::where('user_id', $user->id)
            ->whereIn('status', ['menunggu', 'diproses', 'dikirim', 'tiba'])
            ->count();

        return view('customer.orders', compact('orders', 'user', 'totalSpent', 'activeOrdersCount'));
    }

    /**
     * Show detailed order receipt / invoice & Shopee-like tracking timeline for a customer.
     */
    public function showOrder(string $id): View|RedirectResponse
    {
        $user = Auth::user();
        $order = Order::with(['orderDetails.product', 'payment', 'user'])->findOrFail($id);

        // Ensure customer can only view their own order, unless admin/staff
        if ($order->user_id !== $user->id && ! in_array($user->role, ['admin', 'staff'], true)) {
            abort(403, 'Anda tidak memiliki hak untuk melihat pesanan ini.');
        }

        // Trigger auto-complete check and get tracking
        $tracking = OrderTrackingService::getTracking($order);

        // Fetch existing reviews for products in this order
        $orderReviews = [];
        foreach ($order->orderDetails as $item) {
            $orderReviews[$item->product_id] = OrderTrackingService::getReview($order->id, $item->product_id);
        }

        return view('customer.show_order', compact('order', 'user', 'tracking', 'orderReviews'));
    }

    /**
     * Customer uploads payment receipt / transfer slip and notifies staff.
     */
    public function pay(Request $request, string $id): RedirectResponse
    {
        $user = Auth::user();
        $order = Order::with('payment')->findOrFail($id);

        if ($order->user_id !== $user->id && ! in_array($user->role, ['admin', 'staff'], true)) {
            abort(403);
        }

        $request->validate([
            'bukti_transfer' => ['required', 'image', 'mimes:jpeg,png,jpg,webp', 'max:5120'],
            'catatan_transfer' => ['nullable', 'string', 'max:255'],
        ], [
            'bukti_transfer.required' => 'Silakan pilih file foto struk / tangkapan layar bukti transfer Anda.',
            'bukti_transfer.image' => 'File bukti transfer harus berupa format gambar (JPG, PNG, atau WEBP).',
            'bukti_transfer.max' => 'Ukuran file gambar bukti transfer maksimal 5MB.',
        ]);

        $destination = public_path('uploads/payments');
        if (! File::isDirectory($destination)) {
            File::makeDirectory($destination, 0755, true);
        }

        // Delete old receipt file if re-uploading
        if ($order->payment && $order->payment->bukti_transfer) {
            $oldPath = $destination . '/' . $order->payment->bukti_transfer;
            if (File::exists($oldPath)) {
                File::delete($oldPath);
            }
        }

        $file = $request->file('bukti_transfer');
        $filename = 'pay_' . time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
        $file->move($destination, $filename);

        if ($order->payment) {
            $order->payment->update([
                'bukti_transfer' => $filename,
                'catatan_transfer' => $request->input('catatan_transfer'),
                'status_pembayaran' => 'menunggu',
            ]);
        }

        OrderTrackingService::addCheckpoint(
            $order,
            'Struk Pembayaran Diunggah',
            'Pelanggan telah mengunggah struk bukti transfer. Tim staf Optify segera memeriksa mutasi rekening dan memverifikasi pesanan.',
            'payment'
        );

        return back()->with('success', 'Struk bukti transfer berhasil diunggah! Tim staf Optify sedang mengecek mutasi dan memverifikasi pembayaran Anda.');
    }

    /**
     * Customer marks order as received/completed.
     */
    public function complete(Request $request, string $id): RedirectResponse
    {
        $user = Auth::user();
        $order = Order::findOrFail($id);

        if ($order->user_id !== $user->id) {
            abort(403);
        }

        OrderTrackingService::completeOrder($order);

        return back()->with('success', 'Terima kasih! Pesanan #' . $order->short_id . ' telah selesai. Silakan berikan ulasan & rating bintang kacamata Anda di bawah ini!');
    }

    /**
     * Customer writes a review and rating for an item in the order.
     */
    public function review(Request $request, string $id): RedirectResponse
    {
        $user = Auth::user();
        $order = Order::with('orderDetails')->findOrFail($id);

        if ($order->user_id !== $user->id) {
            abort(403);
        }

        if (! in_array($order->status, ['tiba', 'selesai'], true)) {
            return back()->with('error', 'Ulasan hanya dapat diberikan setelah kacamata tiba di alamat tujuan.');
        }

        $validated = $request->validate([
            'product_id' => ['required', 'exists:products,id'],
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'comment' => ['required', 'string', 'min:3', 'max:1000'],
        ], [
            'rating.required' => 'Pilih penilaian bintang (1-5).',
            'comment.required' => 'Tulis komentar ulasan kacamata Anda.',
            'comment.min' => 'Ulasan terlalu singkat.',
        ]);

        OrderTrackingService::addReview(
            $order->id,
            $validated['product_id'],
            $user->id,
            $user->name,
            (int) $validated['rating'],
            $validated['comment']
        );

        return back()->with('success', 'Terima kasih atas ulasan berharga Anda! Ulasan Anda telah dipublikasikan pada etalase kacamata.');
    }
}
