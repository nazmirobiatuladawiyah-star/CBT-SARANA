<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Membuat tabel services untuk data layanan yang ditawarkan aplikasi.
     */
    public function up(): void
    {
        Schema::create('services', function (Blueprint $table) {
            $table->id();
            // Menyimpan nama layanan, deskripsi opsional, harga, dan status layanan.
            $table->string('service_name', 150);
            $table->text('description')->nullable();
            $table->decimal('price', 12, 2);
            $table->string('status', 20)->default('active');
            // Mencatat waktu pembuatan dan perubahan layanan.
            $table->timestamps();
        });
    }

    /**
     * Menghapus tabel services saat migration ini dibatalkan.
     */
    public function down(): void
    {
        Schema::dropIfExists('services');
    }
};
