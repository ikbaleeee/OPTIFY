<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\Payment;
use App\Models\Product;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OwnerController extends Controller
{
    /**
     * Executive Business Dashboard for Owner.
     * Fulfills all 6 requirements:
     * 1. Login (auth:owner)
     * 2. Melihat data penjualan
     * 3. Melihat laporan transaksi
     * 4. Melihat total pendapatan
     * 5. Melihat kondisi stok
     * 6. Melihat data pesanan
     */
    public function dashboard(Request $request): View
    {
        // 1. Total Pendapatan
        $totalRevenue = (float) Payment::where('status_pembayaran', 'lunas')->sum('jumlah_bayar');
        $pendingRevenue = (float) Payment::where('status_pembayaran', 'menunggu')->sum('jumlah_bayar');
        $todayRevenue = (float) Payment::where('status_pembayaran', 'lunas')
            ->whereDate('updated_at', Carbon::today())
            ->sum('jumlah_bayar');
        $monthRevenue = (float) Payment::where('status_pembayaran', 'lunas')
            ->whereMonth('updated_at', Carbon::now()->month)
            ->whereYear('updated_at', Carbon::now()->year)
            ->sum('jumlah_bayar');

        // Total orders & AOV (Average Order Value)
        $totalOrdersCount = Order::count();
        $completedOrdersCount = Order::where('status', 'selesai')->count();
        $averageOrderValue = $totalOrdersCount > 0 ? $totalRevenue / $totalOrdersCount : 0;

        // 2. Data Penjualan (Units Sold & Best Selling Products)
        $totalUnitsSold = (int) OrderDetail::whereHas('order', function ($q) {
            $q->where('status', '!=', 'dibatalkan');
        })->sum('jumlah');

        // Top selling products with sales count and revenue
        $bestSellingProducts = Product::withCount(['orderDetails as total_terjual' => function ($query) {
            $query->select(DB::raw('coalesce(sum(jumlah), 0)'))
                ->whereHas('order', fn ($q) => $q->where('status', '!=', 'dibatalkan'));
        }])
        ->orderByDesc('total_terjual')
        ->take(5)
        ->get();

        // 3. Laporan Transaksi (Filterable)
        $transactionQuery = Payment::with(['order.user', 'order.orderDetails.product'])
            ->orderBy('created_at', 'desc');

        if ($statusPembayaran = $request->input('status_pembayaran')) {
            $transactionQuery->where('status_pembayaran', $statusPembayaran);
        }

        if ($startDate = $request->input('start_date')) {
            $transactionQuery->whereDate('created_at', '>=', $startDate);
        }

        if ($endDate = $request->input('end_date')) {
            $transactionQuery->whereDate('created_at', '<=', $endDate);
        }

        $filteredTransactionsCount = (clone $transactionQuery)->count();
        $filteredTransactionsSum = (float) (clone $transactionQuery)->sum('jumlah_bayar');
        $transactions = $transactionQuery->paginate(8, ['*'], 'tx_page')->withQueryString();

        // 4. Kondisi Stok (Inventory Monitoring)
        $totalProductsCount = Product::count();
        $totalStockUnits = (int) Product::sum('stok');
        $lowStockCount = Product::where('stok', '>', 0)->where('stok', '<', 20)->count();
        $outOfStockCount = Product::where('stok', '<=', 0)->count();
        $safeStockCount = Product::where('stok', '>=', 20)->count();
        $inventoryValuation = (float) Product::selectRaw('coalesce(sum(harga * stok), 0) as total_val')->value('total_val');

        $stockFilter = $request->input('kondisi_stok');
        $productsStockQuery = Product::orderBy('stok', 'asc');

        if ($stockFilter === 'menipis') {
            $productsStockQuery->where('stok', '>', 0)->where('stok', '<', 20);
        } elseif ($stockFilter === 'habis') {
            $productsStockQuery->where('stok', '<=', 0);
        } elseif ($stockFilter === 'aman') {
            $productsStockQuery->where('stok', '>=', 20);
        }

        $stockProducts = $productsStockQuery->paginate(8, ['*'], 'stock_page')->withQueryString();

        // 5. Data Pesanan (Read-only Order Monitoring)
        $ordersQuery = Order::with(['user', 'orderDetails.product', 'payment'])
            ->orderBy('created_at', 'desc');

        if ($orderStatus = $request->input('order_status')) {
            $ordersQuery->where('status', $orderStatus);
        }

        $orders = $ordersQuery->paginate(8, ['*'], 'order_page')->withQueryString();

        return view('owner.dashboard', compact(
            'totalRevenue',
            'pendingRevenue',
            'todayRevenue',
            'monthRevenue',
            'totalOrdersCount',
            'completedOrdersCount',
            'averageOrderValue',
            'totalUnitsSold',
            'bestSellingProducts',
            'transactions',
            'filteredTransactionsCount',
            'filteredTransactionsSum',
            'totalProductsCount',
            'totalStockUnits',
            'lowStockCount',
            'outOfStockCount',
            'safeStockCount',
            'inventoryValuation',
            'stockProducts',
            'orders'
        ));
    }
}
