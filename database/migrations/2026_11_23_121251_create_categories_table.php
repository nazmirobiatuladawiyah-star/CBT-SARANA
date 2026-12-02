<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Membuat tabel categories sebagai pengelompokan produk.
     */
    public function up(): void
    {
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            // Nama kategori dibuat unik dan dapat dirujuk produk melalui category_id.
            $table->string('category_name')->unique();
            // Mencatat waktu pembuatan dan perubahan kategori.
            $table->timestamps();
        });
    }

    /**
     * Menghapus tabel categories saat migration ini dibatalkan.
     */
    public function down(): void
    {
        Schema::dropIfExists('categories');
    }
};
