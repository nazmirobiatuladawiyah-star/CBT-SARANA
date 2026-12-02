<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Membuat tabel statuses untuk menyimpan status milik pengguna.
     */
    public function up(): void
    {
        Schema::create('statuses', function (Blueprint $table) {
            $table->id();
            // Menghubungkan status ke pemiliknya di tabel users.
            $table->foreignId('user_id')->constrained('users')->restrictOnDelete();
            // Nilai status dibatasi panjangnya; keterangan tambahan boleh kosong.
            $table->string('status', 30);
            $table->text('description')->nullable();
            // Mencatat waktu pembuatan dan perubahan status.
            $table->timestamps();
        });
    }

    /**
     * Menghapus tabel statuses saat migration ini dibatalkan.
     */
    public function down(): void
    {
        Schema::dropIfExists('statuses');
    }
};
