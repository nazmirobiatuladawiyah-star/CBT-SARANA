<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Membuat tabel products untuk data katalog dan persediaan produk.
     */
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            // Menghubungkan produk ke categories; kategori yang masih dipakai tidak dapat dihapus.
            $table->foreignId('category_id')->constrained('categories')->restrictOnDelete();
            // Menyimpan nama, gambar opsional, harga, stok, dan deskripsi opsional produk.
            $table->string('product_name', 150);
            $table->string('image')->nullable();
            $table->decimal('price', 12, 2);
            $table->unsignedInteger('stock')->default(0);
            $table->text('description')->nullable();
            // Mencatat waktu pembuatan dan perubahan produk.
            $table->timestamps();
        });
    }

    /**
     * Menghapus tabel products saat migration ini dibatalkan.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
