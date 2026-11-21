<?php

namespace Database\Seeders;

use App\Models\Building;
use App\Models\ParkingArea;
use App\Models\ParkingRule;
use Illuminate\Database\Seeder;

class ParkingRuleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $parkingByName = ParkingArea::query()->pluck('id', 'name');
        $buildingByCode = Building::query()->pluck('id', 'code');

        $rules = [
            [
                'parking' => 'Parkir Sebelah FIK',
                'building' => 'FIK',
                'vehicle_mode' => 'motor',
                'arrive_before_time' => '07:30:00',
                'recommendation_text' => 'Datang sebelum 07:30 untuk parkir di Sebelah FIK (hanya 2 menit jalan kaki ke gedung FIK).',
                'priority' => 1,
            ],
            [
                'parking' => 'Parkir Area Kantin',
                'building' => 'FEB',
                'vehicle_mode' => 'motor',
                'arrive_before_time' => '07:45:00',
                'recommendation_text' => 'Datang sebelum 07:45 untuk mendapat slot motor di Area Kantin dekat gedung FEB & FISIP.',
                'priority' => 1,
            ],
            [
                'parking' => 'Parkir Area Kantin',
                'building' => 'FISIP',
                'vehicle_mode' => 'motor',
                'arrive_before_time' => '07:45:00',
                'recommendation_text' => 'Datang sebelum 07:45 untuk parkir di Area Kantin (3 menit jalan kaki ke FISIP).',
                'priority' => 1,
            ],
            [
                'parking' => 'Parkir APU',
                'building' => 'FH',
                'vehicle_mode' => 'motor',
                'arrive_before_time' => '08:00:00',
                'recommendation_text' => 'Datang sebelum 08:00 untuk parkir di Area APU (3 menit jalan kaki ke FH & FK).',
                'priority' => 1,
            ],
            [
                'parking' => 'Parkir APU',
                'building' => 'FK',
                'vehicle_mode' => 'motor',
                'arrive_before_time' => '08:00:00',
                'recommendation_text' => 'Datang sebelum 08:00 untuk parkir di Area APU agar dekat dengan gedung FK.',
                'priority' => 1,
            ],
            [
                'parking' => 'Parkir Anggrek',
                'building' => null,
                'vehicle_mode' => 'motor',
                'arrive_before_time' => '09:00:00',
                'recommendation_text' => 'Jika tiba setelah 07:45, langsung menuju Parkir Anggrek agar tidak berputar mencari slot kosong.',
                'priority' => 2,
            ],
            [
                'parking' => 'Parkir Utama / Lapangan',
                'building' => null,
                'vehicle_mode' => 'mobil',
                'arrive_before_time' => '07:50:00',
                'recommendation_text' => 'Pengguna mobil disarankan tiba sebelum 07:50 di Parkir Utama / Lapangan dekat Rektorat.',
                'priority' => 1,
            ],
            [
                'parking' => 'Parkir Anggrek',
                'building' => null,
                'vehicle_mode' => 'mobil',
                'arrive_before_time' => '09:00:00',
                'recommendation_text' => 'Jika Parkir Utama penuh, gunakan Parkir Anggrek yang mendukung kendaraan roda empat.',
                'priority' => 2,
            ],
        ];

        foreach ($rules as $rule) {
            $parkingAreaId = $parkingByName[$rule['parking']] ?? null;

            if ($parkingAreaId === null) {
                continue;
            }

            $buildingId = $rule['building'] !== null ? ($buildingByCode[$rule['building']] ?? null) : null;

            ParkingRule::query()->updateOrCreate(
                [
                    'parking_area_id' => $parkingAreaId,
                    'building_id' => $buildingId,
                    'vehicle_mode' => $rule['vehicle_mode'],
                    'arrive_before_time' => $rule['arrive_before_time'],
                ],
                [
                    'recommendation_text' => $rule['recommendation_text'],
                    'priority' => $rule['priority'],
                ]
            );
        }
    }
}
