<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\CartItem;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function index(): View
    {
        $orders = Order::with(['items.product.artisan', 'items.product.certificate'])
            ->where('user_id', auth()->id())
            ->latest()
            ->get();

        return view('client.orders', [
            'orders' => $orders,
        ]);
    }

    public function store(): RedirectResponse
    {
        $cartItems = CartItem::with('product')
            ->where('user_id', auth()->id())
            ->get();

        if ($cartItems->isEmpty()) {
            return redirect()
                ->route('client.cart.index')
                ->with('error', 'Tu carrito está vacío');
        }

        $total = $cartItems->sum(function ($item) {
            return $item->product->price * $item->quantity;
        });

        $order = Order::create([
            'user_id' => auth()->id(),
            'total' => $total,
            'payment_method' => 'pendiente_demo',
            'status' => 'pendiente',
            'order_date' => now(),
        ]);

        foreach ($cartItems as $item) {
            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $item->product_id,
                'quantity' => $item->quantity,
                'unit_price' => $item->product->price,
                'subtotal' => $item->product->price * $item->quantity,
            ]);
        }

        CartItem::where('user_id', auth()->id())->delete();

        return redirect()
            ->route('client.orders.index')
            ->with('success', 'Pedido generado correctamente');
    }
}