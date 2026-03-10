<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\StoreController;
use App\Http\Controllers\TicketController;
use Illuminate\Support\Facades\Route;

// Public
Route::get('/', fn() => auth()->check() ? redirect()->route('dashboard') : redirect()->route('store'));
Route::get('/store', [StoreController::class, 'index'])->name('store');

// Authenticated client area
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', DashboardController::class)->name('dashboard');

    Route::get('/order', [OrderController::class, 'create'])->name('order.create');
    Route::post('/order', [OrderController::class, 'store'])->name('order.store');
    Route::post('/coupon/validate', [OrderController::class, 'validateCoupon'])->name('coupon.validate');

    Route::get('/services', [ServiceController::class, 'index'])->name('services.index');
    Route::get('/services/{service}', [ServiceController::class, 'show'])->name('services.show');

    Route::get('/invoices', [InvoiceController::class, 'index'])->name('invoices.index');
    Route::get('/invoices/{invoice}', [InvoiceController::class, 'show'])->name('invoices.show');

    Route::get('/payments', [PaymentController::class, 'index'])->name('payments.index');

    Route::get('/tickets', [TicketController::class, 'index'])->name('tickets.index');
    Route::get('/tickets/create', [TicketController::class, 'create'])->name('tickets.create');
    Route::post('/tickets', [TicketController::class, 'store'])->name('tickets.store');
    Route::get('/tickets/{ticket}', [TicketController::class, 'show'])->name('tickets.show');
    Route::post('/tickets/{ticket}/reply', [TicketController::class, 'reply'])->name('tickets.reply');
    Route::put('/tickets/{ticket}/close', [TicketController::class, 'close'])->name('tickets.close');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Admin panel
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', \App\Http\Controllers\Admin\DashboardController::class)->name('dashboard');

    Route::resource('categories', \App\Http\Controllers\Admin\CategoryController::class)->except(['show']);
    Route::resource('products', \App\Http\Controllers\Admin\ProductController::class)->except(['show']);
    Route::resource('coupons', \App\Http\Controllers\Admin\CouponController::class)->except(['show']);
    Route::resource('customers', \App\Http\Controllers\Admin\CustomerController::class)->only(['index', 'edit', 'update', 'destroy']);

    Route::get('/services', [\App\Http\Controllers\Admin\ServiceController::class, 'index'])->name('services.index');
    Route::get('/services/{service}', [\App\Http\Controllers\Admin\ServiceController::class, 'show'])->name('services.show');
    Route::put('/services/{service}', [\App\Http\Controllers\Admin\ServiceController::class, 'update'])->name('services.update');

    Route::get('/orders', [\App\Http\Controllers\Admin\OrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{order}', [\App\Http\Controllers\Admin\OrderController::class, 'show'])->name('orders.show');
    Route::put('/orders/{order}', [\App\Http\Controllers\Admin\OrderController::class, 'update'])->name('orders.update');

    Route::get('/invoices', [\App\Http\Controllers\Admin\InvoiceController::class, 'index'])->name('invoices.index');
    Route::get('/invoices/{invoice}', [\App\Http\Controllers\Admin\InvoiceController::class, 'show'])->name('invoices.show');
    Route::post('/invoices/{invoice}/payment', [\App\Http\Controllers\Admin\InvoiceController::class, 'recordPayment'])->name('invoices.payment');

    Route::get('/payments', [\App\Http\Controllers\Admin\PaymentController::class, 'index'])->name('payments.index');

    // Tickets
    Route::get('/tickets', [\App\Http\Controllers\Admin\TicketController::class, 'index'])->name('tickets.index');
    Route::get('/tickets/{ticket}', [\App\Http\Controllers\Admin\TicketController::class, 'show'])->name('tickets.show');
    Route::post('/tickets/{ticket}/reply', [\App\Http\Controllers\Admin\TicketController::class, 'reply'])->name('tickets.reply');
    Route::put('/tickets/{ticket}/close', [\App\Http\Controllers\Admin\TicketController::class, 'close'])->name('tickets.close');
    Route::put('/tickets/{ticket}/reopen', [\App\Http\Controllers\Admin\TicketController::class, 'reopen'])->name('tickets.reopen');

    // Settings
    Route::get('/settings', [\App\Http\Controllers\Admin\SettingsController::class, 'index'])->name('settings.index');
    Route::put('/settings', [\App\Http\Controllers\Admin\SettingsController::class, 'update'])->name('settings.update');
    Route::post('/settings/test-email', [\App\Http\Controllers\Admin\SettingsController::class, 'testEmail'])->name('settings.test-email');

    // Theme CRUD
    Route::get('/themes/create', [\App\Http\Controllers\Admin\SettingsController::class, 'createTheme'])->name('themes.create');
    Route::post('/themes', [\App\Http\Controllers\Admin\SettingsController::class, 'storeTheme'])->name('themes.store');
    Route::get('/themes/{theme}/edit', [\App\Http\Controllers\Admin\SettingsController::class, 'editTheme'])->name('themes.edit');
    Route::put('/themes/{theme}', [\App\Http\Controllers\Admin\SettingsController::class, 'updateTheme'])->name('themes.update');
    Route::delete('/themes/{theme}', [\App\Http\Controllers\Admin\SettingsController::class, 'destroyTheme'])->name('themes.destroy');

    // Extensions
    Route::get('/extensions', [\App\Http\Controllers\Admin\ExtensionController::class, 'index'])->name('extensions.index');
    Route::get('/extensions/{id}', [\App\Http\Controllers\Admin\ExtensionController::class, 'show'])->name('extensions.show');
    Route::post('/extensions/{id}', [\App\Http\Controllers\Admin\ExtensionController::class, 'save'])->name('extensions.save');
    Route::get('/extensions/{id}/test', [\App\Http\Controllers\Admin\ExtensionController::class, 'test'])->name('extensions.test');
    Route::get('/extensions/{id}/api', [\App\Http\Controllers\Admin\ExtensionController::class, 'api'])->name('extensions.api');
    Route::get('/extensions/{id}/product-config', [\App\Http\Controllers\Admin\ExtensionController::class, 'productConfig'])->name('extensions.product-config');
});

require __DIR__.'/auth.php';
