<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\OrderController; 
use App\Http\Controllers\PaymentController; 
use App\Http\Controllers\CartController; 
use App\Http\Controllers\PayPalController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ReportController;   
use App\Http\Controllers\SettingController;  
use App\Http\Controllers\MessageController; 
use App\Http\Controllers\ReviewController; 
use App\Http\Controllers\Auth\GoogleAuthController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// ==============================
// 1. SHOP ROUTES (Public)
// ==============================

Route::get('/', [ProductController::class, 'index'])->name('home');
Route::get('/products/{slug}', [ProductController::class, 'show'])->name('products.show');
Route::get('/search', [ProductController::class, 'search'])->name('products.search');

// Cart Routes
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart/add/{id}', [CartController::class, 'add'])->name('cart.add');
Route::post('/cart/remove', [CartController::class, 'remove'])->name('cart.remove');
Route::post('/cart/clear', [CartController::class, 'clear'])->name('cart.clear');

// ==============================
// 2. M-PESA CALLBACK ROUTE (Public)
// ==============================
Route::post('/mpesa/callback', [PaymentController::class, 'callback'])->name('mpesa.callback');

// ==============================
// 3. DASHBOARD ROUTE (Smart Switch)
// ==============================
Route::get('/dashboard', function () {
    // Keep this check here to dynamically route the admin to the right view upon login
    if (Auth::user()->email === 'seremalahodariadmin@gmail.com') {
        $allOrders = \App\Models\Order::latest()->get();
        return view('admin.dashboard', compact('allOrders'));
    }
    
    $orders = \App\Models\Order::with('orderItems.product')
                               ->where('user_id', Auth::id())
                               ->latest()
                               ->get();
                               
    return view('dashboard', compact('orders'));
})->middleware(['auth', 'verified'])->name('dashboard');

// ==============================
// 4. AUTHENTICATED ROUTES (Customers & Admin)
// ==============================
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::patch('/profile/address', [ProfileController::class, 'updateAddress'])->name('profile.address.update');

    Route::get('/checkout', [OrderController::class, 'create'])->name('checkout.index'); 
    Route::post('/checkout', [OrderController::class, 'store'])->name('orders.store');
    Route::patch('/orders/{id}/status', [OrderController::class, 'updateStatus'])->name('orders.update-status');
    
    Route::get('/order/{order_id}/payment-method', [PaymentController::class, 'selectMethod'])->name('payment.select');
    Route::post('/order/{order_id}/process-gateway', [PaymentController::class, 'processGateway'])->name('payment.gateway');
    Route::post('/pay/{order_id}', [PaymentController::class, 'stkPush'])->name('payment.mpesa');

    Route::get('/order/{order_id}/waiting', [PaymentController::class, 'waiting'])->name('payment.waiting');
    Route::get('/order/{order_id}/check-status', [PaymentController::class, 'checkStatus'])->name('payment.status');

    Route::get('/paypal/pay/{order_id}', [PayPalController::class, 'createTransaction'])->name('paypal.pay');
    Route::get('/paypal/success', [PayPalController::class, 'processSuccess'])->name('paypal.success');
    Route::get('/paypal/cancel', [PayPalController::class, 'processCancel'])->name('paypal.cancel');

    Route::get('/messages', [MessageController::class, 'index'])->name('messages.index');
    Route::post('/messages', [MessageController::class, 'store'])->name('messages.store');

    Route::post('/reviews', [ReviewController::class, 'store'])->name('reviews.store');
});

