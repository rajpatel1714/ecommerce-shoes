<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\AdminAuthController;
use App\Http\Controllers\Admin\AdminPasswordResetLinkController;
use App\Http\Controllers\Admin\AdminNewPasswordController;
use App\Http\Controllers\Admin\PaymentStatusController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\CalendarController;
use App\Http\Middleware\DispatchDueAdminReminders;

Route::prefix('admin')->name('admin.')->group(function () {
    // Admin (login)
    Route::middleware('guest:admin')->group(function () {
        Route::get('/login', [AdminAuthController::class, 'create'])->name('login');
        Route::post('/login', [AdminAuthController::class, 'store'])->name('login.store');
        Route::get('/forgot-password', [AdminPasswordResetLinkController::class, 'create'])->name('password.request');
        Route::post('/forgot-password', [AdminPasswordResetLinkController::class, 'store'])->name('password.email');
        Route::get('/reset-password/{token}', [AdminNewPasswordController::class, 'create'])->name('password.reset');
        Route::post('/reset-password', [AdminNewPasswordController::class, 'store'])->name('password.update');
    });

    // Authenticated admin
    Route::middleware(['auth:admin', DispatchDueAdminReminders::class])->group(function () {
        Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
        
        // Products
        Route::get('/products', [AdminController::class, 'products'])->name('products.index');
        Route::get('/products/create', [AdminController::class, 'productCreate'])->name('products.create');
        Route::post('/products', [AdminController::class, 'productStore'])->name('products.store');
        Route::get('/products/{product}/edit', [AdminController::class, 'productEdit'])->name('products.edit');
        Route::put('/products/{product}', [AdminController::class, 'productUpdate'])->name('products.update');
        Route::delete('/products/{product}', [AdminController::class, 'productDestroy'])->name('products.destroy');

        // Categories
        Route::get('/categories', [AdminController::class, 'categories'])->name('categories.index');
        Route::get('/categories/create', [AdminController::class, 'categoryCreate'])->name('categories.create');
        Route::post('/categories', [AdminController::class, 'categoryStore'])->name('categories.store');
        Route::get('/categories/{category}/edit', [AdminController::class, 'categoryEdit'])->name('categories.edit');
        Route::put('/categories/{category}', [AdminController::class, 'categoryUpdate'])->name('categories.update');
        Route::delete('/categories/{category}', [AdminController::class, 'categoryDestroy'])->name('categories.destroy');

        // Brands
        Route::get('/brands', [AdminController::class, 'brands'])->name('brands.index');
        Route::get('/brands/create', [AdminController::class, 'brandCreate'])->name('brands.create');
        Route::post('/brands', [AdminController::class, 'brandStore'])->name('brands.store');
        Route::get('/brands/{brand}/edit', [AdminController::class, 'brandEdit'])->name('brands.edit');
        Route::put('/brands/{brand}', [AdminController::class, 'brandUpdate'])->name('brands.update');
        Route::delete('/brands/{brand}', [AdminController::class, 'brandDestroy'])->name('brands.destroy');

        Route::get('/orders', [AdminController::class, 'orders'])->name('orders.index');
        Route::get('users', [AdminController::class, 'users'])->name('users.index');
        Route::get('users/create', [AdminController::class, 'userCreate'])->name('users.create');
        Route::post('users', [AdminController::class, 'userStore'])->name('users.store');
        Route::delete('users/{user}', [AdminController::class, 'userDestroy'])->name('users.destroy');

    
        Route::get('/profile', [AdminController::class, 'profile'])->name('profile');
        Route::post('/logout', [AdminAuthController::class, 'destroy'])->name('logout');
        Route::get('/payment-status', [PaymentStatusController::class, 'index'])->name('payment-status.index');
        Route::put('/payment-status/{order}', [PaymentStatusController::class, 'update'])->name('payment.update');

        Route::get('/calendar', [CalendarController::class, 'index'])->name('calendar.index');
        Route::get('/calendar/events', [CalendarController::class, 'events'])->name('calendar.events');
        Route::post('/calendar/reminders', [CalendarController::class, 'storeReminder'])->name('calendar.reminders.store');
        Route::delete('/calendar/reminders/{note}', [CalendarController::class, 'destroyReminder'])->name('calendar.reminders.destroy');
        Route::get('/calendar/day-events', [CalendarController::class, 'dayEvents'])->name('calendar.day-events');
        Route::post('/notifications/read-all', [CalendarController::class, 'markNotificationsRead'])->name('notifications.read-all');

        Route::put('/orders/{order}/status', [OrderController::class, 'updateStatus'])->name('orders.updateStatus');
        Route::post('/product-images/{image}/set-primary',[AdminController::class, 'setPrimaryImage'])->name('product-images.set-primary');
        Route::delete('/product-images/{image}',[AdminController::class, 'productImageDestroy'])->name('product-images.destroy');
        Route::get('/chats', [\App\Http\Controllers\Admin\ChatController::class, 'index'])->name('chats.index');
        Route::post('/chats/{conversation}/message', [\App\Http\Controllers\Admin\ChatController::class, 'send'])->name('chats.send');
    });
});
