<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Contracts\View\View;

class OrderController extends Controller
{
    /**
     * Preview database orders and transactions for Progress 1.
     */
    public function preview(): View
    {
        $orders = Order::with(['user', 'orderDetails.product', 'payments'])
            ->orderBy('created_at', 'desc')
            ->get();

        return view('orders.preview', compact('orders'));
    }
}
