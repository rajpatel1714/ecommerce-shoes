<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RazorpayController;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;

require __DIR__.'/user.php';
require __DIR__.'/admin.php';
require __DIR__.'/auth.php';

// Safety fallback: handle GET /cart/add even if route cache or includes are stale.
Route::get('/cart/add', function () {
    return redirect()->route('cart.index')
        ->with('error', 'Use the Add to Cart button to add items.');
});

Route::get('/order-complete', function () {
    return 'Payment Successful';
})->name('order.complete');

Route::post('/webhooks/razorpay', [RazorpayController::class, 'webhook'])
    ->withoutMiddleware([VerifyCsrfToken::class])
    ->name('razorpay.webhook');
