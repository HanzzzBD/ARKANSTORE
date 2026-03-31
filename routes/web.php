<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;

// Auth routes
Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
Route::post('/login', [AuthenticatedSessionController::class, 'store']);
Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');

// Redirect to login if not authenticated
Route::get('/admin', function () {
    return redirect()->route('login');
});

// User routes (tidak perlu login)
Route::get('/', [UserController::class, 'index'])->name('user.index');
Route::get('/products', [UserController::class, 'products'])->name('user.products');
Route::post('/cart/add', [UserController::class, 'addToCart'])->name('cart.add');
Route::get('/cart', [UserController::class, 'cart'])->name('cart.show');
Route::post('/cart/update', [UserController::class, 'updateCart'])->name('cart.update');
Route::post('/cart/remove', [UserController::class, 'removeFromCart'])->name('cart.remove');
Route::post('/checkout', [UserController::class, 'checkout'])->name('checkout');
// Payment routes with security middleware
Route::middleware(['payment.security'])->group(function () {
    // Midtrans payment page (requires session) - must be before generic payment route
    Route::get('/payment/midtrans/{order}', [UserController::class, 'showMidtransPayment'])->name('payment.midtrans');
    
    // Generic payment routes
    Route::get('/payment/{order}', [UserController::class, 'showPayment'])->name('payment.show');
    Route::post('/payment/{order}/confirm', [UserController::class, 'confirmPayment'])->name('payment.confirm');
});

// Midtrans callback routes (no middleware for external access)
Route::get('/payment/finish/{order}', [UserController::class, 'paymentFinish'])->name('payment.finish');
Route::get('/payment/unfinish/{order}', [UserController::class, 'paymentUnfinish'])->name('payment.unfinish');
Route::get('/payment/error/{order}', [UserController::class, 'paymentError'])->name('payment.error');


// Webhook route (no security middleware for external access)
Route::post('/payment/webhook', [UserController::class, 'webhook'])->name('payment.webhook');

Route::get('/order-status', [UserController::class, 'orderStatus'])->name('order.status');
Route::post('/order-status', [UserController::class, 'checkOrderStatus'])->name('order.check');
Route::post('/order/{order}/cancel', [UserController::class, 'cancelOrder'])->name('order.cancel');

// Admin routes (wajib login)
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    
    // Product management
    Route::resource('products', ProductController::class);
    
    // Order management
    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{order}', [OrderController::class, 'show'])->name('orders.show');
    Route::patch('/orders/{order}/status', [OrderController::class, 'updateStatus'])->name('orders.update-status');
    
    // Reports
    Route::get('/reports', [AdminController::class, 'reports'])->name('reports');
    Route::get('/reports/daily', [AdminController::class, 'dailyReport'])->name('reports.daily');
    Route::get('/reports/monthly', [AdminController::class, 'monthlyReport'])->name('reports.monthly');
    Route::get('/reports/yearly', [AdminController::class, 'yearlyReport'])->name('reports.yearly');
});
