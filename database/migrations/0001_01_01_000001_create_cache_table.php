<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Membuat tabel cache dan kunci cache untuk penyimpanan cache database Laravel.
     */
    public function up(): void
    {
        // cache menyimpan nilai berdasarkan key dengan batas waktu kedaluwarsa.
        Schema::create('cache', function (Blueprint $table) {
            $table->string('key')->primary();
            $table->mediumText('value');
            $table->bigInteger('expiration')->index();
        });

        // cache_locks mengoordinasikan akses eksklusif ke cache di antara proses aplikasi.
        Schema::create('cache_locks', function (Blueprint $table) {
            $table->string('key')->primary();
            $table->string('owner');
            $table->bigInteger('expiration')->index();
        });
    }

    /**
     * Menghapus tabel cache dan cache_locks saat migration ini dibatalkan.
     */
    public function down(): void
    {
        Schema::dropIfExists('cache');
        Schema::dropIfExists('cache_locks');
    }
};
