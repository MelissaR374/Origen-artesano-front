<?php

namespace App\Http\Controllers;

use App\Models\Certificate;

class PublicVerificationController extends Controller
{
    public function show(string $code)
    {
        $certificate = Certificate::with([
            'product.artisan.user',
            'product.materials',
            'product.productionSteps',
            'product.images',
            'verifier',
        ])
            ->where('certificate_code', $code)
            ->firstOrFail();

        return view('public.verify', [
            'certificate' => $certificate,
            'product' => $certificate->product,
            'artisan' => $certificate->product->artisan,
        ]);
    }
}