<?php

use Illuminate\Support\Facades\Route;

require __DIR__.'/user.php';
require __DIR__.'/admin.php';
require __DIR__.'/auth.php';

Route::get('/cart/add', function () {
    return redirect()->route('cart.index')
        ->with('error', 'Use the Add to Cart button to add items.');
});

Route::get('/order-complete', function () {
    return 'Payment Successful';
})->name('order.complete');
