<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Stripe\Stripe;
use Stripe\Checkout\Session;

class PaymentController extends Controller
{
    public function createCheckoutSession(Request $request, $orderId)
    {
        $order = Order::where('user_id', $request->user()->id)->find($orderId);

        if (!$order) {
            return response()->json(['message' => 'Order not found'], 404);
        }

        if ($order->payment_status === 'paid') {
            return response()->json(['message' => 'Order is already paid'], 400);
        }

        Stripe::setApiKey(env('STRIPE_SECRET'));

        $checkoutSession = Session::create([
            'payment_method_types' => ['card'],
            'line_items' => [[
                'price_data' => [
                    'currency'     => 'usd',
                    'product_data' => [
                        'name' => 'Order #' . $order->id,
                    ],
                    'unit_amount'  => (int) ($order->total_price * 100),
                ],
                'quantity' => 1,
            ]],
            'mode'        => 'payment',
            'success_url' => url('/api/payment/success?order_id=' . $order->id),
            'cancel_url'  => url('/api/payment/cancel'),
        ]);

        return response()->json([
            'status'       => 'success',
            'checkout_url' => $checkoutSession->url
        ]);
    }

    public function success(Request $request)
    {
        $order = Order::find($request->order_id);

        if ($order) {
            $order->update([
                'payment_status' => 'paid',
                'status'         => 'processing'
            ]);
        }

        return response()->json([
            'status'  => 'success',
            'message' => 'Payment successful! Order status updated to processing.'
        ]);
    }
}