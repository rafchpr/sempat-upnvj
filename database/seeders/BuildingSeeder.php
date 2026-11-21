<?php

namespace Database\Seeders;

use App\Models\Building;
use Illuminate\Database\Seeder;

class BuildingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $buildings = [
            ['code' => 'FIK', 'name' => 'Fakultas Ilmu Komputer (Gedung Ki Hajar Dewantara)', 'campus_zone' => 'Pondok Labu'],
            ['code' => 'FEB', 'name' => 'Fakultas Ekonomi dan Bisnis (Gedung Soepomo)', 'campus_zone' => 'Pondok Labu'],
            ['code' => 'FH', 'name' => 'Fakultas Hukum (Gedung Yos Sudarso)', 'campus_zone' => 'Pondok Labu'],
            ['code' => 'FISIP', 'name' => 'Fakultas Ilmu Sosial dan Ilmu Politik (Gedung Mohammad Yamin)', 'campus_zone' => 'Pondok Labu'],
            ['code' => 'FK', 'name' => 'Fakultas Kedokteran (Gedung Wahidin Sudirohusodo)', 'campus_zone' => 'Pondok Labu'],
            ['code' => 'REKTORAT', 'name' => 'Gedung Rektorat (Jenderal Sudirman)', 'campus_zone' => 'Pondok Labu'],
        ];

        foreach ($buildings as $building) {
            Building::query()->updateOrCreate(
                ['code' => $building['code']],
                $building
            );
        }
    }
}
