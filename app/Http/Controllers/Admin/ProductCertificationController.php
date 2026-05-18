<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Certificate;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\File;
use Illuminate\View\View;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class ProductCertificationController extends Controller
{
    public function index(): View
    {
        $products = Product::with(['artisan.user', 'materials', 'productionSteps', 'images', 'certificate'])
            ->where('status', 'pendiente')
            ->latest()
            ->get();

        return view('admin.products.pending', [
            'products' => $products,
        ]);
    }

    public function certify(Product $product): RedirectResponse
    {
        if ($product->certificate) {
            return back()->with('error', 'Esta pieza ya tiene un certificado generado');
        }

        $certificateCode = 'OA-' . now()->format('Y') . '-' . str_pad($product->id, 5, '0', STR_PAD_LEFT);

        $certificateHash = hash(
            'sha256',
            $product->id .
            $product->name .
            $product->artisan->workshop_name .
            $certificateCode .
            now()
        );

        $transactionHash = hash(
            'sha256',
            $certificateCode .
            $certificateHash .
            auth()->id() .
            now()
        );

        $certificate = Certificate::create([
            'product_id' => $product->id,
            'certificate_code' => $certificateCode,
            'certificate_hash' => $certificateHash,
            'blockchain_network' => 'beta_local',
            'transaction_hash' => $transactionHash,
            'certificate_url' => '/verificar/' . $certificateCode,
            'status' => 'certificado',
            'verified_by' => auth()->id(),
            'minted_at' => now(),
        ]);

        $directory = storage_path('app/public/qrs');

        if (! File::exists($directory)) {
            File::makeDirectory($directory, 0755, true);
        }

        $fileName = $certificate->certificate_code . '.svg';
        $filePath = $directory . '/' . $fileName;

        QrCode::format('svg')
            ->size(300)
            ->margin(2)
            ->generate(url('/verificar/' . $certificate->certificate_code), $filePath);

        $product->update([
            'status' => 'publicado',
            'authenticity_status' => 'certificado',
            'public_url' => '/productos/' . $product->id,
            'qr_code_url' => '/storage/qrs/' . $fileName,
        ]);

        return redirect()
            ->route('admin.products.pending')
            ->with('success', 'Pieza certificada correctamente. Se generó certificado y QR');
    }
}