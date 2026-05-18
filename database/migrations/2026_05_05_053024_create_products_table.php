<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
    $table->id();

    $table->foreignId('artisan_id')
        ->constrained('artisans')
        ->onDelete('cascade');

    $table->string('name');
    $table->text('description')->nullable();
    $table->string('category')->nullable();
    $table->string('technique')->nullable();
    $table->string('estimated_time')->nullable();

    $table->decimal('price', 10, 2)->default(0);
    $table->integer('stock')->default(1);

    $table->enum('status', ['borrador', 'pendiente', 'publicado', 'rechazado'])
        ->default('borrador');

    $table->enum('authenticity_status', ['sin_certificar', 'pendiente', 'certificado'])
        ->default('sin_certificar');

    $table->string('public_url')->nullable();
    $table->string('qr_code_url')->nullable();

    $table->timestamps();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
