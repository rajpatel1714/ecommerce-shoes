<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Order;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::where('user_id', auth()->id())
                        ->with(['items.product.images'])
                        ->latest()
                        ->paginate(10);

        return view('orders.index', compact('orders'));
    }
}
