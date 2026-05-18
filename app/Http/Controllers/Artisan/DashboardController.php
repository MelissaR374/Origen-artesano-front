<?php

namespace App\Http\Controllers\Artisan;

use App\Http\Controllers\Controller;
use App\Models\Artisan;
use App\Models\Product;

class DashboardController extends Controller
{
    public function index()
    {
        $artisan = Artisan::with(['user', 'products.certificate'])
            ->first();

        $products = Product::with(['certificate', 'materials', 'productionSteps'])
            ->where('artisan_id', $artisan?->id)
            ->latest()
            ->get();

        return view('artisan.dashboard', [
            'artisan' => $artisan,
            'products' => $products,
            'totalProducts' => $products->count(),
            'publishedProducts' => $products->where('status', 'publicado')->count(),
            'certifiedProducts' => $products->where('authenticity_status', 'certificado')->count(),
            'pendingProducts' => $products->where('authenticity_status', 'pendiente')->count(),
        ]);
    }
}