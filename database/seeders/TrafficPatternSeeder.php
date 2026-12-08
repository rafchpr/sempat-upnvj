<?php

namespace Database\Seeders;

use App\Models\OriginArea;
use App\Models\TrafficPattern;
use Illuminate\Database\Seeder;

class TrafficPatternSeeder extends Seeder
{
    public function run(): void
    {
        $baseMotorMinutes = [
            'cinere' => 18,
            'fatmawati' => 28,
            'cilandak' => 20,
            'lebak-bulus' => 10,
            'ragunan' => 27,
            'ciputat' => 26,
            'depok-margonda' => 42,
            'pamulang' => 36,
        ];

        $hourlyMultipliers = [
            6 => 1.15,
            7 => 1.65,
            8 => 1.85,
            9 => 1.45,
            10 => 1.15,
            11 => 1.10,
            12 => 1.25,
            13 => 1.20,
            14 => 1.18,
            15 => 1.32,
            16 => 1.60,
            17 => 1.85,
            18 => 1.70,
            19 => 1.35,
        ];

        $areas = OriginArea::query()->get();
        $rows = [];
        $now = now();

        foreach ($areas as $area) {
            $baseMotor = $baseMotorMinutes[$area->slug] ?? 20;

            foreach (['motor' => 1.0, 'mobil' => 1.45] as $mode => $modeFactor) {
                for ($day = 1; $day <= 6; $day++) {
                    $dayFactor = match ($day) {
                        1 => 1.15,
                        2 => 1.12,
                        3 => 1.00,
                        4 => 0.95,
                        5 => 0.88,
                        6 => 0.82,
                        default => 1.00,
                    };

                    foreach ($hourlyMultipliers as $hour => $hourFactor) {
                        $effectiveFactor = $hourFactor * $dayFactor;
                        $minutes = (int) round($baseMotor * $modeFactor * $effectiveFactor);

                        $congestionLevel = match (true) {
                            $effectiveFactor >= 1.55 => 'macet',
                            $effectiveFactor >= 1.25 => 'padat',
                            default => 'lancar',
                        };

                        $rows[] = [
                            'origin_area_id' => $area->id,
                            'vehicle_mode' => $mode,
                            'day_of_week' => $day,
                            'hour_of_day' => $hour,
                            'avg_travel_minutes' => $minutes,
                            'congestion_level' => $congestionLevel,
                            'created_at' => $now,
                            'updated_at' => $now,
                        ];
                    }
                }
            }
        }

        foreach (array_chunk($rows, 250) as $chunk) {
            TrafficPattern::query()->upsert(
                $chunk,
                ['origin_area_id', 'vehicle_mode', 'day_of_week', 'hour_of_day'],
                ['avg_travel_minutes', 'congestion_level', 'updated_at']
            );
        }
    }
}
