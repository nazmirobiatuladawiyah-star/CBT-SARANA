<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('services', function (Blueprint $table) {
            $table->decimal('price', 12, 2)->nullable()->change();
            $table->unique('service_name');
        });
    }

    public function down(): void
    {
        // The original schema requires a price, so restore a neutral value for records created without one.
        DB::table('services')
            ->whereNull('price')
            ->update(['price' => 0]);

        Schema::table('services', function (Blueprint $table) {
            $table->dropUnique(['service_name']);
            $table->decimal('price', 12, 2)->nullable(false)->change();
        });
    }
};
