<?php

namespace Database\Seeders;

use App\Models\Building;
use App\Models\BuildingParkingDistance;
use App\Models\ParkingArea;
use Illuminate\Database\Seeder;

class ParkingAreaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $parkingAreas = [
            [
                'name' => 'Parkir Sebelah FIK',
                'location_desc' => 'Samping Gedung FIK, dekat pintu akses sisi barat kampus Pondok Labu',
                'image_path' => 'images/parking/fik.jpg',
                'tariff_idr' => 2000,
                'car_tariff_idr' => null,
                'open_time' => '06:00:00',
                'close_time' => '21:00:00',
                'typical_full_time' => '07:30:00',
                'supports_motor' => true,
                'supports_car' => false,
                'capacity_estimate' => 120,
                'distances' => [
                    'FIK' => [2, 90],
                    'FEB' => [4, 220],
                    'FH' => [5, 290],
                    'FISIP' => [5, 310],
                    'FK' => [6, 380],
                    'REKTORAT' => [4, 240],
                ],
            ],
            [
                'name' => 'Parkir Area Kantin',
                'location_desc' => 'Area belakang kantin mahasiswa UPNVJ Pondok Labu',
                'image_path' => 'images/parking/kantin.jpg',
                'tariff_idr' => 2000,
                'car_tariff_idr' => null,
                'open_time' => '06:00:00',
                'close_time' => '20:30:00',
                'typical_full_time' => '07:45:00',
                'supports_motor' => true,
                'supports_car' => false,
                'capacity_estimate' => 150,
                'distances' => [
                    'FIK' => [3, 180],
                    'FEB' => [3, 160],
                    'FH' => [4, 230],
                    'FISIP' => [3, 190],
                    'FK' => [5, 320],
                    'REKTORAT' => [4, 250],
                ],
            ],
            [
                'name' => 'Parkir APU',
                'location_desc' => 'Area parkir gedung APU',
                'image_path' => 'images/parking/apu.png',
                'tariff_idr' => 2000,
                'car_tariff_idr' => null,
                'open_time' => '06:00:00',
                'close_time' => '21:30:00',
                'typical_full_time' => '08:00:00',
                'supports_motor' => true,
                'supports_car' => false,
                'capacity_estimate' => 200,
                'distances' => [
                    'FIK' => [5, 320],
                    'FEB' => [4, 240],
                    'FH' => [3, 180],
                    'FISIP' => [4, 250],
                    'FK' => [3, 170],
                    'REKTORAT' => [2, 110],
                ],
            ],
            [
                'name' => 'Parkir Anggrek',
                'location_desc' => 'Parkiran luar sisi Jalan Anggrek (alternatif saat parkiran dalam penuh)',
                'image_path' => 'images/parking/anggrek.png',
                'tariff_idr' => 4000,
                'car_tariff_idr' => 15000,
                'open_time' => '06:00:00',
                'close_time' => '22:00:00',
                'typical_full_time' => '09:00:00',
                'supports_motor' => true,
                'supports_car' => true,
                'capacity_estimate' => 260,
                'distances' => [
                    'FIK' => [7, 450],
                    'FEB' => [6, 390],
                    'FH' => [5, 340],
                    'FISIP' => [6, 400],
                    'FK' => [5, 310],
                    'REKTORAT' => [6, 380],
                ],
            ],
            [
                'name' => 'Parkir Utama / Lapangan',
                'location_desc' => 'Area parkir kendaraan roda empat & motor dekat gedung Rektorat',
                'image_path' => 'images/parking/utama.png',
                'tariff_idr' => 5000,
                'car_tariff_idr' => null,
                'open_time' => '06:00:00',
                'close_time' => '21:00:00',
                'typical_full_time' => '07:50:00',
                'supports_motor' => false,
                'supports_car' => true,
                'capacity_estimate' => 110,
                'distances' => [
                    'FIK' => [4, 260],
                    'FEB' => [3, 180],
                    'FH' => [3, 190],
                    'FISIP' => [3, 200],
                    'FK' => [4, 240],
                    'REKTORAT' => [1, 60],
                ],
            ],
        ];

        $buildingsByCode = Building::query()->pluck('id', 'code');

        foreach ($parkingAreas as $data) {
            $distances = $data['distances'];
            unset($data['distances']);

            $parkingArea = ParkingArea::query()->updateOrCreate(
                ['name' => $data['name']],
                $data
            );

            foreach ($distances as $buildingCode => [$walkingMinutes, $distanceMeters]) {
                $buildingId = $buildingsByCode[$buildingCode] ?? null;

                if ($buildingId === null) {
                    continue;
                }

                BuildingParkingDistance::query()->updateOrCreate(
                    [
                        'parking_area_id' => $parkingArea->id,
                        'building_id' => $buildingId,
                    ],
                    [
                        'walking_minutes' => $walkingMinutes,
                        'distance_meters' => $distanceMeters,
                    ]
                );
            }
        }
    }
}
