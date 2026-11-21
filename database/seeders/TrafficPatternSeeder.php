<?php

namespace Database\Seeders;

use App\Models\OriginArea;
use App\Models\TrafficPattern;
use Illuminate\Database\Seeder;

class TrafficPatternSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Base free-flow travel times (minutes) for motorcycles from each area to UPNVJ Pondok Labu.
        // Yohanes can replace these estimates with real questionnaire averages later.
        $baseMotorMinutes = [
            'cinere' => 12,
            'fatmawati' => 15,
            'cilandak' => 16,
            'lebak-bulus' => 18,
            'ragunan' => 20,
            'ciputat' => 24,
            'depok-margonda' => 30,
            'pamulang' => 34,
        ];

        // Hourly congestion multiplier across a typical Jakarta commute day (06:00 - 19:00).
        $hourlyMultipliers = [
            6 => 1.15,
            7 => 1.65,
            8 => 1.85,
            9 => 1.45,
            10 => 1.15,
            11 => 1.10,
            12 => 1.25,
            13 => 1.20,
            14 => 1.15,
            15 => 1.30,
            16 => 1.55,
            17 => 1.80,
            18 => 1.70,
            19 => 1.35,
        ];

        $areas = OriginArea::query()->get();
        $rows = [];
        $now = now();

        foreach ($areas as $area) {
            $baseMotor = $baseMotorMinutes[$area->slug] ?? 20;

            foreach (['motor' => 1.0, 'mobil' => 1.45] as $mode => $modeFactor) {
                // 1 = Senin .. 6 = Sabtu
                for ($day = 1; $day <= 6; $day++) {
                    $dayFactor = match ($day) {
                        1 => 1.10, // Senin pagi lebih padat
                        5 => 1.08, // Jumat cenderung lebih padat
                        6 => 0.80, // Sabtu lebih lancar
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
