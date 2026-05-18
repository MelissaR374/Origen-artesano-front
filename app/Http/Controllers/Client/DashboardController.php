<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\CartItem;
use App\Models\Order;
use App\Models\Product;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        return view('client.dashboard', [
            'user' => $user,
            'availableProducts' => Product::where('status', 'publicado')->count(),
            'certifiedProducts' => Product::where('authenticity_status', 'certificado')->count(),
            'cartItems' => CartItem::where('user_id', $user->id)->count(),
            'orders' => Order::where('user_id', $user->id)->count(),
            'latestProducts' => Product::with(['artisan', 'certificate', 'images'])
                ->where('status', 'publicado')
                ->latest()
                ->take(3)
                ->get(),
        ]);
    }
}