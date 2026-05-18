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
        Schema::create('artisans', function (Blueprint $table) {
    $table->id();

    $table->foreignId('user_id')
        ->constrained('users')
        ->onDelete('cascade');

    $table->string('workshop_name');
    $table->string('community')->nullable();
    $table->string('municipality')->nullable();
    $table->string('state')->nullable();
    $table->string('craft_type')->nullable();
    $table->text('biography')->nullable();
    $table->string('phone')->nullable();
    $table->string('profile_photo')->nullable();

    $table->enum('verification_status', ['pendiente', 'aprobado', 'rechazado'])
        ->default('pendiente');

    $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('artisans');
    }
};
