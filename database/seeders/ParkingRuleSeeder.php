<?php

namespace Database\Seeders;

use App\Models\Building;
use App\Models\ParkingArea;
use App\Models\ParkingRule;
use Illuminate\Database\Seeder;

class ParkingRuleSeeder extends Seeder
{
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
                'recommendation_text' => 'Datang sebelum 07:30 untuk parkir di Sebelah FIK (tarif flat Rp2.000, ~2 menit jalan kaki ke FIK). Senin–Selasa paling cepat penuh.',
                'priority' => 1,
            ],
            [
                'parking' => 'Parkir Area Kantin',
                'building' => 'FEB',
                'vehicle_mode' => 'motor',
                'arrive_before_time' => '08:00:00',
                'recommendation_text' => 'Datang sebelum 08:00 untuk slot motor di Area Kantin dekat FEB & FISIP (tarif flat Rp2.000 seharian).',
                'priority' => 1,
            ],
            [
                'parking' => 'Parkir Area Kantin',
                'building' => 'FISIP',
                'vehicle_mode' => 'motor',
                'arrive_before_time' => '08:00:00',
                'recommendation_text' => 'Datang sebelum 08:00 untuk parkir di Area Kantin (3 menit jalan kaki ke FISIP, buka mulai 05:00 pagi).',
                'priority' => 1,
            ],
            [
                'parking' => 'Parkir APU',
                'building' => 'FH',
                'vehicle_mode' => 'motor',
                'arrive_before_time' => '08:15:00',
                'recommendation_text' => 'Parkir APU teduh berkanopi (aman saat hujan) dan akses keluar lebih cepat — ideal untuk gedung FH & FK sebelum 08:15.',
                'priority' => 1,
            ],
            [
                'parking' => 'Parkir APU',
                'building' => 'FK',
                'vehicle_mode' => 'motor',
                'arrive_before_time' => '08:15:00',
                'recommendation_text' => 'Datang sebelum 08:15 untuk parkir di Area APU berkanopi (3 menit jalan kaki ke FK, tarif flat Rp2.000).',
                'priority' => 1,
            ],
            [
                'parking' => 'Parkir Anggrek',
                'building' => null,
                'vehicle_mode' => 'motor',
                'arrive_before_time' => '09:30:00',
                'recommendation_text' => 'Jika parkiran dalam kampus penuh (terutama Senin–Selasa), langsung menuju Parkir Anggrek (kapasitas ~1.500, lapangan luas) agar tidak berputar mencari slot.',
                'priority' => 2,
            ],
            [
                'parking' => 'Parkir Utama / Lapangan',
                'building' => null,
                'vehicle_mode' => 'mobil',
                'arrive_before_time' => '08:00:00',
                'recommendation_text' => 'Pengguna mobil disarankan tiba sebelum 08:00 di Parkir Utama / Lapangan dekat Rektorat (tarif flat Rp5.000 seharian, buka 05:00–23:00).',
                'priority' => 1,
            ],
            [
                'parking' => 'Parkir Anggrek',
                'building' => null,
                'vehicle_mode' => 'mobil',
                'arrive_before_time' => '09:30:00',
                'recommendation_text' => 'Jika Parkir Utama penuh, petugas mengarahkan mobil ke Parkir Anggrek yang berkapasitas besar (~1.500) dan tanpa halangan.',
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
