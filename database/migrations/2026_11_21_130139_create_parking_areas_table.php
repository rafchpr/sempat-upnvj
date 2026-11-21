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
        Schema::create('parking_areas', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->string('location_desc');
            $table->unsignedInteger('tariff_idr')->default(0);
            $table->time('open_time')->default('06:00:00');
            $table->time('close_time')->default('21:00:00');
            $table->time('typical_full_time')->nullable();
            $table->boolean('supports_motor')->default(true);
            $table->boolean('supports_car')->default(false);
            $table->unsignedInteger('capacity_estimate')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('parking_areas');
    }
};
