<?php

namespace App\Http\Controllers;

use App\Http\Resources\CartResource;
use Illuminate\Http\Request;
use App\Models\Cart;
use Illuminate\Support\Facades\Auth;
use App\Http\Resources\ProductResource;
use App\Http\Requests\StoreItemCartRequest;
use App\Models\CartItem;

class CartController extends Controller
{
    public function index()
    {
        return response()->json(CartResource::collection(Cart::all()), 200);
    }

    public function show()
    {
        $user_id = Auth::id();

        $cart = Cart::where('user_id', $user_id)->first();

        if (!$cart) {
            return response()->json([
                'cart' => null,
                'products' => [],
                'total' => 0
            ], 200);
        }

        $products = $cart->items;

        return response()->json([
            'cart' => CartResource::make($cart),
            'products' => $products,
            'total' => $cart->total()
        ], 200);
    }


    public function store(StoreItemCartRequest $request)
    {
        $userId = Auth::id();

        $cart = Cart::firstOrCreate([
            'user_id' => $userId
        ]);

        $item = CartItem::where('cart_id', $cart->id)
            ->where('product_id', $request->product_id)
            ->first();

        if ($item) {
            $item->quantity += $request->quantity;
            $item->save();
        } else {
            CartItem::create([
                'cart_id' => $cart->id,
                'product_id' => $request->product_id,
                'quantity' => $request->quantity,
            ]);
        }

        return response()->json([
            'message' => 'Product added to cart successfully',
            'total' => $cart->total()
        ], 201);
    }
    public function destroy(int $product_id)
    {
        $userId = Auth::id();

        $cart = Cart::where('user_id', $userId)->first();

        if (!$cart) {
            return response()->json(['message' => 'Cart not found'], 404);
        }

        $item = CartItem::where('cart_id', $cart->id)
            ->where('product_id', $product_id)
            ->first();

        if (!$item) {
            return response()->json(['message' => 'Product not found in cart'], 404);
        }

        $item->delete();

        return response()->json([
            'message' => 'Product removed from cart successfully',
            'total' => $cart->total()
        ], 200);
    }



    public function clear()
    {
        $userId = Auth::id();

        $cart = Cart::where('user_id', $userId)->first();

        if (!$cart) {
            return response()->json([
                'message' => 'Cart is already empty'
            ], 200);
        }

        $cart->items()->delete();

        return response()->json([
            'message' => 'Cart cleared successfully',
            'total' => 0
        ], 200);
    }
}
