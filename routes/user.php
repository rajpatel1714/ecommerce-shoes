    <?php

    use Illuminate\Support\Facades\Route;
    use App\Http\Controllers\User\ProductController;
    use App\Http\Controllers\User\CartController;
    use App\Http\Controllers\User\ProfileController;
    use App\Http\Controllers\User\CheckoutController;
    use App\Http\Controllers\User\OrderController;
    use App\Http\Controllers\User\AddressController;
    use App\Http\Controllers\StripeController;
    use App\Http\Controllers\RazorpayController;
    use App\Http\Controllers\User\NotificationController;
    use App\Http\Controllers\Auth\GoogleController;
    use App\Models\Order;


    Route::get('/auth/google', [GoogleController::class, 'redirect'])->name('google.login');
    Route::get('/auth/google/callback', [GoogleController::class, 'callback']);

    Route::get('/password-reset-success', function () {
        return view('auth.password-reset-success');
    })->name('password.success');

    Route::get('/', [ProductController::class, 'home'])->name('home');

    Route::get('/about', fn () => view('about'))->name('about');
    Route::get('/contact', fn () => view('contact'))->name('contact');
    Route::get('/wishlist', fn () => view('wishlist'))->name('wishlist');

    Route::get('/products', [ProductController::class, 'index'])->name('products.index');
    Route::get('/products/{slug}', [ProductController::class, 'show'])->name('products.show');

    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    Route::get('/cart/add', function () {
        return redirect()->route('cart.index')
            ->with('error', 'Use the Add to Cart button to add items.');
    })->name('cart.add.get');
    Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');
    Route::patch('/cart/update', [CartController::class, 'update'])->name('cart.update');
    Route::delete('/cart/remove', [CartController::class, 'remove'])->name('cart.remove');

    Route::middleware('auth')->group(function () {
        Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
        
        Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
        Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
        Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    });

    Route::middleware(['auth'])->group(function () {
        Route::get('/notifications', [NotificationController::class, 'index'])
            ->name('notifications.index');
    });

    Route::middleware('auth')->group(function () {
        Route::get('/addresses', [AddressController::class, 'index'])
            ->name('addresses.index');
        Route::get('/addresses/{address}', [AddressController::class, 'show'])
            ->name('addresses.show');
        Route::get('/addresses/{address}/edit', [AddressController::class, 'edit'])
            ->name('addresses.edit');
        Route::post('/addresses', [AddressController::class, 'store'])
            ->name('addresses.store');
        Route::patch('/addresses/{address}', [AddressController::class, 'update'])
            ->name('addresses.update');
        Route::patch('/addresses/{address}/default', [AddressController::class, 'setDefault'])
            ->name('addresses.default');
        Route::delete('/addresses/{address}', [AddressController::class, 'destroy'])
            ->name('addresses.destroy');

        Route::get('/orders', [OrderController::class, 'index'])
            ->name('orders.index');
        Route::get('/orders/{order}', [OrderController::class, 'show'])
            ->name('orders.show');
        Route::patch('/orders/{order}/cancel', [OrderController::class, 'cancel'])
            ->name('orders.cancel');
        Route::get('/checkout', [CheckoutController::class, 'index'])
            ->name('checkout');
        Route::post('/checkout', [CheckoutController::class, 'store'])
            ->name('checkout.store');
        Route::get('/chat', [\App\Http\Controllers\User\ChatController::class, 'index'])->name('chat.index');
        Route::post('/chat/{conversation}/message', [\App\Http\Controllers\User\ChatController::class, 'send'])->name('chat.send');

        Route::get('/order-success', function () {
            if (auth()->check()) {
                auth()->user()->update(['cart_json' => []]);
            }
            session()->forget('cart');

            $order = null;
            $lastOrderId = session('last_order_id');

            if ($lastOrderId) {
                $order = Order::where('user_id', auth()->id())->find($lastOrderId);
            }

            return view('order-complete', compact('order'));
        })->name('order.success');

        Route::post('/stripe/checkout-session', [StripeController::class, 'createCheckoutSession'])
            ->name('stripe.checkout-session');
        Route::get('/stripe/success', [StripeController::class, 'success'])
            ->name('stripe.success');
        Route::get('/stripe/cancel', [StripeController::class, 'cancel'])
            ->name('stripe.cancel');
        Route::post('/razorpay/upi-link', [RazorpayController::class, 'createUpiLink'])
            ->name('razorpay.upi-link');
        Route::get('/razorpay/success/{order}', [RazorpayController::class, 'success'])
            ->name('razorpay.success');
    });
