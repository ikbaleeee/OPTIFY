<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\OwnerController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\StaffController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public Routes (Catalog & Editorial)
|--------------------------------------------------------------------------
*/
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/products', [ProductController::class, 'index'])->name('products.index');
Route::get('/products/{id}', [ProductController::class, 'show'])->name('products.show');
Route::get('/about', function () {
    if (auth()->check() && auth()->user()->isAdmin()) {
        return redirect()->route('admin.dashboard');
    }
    if (auth()->check() && auth()->user()->isOwner()) {
        return redirect()->route('owner.dashboard');
    }
    return view('about');
})->name('about');

Route::get('/technology', function () {
    if (auth()->check() && auth()->user()->isAdmin()) {
        return redirect()->route('admin.dashboard');
    }
    if (auth()->check() && auth()->user()->isOwner()) {
        return redirect()->route('owner.dashboard');
    }
    return view('technology');
})->name('technology');

// Cart Routes
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');
Route::post('/cart/update', [CartController::class, 'update'])->name('cart.update');
Route::post('/cart/remove', [CartController::class, 'remove'])->name('cart.remove');
Route::post('/cart/clear', [CartController::class, 'clear'])->name('cart.clear');

// Database Overview (Kept for reference & unit test compatibility)
Route::get('/orders-preview', [OrderController::class, 'preview'])->name('orders.preview');

/*
|--------------------------------------------------------------------------
| Authentication Routes
|--------------------------------------------------------------------------
*/
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::get('/quick-login/{role}', [AuthController::class, 'quickLogin'])->name('quick.login');

/*
|--------------------------------------------------------------------------
| Authenticated Routes (Requires Login)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    // Checkout (Customer must be logged in before purchasing)
    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
    Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');
    Route::post('/checkout/update-qty', [CheckoutController::class, 'updateQty'])->name('checkout.update.qty');

    // Customer Portal
    Route::prefix('customer')->name('customer.')->group(function () {
        Route::get('/orders', [CustomerController::class, 'orders'])->name('orders');
        Route::get('/orders/{id}', [CustomerController::class, 'showOrder'])->name('orders.show');
        Route::post('/orders/{id}/pay', [CustomerController::class, 'pay'])->name('orders.pay');
        Route::post('/orders/{id}/complete', [CustomerController::class, 'complete'])->name('orders.complete');
        Route::post('/orders/{id}/review', [CustomerController::class, 'review'])->name('orders.review');
    });
});

/*
|--------------------------------------------------------------------------
| Owner Portal (Role: Owner)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:owner'])->prefix('owner')->name('owner.')->group(function () {
    Route::get('/dashboard', [OwnerController::class, 'dashboard'])->name('dashboard');
});

// Legacy Staff fallback redirect to Owner
Route::middleware(['auth', 'role:owner,admin'])->prefix('staff')->name('staff.')->group(function () {
    Route::get('/dashboard', fn () => redirect()->route('owner.dashboard'))->name('dashboard');
    Route::post('/orders/{id}/status', [AdminController::class, 'updateOrderStatus'])->name('orders.status');
    Route::post('/orders/{id}/ship', [AdminController::class, 'shipOrder'])->name('orders.ship');
    Route::post('/orders/{id}/checkpoint', [AdminController::class, 'addCheckpoint'])->name('orders.checkpoint');
    Route::post('/orders/{id}/confirm-arrival', [AdminController::class, 'confirmArrival'])->name('orders.confirmArrival');
    Route::post('/orders/{id}/simulate-timeout', [AdminController::class, 'simulateTimeout'])->name('orders.simulateTimeout');
    Route::post('/payments/{id}/verify', [AdminController::class, 'verifyPayment'])->name('payments.verify');
});

/*
|--------------------------------------------------------------------------
| Admin Portal (Role: Admin) — Operasional Pembelian, Kurir & Paket
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::post('/orders/{id}/status', [AdminController::class, 'updateOrderStatus'])->name('orders.status');
    Route::post('/orders/{id}/ship', [AdminController::class, 'shipOrder'])->name('orders.ship');
    Route::post('/orders/{id}/checkpoint', [AdminController::class, 'addCheckpoint'])->name('orders.checkpoint');
    Route::post('/orders/{id}/confirm-arrival', [AdminController::class, 'confirmArrival'])->name('orders.confirmArrival');
    Route::post('/orders/{id}/simulate-timeout', [AdminController::class, 'simulateTimeout'])->name('orders.simulateTimeout');
    Route::post('/payments/{id}/status', [AdminController::class, 'updatePaymentStatus'])->name('payments.status');
    Route::post('/payments/{id}/verify', [AdminController::class, 'verifyPayment'])->name('payments.verify');
    Route::post('/products', [AdminController::class, 'storeProduct'])->name('products.store');
    Route::put('/products/{id}', [AdminController::class, 'updateProduct'])->name('products.update');
    Route::post('/products/{id}/stock', [AdminController::class, 'updateStock'])->name('products.stock');
    Route::delete('/products/{id}', [AdminController::class, 'destroyProduct'])->name('products.destroy');
});
