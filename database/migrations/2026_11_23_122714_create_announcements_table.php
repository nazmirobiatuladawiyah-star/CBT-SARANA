<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Membuat tabel announcements untuk menyimpan pengumuman aplikasi.
     */
    public function up(): void
    {
        Schema::create('announcements', function (Blueprint $table) {
            $table->id();
            // Pembuat pengumuman; terhubung ke users dan tidak bisa dihapus saat masih dirujuk.
            $table->foreignId('user_id')->constrained('users')->restrictOnDelete();
            // Judul singkat dan isi utama pengumuman.
            $table->string('title', 150);
            $table->text('content');
            // Mengatur apakah pengumuman aktif dan kapan pengumuman dijadwalkan terbit.
            $table->boolean('is_active')->default(true);
            $table->timestamp('published_at')->nullable();
            // Waktu pembuatan dan perubahan record yang dikelola Laravel.
            $table->timestamps();
        });
    }

    /**
     * Menghapus tabel announcements saat migration ini dibatalkan.
     */
    public function down(): void
    {
        Schema::dropIfExists('announcements');
    }
};
