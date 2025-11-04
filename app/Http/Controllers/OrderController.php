<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class OrderController extends Controller
{
    public function create()
    {
        $cart = Session::get('cart', []);
        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Корзина пуста');
        }

        return view('orders.create', compact('cart'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'customer_name' => 'required|string|max:255',
            'address' => 'required|string',
            'payment_method' => 'required|in:МИР,VISA,MASTERCARD',
            'delivery_method' => 'required|string',
        ]);

        $cart = Session::get('cart', []);
        $total = 0;

        foreach ($cart as $productId => $item) {
            $product = \App\Models\Product::find($productId);
            $total += $product->price * $item['quantity'];
        }

        $order = Order::create([
            'user_id' => Auth::id(),
            'customer_name' => $request->customer_name,
            'address' => $request->address,
            'payment_method' => $request->payment_method,
            'delivery_method' => $request->delivery_method,
            'delivery_cost' => $this->calculateDeliveryCost($request->delivery_method),
            'total' => $total,
            'promo_code' => $request->promo_code,
            'status' => 'Новая'
        ]);

        foreach ($cart as $productId => $item) {
            $product = \App\Models\Product::find($productId);
            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $productId,
                'quantity' => $item['quantity'],
                'price' => $product->price
            ]);
        }

        Session::forget('cart');

        return redirect()->route('orders.show', $order->id)
                         ->with('success', 'Заказ успешно оформлен');
    }

    private function calculateDeliveryCost($method)
    {
        return match($method) {
            'express' => 500.00,
            'courier' => 300.00,
            default => 0.00,
        };
    }
}