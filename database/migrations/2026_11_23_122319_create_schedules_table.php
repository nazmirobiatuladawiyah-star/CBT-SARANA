<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Membuat tabel schedules untuk menyimpan jam operasional per hari.
     */
    public function up(): void
    {
        Schema::create('schedules', function (Blueprint $table) {
            $table->id();
            // Nama hari harus unik agar hanya ada satu jadwal untuk setiap hari.
            $table->string('day', 20)->unique();
            // Jam dapat kosong untuk hari tutup; is_closed menandai kondisi tersebut.
            $table->time('open_time')->nullable();
            $table->time('close_time')->nullable();
            $table->boolean('is_closed')->default(false);
            $table->text('description')->nullable();
            // Mencatat waktu pembuatan dan perubahan jadwal.
            $table->timestamps();
        });
    }

    /**
     * Menghapus tabel schedules saat migration ini dibatalkan.
     */
    public function down(): void
    {
        Schema::dropIfExists('schedules');
    }
};
