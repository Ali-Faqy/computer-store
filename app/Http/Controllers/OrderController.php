<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Cart;
use App\Http\Resources\OrderResource;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;


class OrderController extends Controller

{
    public function checkout()
    {
        $cart = Cart::with('items.product')
            ->where('user_id', Auth::id())
            ->first();

        if (!$cart || $cart->items->isEmpty()) {
            return response()->json(['message' => 'Cart is empty'], 400);
        }

        foreach ($cart->items as $item) {
            if ($item->product->stock < $item->quantity) {
                return response()->json([
                    'message' => 'Insufficient stock',
                    'product_id' => $item->product->id
                ], 400);
            }
        }

        DB::beginTransaction();

        $total = 0;

        $order = Order::create([
            'user_id' => Auth::id(),
            'status' => 'pending',
            'total_price' => 0,
        ]);

        foreach ($cart->items as $item) {
            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $item->product_id,
                'price' => $item->product->price,
                'quantity' => $item->quantity,
            ]);

            $item->product->decrement('stock', $item->quantity);
            $total += $item->product->price * $item->quantity;
        }

        $order->update(['total_price' => $total]);
        $cart->items()->delete();

        DB::commit();

        return response()->json(new OrderResource($order), 201);
    }

    public function cancel($id)
    {
        $order = Order::where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        if ($order->status !== 'pending') {
            return response()->json([
                'message' => 'You cannot cancel this order'
            ], 403);
        }

        DB::beginTransaction();

        foreach ($order->items as $item) {
            $item->product->increment('stock', $item->quantity);
        }

        $order->update(['status' => 'cancelled']);

        DB::commit();

        return response()->json([
            'message' => 'Order cancelled successfully'
        ], 200);
    }

    public function myOrders()
    {
        $orders = Order::with('items.product')
            ->where('user_id', Auth::id())
            ->latest()
            ->get();

        return OrderResource::collection($orders);
    }

    public function allOrders()
    {
        $orders = Order::with('user', 'items.product')
            ->latest()
            ->get();

        return OrderResource::collection($orders);
    }

    public function showOrder($id)
    {
        $order = Order::with('user', 'items.product')
            ->findOrFail($id);

        return new OrderResource($order);
    }

    public function acceptOrder($id)
    {
        $order = Order::findOrFail($id);

        if ($order->status !== 'pending') {
            return response()->json([
                'message' => 'Order already processed'
            ], 400);
        }

        $order->update(['status' => 'accepted']);

        return response()->json([
            'message' => 'Order accepted successfully'
        ], 200);
    }
}
