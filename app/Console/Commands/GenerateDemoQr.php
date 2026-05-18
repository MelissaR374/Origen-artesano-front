<?php

namespace App\Console\Commands;

use App\Models\Certificate;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class GenerateDemoQr extends Command
{
    protected $signature = 'origen:generate-demo-qr';

    protected $description = 'Genera el código QR demo para el certificado de Origen Artesano';

    public function handle(): int
    {
        $certificate = Certificate::where('certificate_code', 'TRZ-2026-0001')->first();

        if (! $certificate) {
            $this->error('No se encontró el certificado TRZ-2026-0001');
            return self::FAILURE;
        }

        $url = url('/verificar/' . $certificate->certificate_code);

        $directory = storage_path('app/public/qrs');

        if (! File::exists($directory)) {
            File::makeDirectory($directory, 0755, true);
        }

        $fileName = $certificate->certificate_code . '.svg';
        $filePath = $directory . '/' . $fileName;

        QrCode::format('svg')
            ->size(300)
            ->margin(2)
            ->generate($url, $filePath);

        $certificate->update([
            'certificate_url' => '/verificar/' . $certificate->certificate_code,
            'product_id' => $certificate->product_id,
        ]);

        if ($certificate->product) {
            $certificate->product->update([
                'qr_code_url' => '/storage/qrs/' . $fileName,
            ]);
        }

        $this->info('QR generado correctamente');
        $this->line('URL: ' . $url);
        $this->line('Archivo: storage/app/public/qrs/' . $fileName);

        return self::SUCCESS;
    }
}