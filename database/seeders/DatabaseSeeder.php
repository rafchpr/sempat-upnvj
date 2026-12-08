<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $this->call([
            OriginAreaSeeder::class,
            BuildingSeeder::class,
            ParkingAreaSeeder::class,
            TrafficPatternSeeder::class,
            ParkingRuleSeeder::class,
            ClassScheduleSeeder::class,
        ]);
    }
}
