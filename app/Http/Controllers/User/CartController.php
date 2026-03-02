<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\ProductVariant;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        $cart = $this->getCart();

        foreach ($cart as $id => $item) {
            if (empty($item['product_id']) && !empty($item['name'])) {
                $product = \App\Models\Product::where('name', $item['name'])->first();
                if ($product) {
                    $cart[$id]['product_id'] = $product->id;
                }
            }
        }
        $this->saveCart($cart);
        $total = array_reduce($cart, function($carry, $item) {
            return $carry + ($item['price'] * $item['quantity']);
        }, 0);

        return view('cart.index', compact('cart', 'total'));
    }

    public function add(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'size' => 'required|string',
            'quantity' => 'nullable|integer|min:1|max:10',
        ]);

        $quantity = (int) $request->input('quantity', 1);
        if ($quantity < 1) {
            $quantity = 1;
        }
        if ($quantity > 10) {
            $quantity = 10;
        }

        $variant = ProductVariant::with('product.images')
            ->where('product_id', $request->product_id)
            ->where('size', $request->size)
            ->first();
        if (!$variant) {
            return back()->with('error', 'Selected size is not available for this product.');
        }

        $cart = $this->getCart();
        $id = $variant->id;

        $available = (int) $variant->stock_quantity;
        if ($available < 1) {
            return back()->with('error', "Stock not available for size {$variant->size}.");
        }

        $existingQty = isset($cart[$id]) ? (int) $cart[$id]['quantity'] : 0;
        $newQty = $existingQty + $quantity;

        if ($newQty > $available) {
            return back()->with('error', "Stock not available, only {$available} available for size {$variant->size}.");
        }

        $basePrice = $variant->product->discounted_price ?? $variant->product->base_price;
        $price = $basePrice + $variant->additional_price;
        $image = $variant->product->images->where('is_primary', true)->first();

        $id = $variant->id;

        if(isset($cart[$id])) {
            $cart[$id]['quantity'] += $quantity;
        } else {
            $cart[$id] = [
                "name" => $variant->product->name,
                "size" => $variant->size,
                "brand" => $variant->product->brand->name,
                "quantity" => $quantity,
                "price" => $price,
                "image" => $image ? $image->image_path : null,
                "variant_id" => $variant->id,
                "product_id" => $variant->product->id,
                "product_slug" => $variant->product->slug
            ];
        }

        $this->saveCart($cart);
        return redirect()->route('cart.index')->with('success', 'Product added to cart successfully!');
    }

    public function update(Request $request)
    {
        $request->validate([
            'id' => 'required|integer',
            'quantity' => 'required|integer|min:1|max:10',
        ]);

        $cart = $this->getCart();
        $id = (int) $request->id;
        $qty = (int) $request->quantity;

        if (!isset($cart[$id])) {
            return response()->json(['message' => 'Cart item not found.'], 404);
        }

        $variant = ProductVariant::find($id);
        if (!$variant) {
            return response()->json(['message' => 'Product variant not found.'], 404);
        }

        $available = (int) $variant->stock_quantity;
        if ($qty > $available) {
            return response()->json([
                'message' => "Stock not available, only {$available} available for size {$variant->size}."
            ], 422);
        }

        $cart[$id]['quantity'] = $qty;
        $this->saveCart($cart);

        return response()->json(['message' => 'Cart updated successfully']);
    }

    public function remove(Request $request)
    {
        if($request->id) {
            $cart = $this->getCart();
            if(isset($cart[$request->id])) {
                unset($cart[$request->id]);
                $this->saveCart($cart);
            }
            session()->flash('success', 'Product removed successfully');
        }
    }

    private function getCart(): array
    {
        if (auth()->check()) {
            return auth()->user()->cart_json ?? [];
        }
        return session()->get('cart', []);
    }

    private function saveCart(array $cart): void
    {
        if (auth()->check()) {
            auth()->user()->update(['cart_json' => $cart]);
            session()->forget('cart');
            return;
        }
        session()->put('cart', $cart);
    }
}
