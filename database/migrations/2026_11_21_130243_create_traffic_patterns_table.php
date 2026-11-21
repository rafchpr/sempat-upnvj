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
        Schema::create('traffic_patterns', function (Blueprint $table) {
            $table->id();
            $table->foreignId('origin_area_id')->constrained()->cascadeOnDelete();
            $table->string('vehicle_mode', 20)->default('motor');
            $table->unsignedTinyInteger('day_of_week');
            $table->unsignedTinyInteger('hour_of_day');
            $table->unsignedSmallInteger('avg_travel_minutes');
            $table->string('congestion_level', 20)->default('lancar');
            $table->timestamps();

            $table->unique(
                ['origin_area_id', 'vehicle_mode', 'day_of_week', 'hour_of_day'],
                'traffic_pattern_unique'
            );
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('traffic_patterns');
    }
};
