<?php

namespace Database\Seeders;

use App\Models\Artisan;
use App\Models\Certificate;
use App\Models\Material;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\ProductionStep;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::firstOrCreate(
            ['email' => 'admin@origenartesano.com'],
            [
                'name' => 'Administrador',
                'lastname' => 'Origen Artesano',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'is_active' => true,
            ]
        );

        $artisanUser = User::firstOrCreate(
            ['email' => 'artesano@origenartesano.com'],
            [
                'name' => 'José',
                'lastname' => 'Ramírez',
                'password' => Hash::make('password'),
                'role' => 'artesano',
                'is_active' => true,
            ]
        );

        $artisan = Artisan::firstOrCreate(
            ['user_id' => $artisanUser->id],
            [
                'workshop_name' => 'Raíces de Barro',
                'community' => 'Comunidad artesanal',
                'municipality' => 'Dolores Hidalgo',
                'state' => 'Guanajuato',
                'craft_type' => 'Cerámica tradicional',
                'biography' => 'Taller familiar dedicado a la elaboración de piezas de barro pintadas a mano, preservando técnicas tradicionales de la región',
                'phone' => '4150000000',
                'verification_status' => 'aprobado',
            ]
        );

        $buyer = User::firstOrCreate(
            ['email' => 'comprador@origenartesano.com'],
            [
                'name' => 'Cliente',
                'lastname' => 'Demo',
                'password' => Hash::make('password'),
                'role' => 'comprador',
                'is_active' => true,
            ]
        );

        $barro = Material::firstOrCreate(
            ['name' => 'Barro local'],
            [
                'description' => 'Material extraído de la región y preparado artesanalmente',
                'origin' => 'Dolores Hidalgo, Guanajuato',
                'sustainable_status' => 'sostenible',
            ]
        );

        $pigmentos = Material::firstOrCreate(
            ['name' => 'Pigmentos naturales'],
            [
                'description' => 'Pigmentos utilizados para decoración manual',
                'origin' => 'Región centro de México',
                'sustainable_status' => 'no_especificado',
            ]
        );

        $product = Product::firstOrCreate(
            ['name' => 'Jarrón de barro tradicional'],
            [
                'artisan_id' => $artisan->id,
                'description' => 'Pieza artesanal elaborada y pintada a mano, inspirada en diseños tradicionales de Guanajuato',
                'category' => 'Cerámica',
                'technique' => 'Moldeado y pintado a mano',
                'estimated_time' => '3 días',
                'price' => 450.00,
                'stock' => 1,
                'status' => 'publicado',
                'authenticity_status' => 'certificado',
                'public_url' => '/productos/jarron-de-barro-tradicional',
                'qr_code_url' => '/storage/qrs/TRZ-2026-0001.png',
            ]
        );

        $product->materials()->syncWithoutDetaching([
            $barro->id => [
                'quantity_description' => 'Material principal de la pieza',
                'notes' => 'Preparado de forma artesanal',
            ],
            $pigmentos->id => [
                'quantity_description' => 'Decoración exterior',
                'notes' => 'Aplicados manualmente',
            ],
        ]);

        ProductionStep::firstOrCreate(
            ['product_id' => $product->id, 'step_order' => 1],
            [
                'step_name' => 'Selección del barro',
                'description' => 'Se selecciona barro local adecuado para el modelado de la pieza',
                'step_date' => now()->subDays(4)->toDateString(),
            ]
        );

        ProductionStep::firstOrCreate(
            ['product_id' => $product->id, 'step_order' => 2],
            [
                'step_name' => 'Moldeado',
                'description' => 'El artesano da forma al jarrón utilizando técnicas manuales tradicionales',
                'step_date' => now()->subDays(3)->toDateString(),
            ]
        );

        ProductionStep::firstOrCreate(
            ['product_id' => $product->id, 'step_order' => 3],
            [
                'step_name' => 'Pintado y acabado',
                'description' => 'La pieza es decorada con pigmentos y se realiza el acabado final',
                'step_date' => now()->subDays(1)->toDateString(),
            ]
        );

        ProductImage::firstOrCreate(
            ['product_id' => $product->id, 'image_type' => 'producto'],
            [
                'image_url' => 'https://images.unsplash.com/photo-1578749556568-bc2c40e68b61',
                'description' => 'Imagen demostrativa de pieza artesanal',
            ]
        );

        $certificateCode = 'TRZ-2026-0001';

        Certificate::firstOrCreate(
            ['certificate_code' => $certificateCode],
            [
                'product_id' => $product->id,
                'certificate_hash' => hash('sha256', $product->id . $product->name . $artisan->workshop_name . $certificateCode),
                'blockchain_network' => 'beta_local',
                'transaction_hash' => hash('sha256', $certificateCode . now()),
                'certificate_url' => '/verificar/' . $certificateCode,
                'status' => 'certificado',
                'verified_by' => $admin->id,
                'minted_at' => now(),
            ]
        );
    }
}