// ==============================
// 5. ADMIN MANAGEMENT ROUTES
// ==============================
// --- NEW: Added 'admin' middleware alias here to protect the whole group! ---
Route::middleware(['auth', 'verified', 'admin'])->group(function () {
    
    Route::get('/admin/products/create', [ProductController::class, 'create'])->name('products.create');
    Route::post('/admin/products', [ProductController::class, 'store'])->name('products.store');
    Route::get('/admin/products', [ProductController::class, 'adminIndex'])->name('admin.products.index');
    Route::get('/admin/products/{id}/edit', [ProductController::class, 'edit'])->name('admin.products.edit');
    Route::put('/admin/products/{id}', [ProductController::class, 'update'])->name('admin.products.update');
    Route::delete('/admin/products/{id}', [ProductController::class, 'destroy'])->name('admin.products.destroy');

    Route::get('/admin/orders', [OrderController::class, 'adminIndex'])->name('admin.orders.index');
    Route::get('/admin/orders/{id}', [OrderController::class, 'adminShow'])->name('admin.orders.show');

    Route::get('/admin/categories', [CategoryController::class, 'index'])->name('admin.categories.index');
    Route::post('/admin/categories', [CategoryController::class, 'store'])->name('admin.categories.store');
    Route::get('/admin/categories/{id}/edit', [CategoryController::class, 'edit'])->name('admin.categories.edit');
    Route::put('/admin/categories/{id}', [CategoryController::class, 'update'])->name('admin.categories.update');
    Route::delete('/admin/categories/{id}', [CategoryController::class, 'destroy'])->name('admin.categories.destroy');

    Route::get('/admin/users', [UserController::class, 'index'])->name('admin.users.index');
    Route::get('/admin/users/{id}', [UserController::class, 'show'])->name('admin.users.show'); 
    Route::delete('/admin/users/{id}', [UserController::class, 'destroy'])->name('admin.users.destroy');

    // --- UPDATED REPORT EXPORT ROUTES ---
    Route::get('/admin/reports', [\App\Http\Controllers\Admin\ReportController::class, 'index'])->name('admin.reports.index');
    Route::get('/admin/reports/export/orders', [\App\Http\Controllers\Admin\ReportController::class, 'exportOrders'])->name('admin.reports.export.orders');
    Route::get('/admin/reports/export/products', [\App\Http\Controllers\Admin\ReportController::class, 'exportProducts'])->name('admin.reports.export.products');
    Route::get('/admin/reports/export/customers', [\App\Http\Controllers\Admin\ReportController::class, 'exportCustomers'])->name('admin.reports.export.customers');

    Route::get('/admin/settings/general', [SettingController::class, 'indexGeneral'])->name('admin.settings.general');
    Route::post('/admin/settings/general', [SettingController::class, 'updateGeneral'])->name('admin.settings.general.update');
    Route::get('/admin/settings/shipping', [SettingController::class, 'indexShipping'])->name('admin.settings.shipping');
    Route::post('/admin/settings/shipping', [SettingController::class, 'updateShipping'])->name('admin.settings.shipping.update');

    Route::get('/admin/settings', function() {
        return redirect()->route('admin.settings.general');
    })->name('admin.settings.index');

    // Fallback Dashboard Route
    Route::get('/admin-dashboard', function () {
        // Since the middleware protects this route, we no longer need the hardcoded email check here!
        $allOrders = \App\Models\Order::latest()->get();
        return view('admin.dashboard', compact('allOrders'));
    });
});

require __DIR__.'/auth.php';

// ==============================
// 6. GOOGLE SSO ROUTES
// ==============================
Route::get('auth/google', [GoogleAuthController::class, 'redirectToGoogle'])->name('auth.google');
Route::get('auth/google/callback', [GoogleAuthController::class, 'handleGoogleCallback']);

// ==============================
// TEMPORARY SETUP ROUTE (DELETE AFTER USE!)
// ==============================
Route::get('/run-setup', function () {
    try {
        // 1. Run the database migrations
        \Illuminate\Support\Facades\Artisan::call('migrate', ['--force' => true]);
        $output = \Illuminate\Support\Facades\Artisan::output();

        // 2. Link the storage folder for images
        \Illuminate\Support\Facades\Artisan::call('storage:link');
        $output .= "<br>Storage linked!";

        // 3. Clear all caches just to be safe
        \Illuminate\Support\Facades\Artisan::call('optimize:clear');
        $output .= "<br>Cache cleared!";

        return "<h1>Setup Complete!</h1><p>Output log:</p><pre>$output</pre>";
    } catch (\Exception $e) {
        return "<h1>Error:</h1><p>" . $e->getMessage() . "</p>";
    }
});