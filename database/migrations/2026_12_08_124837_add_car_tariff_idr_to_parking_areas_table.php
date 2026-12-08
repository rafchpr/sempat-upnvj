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
        Schema::table('parking_areas', function (Blueprint $table) {
            $table->unsignedInteger('car_tariff_idr')->nullable()->after('tariff_idr');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('parking_areas', function (Blueprint $table) {
            $table->dropColumn('car_tariff_idr');
        });
    }
};
