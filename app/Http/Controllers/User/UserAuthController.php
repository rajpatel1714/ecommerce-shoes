<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class UserAuthController extends Controller
{
    /**
     * Display the user login view.
     */
    public function login(): View|RedirectResponse
    {
        return view('user.auth.login');
    }

    /**
     * Handle an incoming user authentication request.
     */
    public function storeLogin(LoginRequest $request): RedirectResponse
    {
        // 1️⃣ Get guest cart BEFORE login
        $guestCart = session()->get('cart', []);

        // 2️⃣ Login user
        $request->authenticate();
        $request->session()->regenerate();

        // 3️⃣ Merge guest cart into user cart
        if (!empty($guestCart)) {
            $user = auth()->user();
            $userCart = $user->cart_json ?? [];

            foreach ($guestCart as $key => $item) {
                if (isset($userCart[$key])) {
                    // same variant → increase quantity
                    $userCart[$key]['quantity'] += $item['quantity'];
                } else {
                    // new item
                    $userCart[$key] = $item;
                }
            }
            // 4️⃣ Save merged cart
            $user->update([
                'cart_json' => $userCart
            ]);
            // 5️⃣ Clear session cart
            session()->forget('cart');
        }
        // 6️⃣ Redirect to cart (better UX)
        return redirect()->route('cart.index');
    }

    /**
     * Display the user registration view.
     */
    public function register(): View
    {
        return view('user.auth.register');
    }

    /**
     * Handle an incoming user registration request.
     */
    public function storeRegister(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        event(new Registered($user));

        Auth::login($user);

        return redirect(route('home', absolute: false));
    }

    /**
     * Destroy an authenticated session.
     */
    public function logout(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}
