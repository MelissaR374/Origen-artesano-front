<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Artisan;
use App\Models\Certificate;
use App\Models\Product;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', [
            'totalUsers' => User::count(),
            'totalArtisans' => Artisan::count(),
            'pendingArtisans' => Artisan::where('verification_status', 'pendiente')->count(),
            'totalProducts' => Product::count(),
            'publishedProducts' => Product::where('status', 'publicado')->count(),
            'certifiedProducts' => Product::where('authenticity_status', 'certificado')->count(),
            'totalCertificates' => Certificate::count(),
        ]);
    }
}