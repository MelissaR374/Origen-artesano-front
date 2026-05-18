<?php

namespace App\Http\Controllers;

use App\Models\Product;

class PublicCatalogController extends Controller
{
    public function index()
    {
        $products = Product::with(['artisan.user', 'certificate', 'images'])
            ->where('status', 'publicado')
            ->latest()
            ->get();

        return view('public.catalog', [
            'products' => $products,
        ]);
    }

    public function show(Product $product)
    {
        $product->load([
            'artisan.user',
            'materials',
            'productionSteps',
            'images',
            'certificate',
        ]);

        return view('public.product-show', [
            'product' => $product,
            'artisan' => $product->artisan,
            'certificate' => $product->certificate,
        ]);
    }
}