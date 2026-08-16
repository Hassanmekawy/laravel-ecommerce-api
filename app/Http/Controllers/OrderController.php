<?php

namespace App\Http\Controllers;

use App\Models\CartItem;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $orders = Order::with('items.product')
            ->where('user_id', $request->user()->id)
            ->latest()
            ->get();

        return response()->json(['status' => 'success', 'data' => $orders]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'shipping_address' => 'required|string|max:500',
        ]);

        $user = $request->user();
        $cartItems = CartItem::with('product')->where('user_id', $user->id)->get();

        if ($cartItems->isEmpty()) {
            return response()->json(['message' => 'Cart is empty'], 400);
        }

        return DB::transaction(function () use ($user, $cartItems, $request) {
            $totalPrice = 0;

            foreach ($cartItems as $item) {
                if ($item->product->stock_quantity < $item->quantity) {
                    throw new \Exception("Product {$item->product->name} out of stock");
                }
                $totalPrice += $item->product->price * $item->quantity;
            }

            $order = Order::create([
                'user_id'          => $user->id,
                'total_price'      => $totalPrice,
                'shipping_address' => $request->shipping_address,
            ]);

            foreach ($cartItems as $item) {
                OrderItem::create([
                    'order_id'   => $order->id,
                    'product_id' => $item->product_id,
                    'quantity'   => $item->quantity,
                    'price'      => $item->product->price,
                ]);

                $item->product->decrement('stock_quantity', $item->quantity);
            }

            CartItem::where('user_id', $user->id)->delete();

            return response()->json([
                'status'  => 'success',
                'message' => 'Order placed successfully',
                'data'    => $order->load('items.product')
            ], 201);
        });
    }
        public function pay(Order $order)
    {
        return response()->json([
            'status' => 'success',
            'message' => 'Stripe checkout link generated successfully (Dummy)',
            'checkout_url' => 'https://checkout.stripe.com/pay/cs_test_dummy_link'
        ]);
    }
}