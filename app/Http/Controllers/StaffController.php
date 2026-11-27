<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Payment;
use App\Models\Product;
use App\Services\OrderTrackingService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class StaffController extends Controller
{
    /**
     * Staff Operational Dashboard.
     */
    public function dashboard(Request $request): View
    {
        $pendingOrdersCount = Order::where('status', 'menunggu')->count();
        $processingOrdersCount = Order::where('status', 'diproses')->count();
        $shippedOrdersCount = Order::where('status', 'dikirim')->count();
        $arrivedOrdersCount = Order::where('status', 'tiba')->count();
        $pendingPaymentsCount = Payment::where('status_pembayaran', 'menunggu')->count();

        // Operational queue: active orders that need action
        $activeOrders = Order::with(['user', 'orderDetails.product', 'payment'])
            ->whereIn('status', ['menunggu', 'diproses', 'dikirim', 'tiba'])
            ->orderBy('created_at', 'desc')
            ->get();

        // Trigger auto-completion check on any arrived orders
        foreach ($activeOrders as $ord) {
            OrderTrackingService::getTracking($ord);
        }

        // Completed orders
        $completedOrders = Order::with(['user', 'orderDetails.product', 'payment'])
            ->where('status', 'selesai')
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        // Inventory monitoring: products with low stock (< 20)
        $lowStockProducts = Product::where('stok', '<', 20)->orderBy('stok', 'asc')->get();

        // Pending payments to verify
        $pendingPayments = Payment::with('order.user')
            ->where('status_pembayaran', 'menunggu')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('staff.dashboard', compact(
            'pendingOrdersCount',
            'processingOrdersCount',
            'shippedOrdersCount',
            'arrivedOrdersCount',
            'pendingPaymentsCount',
            'activeOrders',
            'completedOrders',
            'lowStockProducts',
            'pendingPayments'
        ));
    }

    /**
     * Fast verify payment by staff.
     */
    public function verifyPayment(string $id): RedirectResponse
    {
        $payment = Payment::findOrFail($id);
        $payment->update([
            'status_pembayaran' => 'lunas',
            'tanggal_pembayaran' => now()->toDateString(),
        ]);

        // If order was waiting, transition to diproses & record checkpoint
        if ($payment->order) {
            if ($payment->order->status === 'menunggu') {
                $payment->order->update(['status' => 'diproses']);
            }
            OrderTrackingService::addCheckpoint(
                $payment->order,
                'Pembayaran Terverifikasi Lunas',
                'Staf keuangan Optify telah mencocokkan mutasi pembayaran. Pesanan masuk antrean perakitan kacamata.',
                'payment'
            );
        }

        return back()->with('success', 'Pembayaran untuk Pesanan #' . substr($payment->order_id, 0, 8) . ' telah diverifikasi LUNAS.');
    }

    /**
     * Dispatch order to courier with tracking number.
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
     * Courier confirms that the package has physically arrived and delivered to customer.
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
     * Fast update order status by staff (fallback).
     */
    public function updateOrderStatus(Request $request, string $id): RedirectResponse
    {
        $request->validate([
            'status' => ['required', 'string', 'in:diproses,dikirim,tiba,selesai'],
        ]);

        $order = Order::findOrFail($id);
        $status = $request->input('status');

        if ($status === 'dikirim') {
            OrderTrackingService::shipOrder($order, $order->courier_name, $order->tracking_number);
        } elseif ($status === 'tiba') {
            OrderTrackingService::confirmArrival($order);
        } elseif ($status === 'selesai') {
            OrderTrackingService::completeOrder($order);
        } else {
            $order->update(['status' => $status]);
        }

        return back()->with('success', 'Status Pesanan #' . $order->short_id . ' diperbarui ke: ' . strtoupper($status));
    }
}
