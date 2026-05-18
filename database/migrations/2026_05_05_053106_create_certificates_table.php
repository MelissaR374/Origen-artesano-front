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
        Schema::create('certificates', function (Blueprint $table) {
    $table->id();

    $table->foreignId('product_id')
        ->constrained('products')
        ->onDelete('cascade');

    $table->string('certificate_code')->unique();
    $table->string('certificate_hash')->nullable();

    $table->string('blockchain_network')->default('beta_local');
    $table->string('contract_address')->nullable();
    $table->string('token_id')->nullable();
    $table->string('transaction_hash')->nullable();

    $table->string('certificate_url')->nullable();

    $table->enum('status', ['pendiente', 'certificado', 'rechazado'])
        ->default('pendiente');

    $table->foreignId('verified_by')
        ->nullable()
        ->constrained('users')
        ->nullOnDelete();

    $table->timestamp('minted_at')->nullable();

    $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('certificates');
    }
};
