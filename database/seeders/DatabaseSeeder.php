<?php

namespace Database\Seeders;

use App\Models\Building;
use App\Models\ClassSchedule;
use App\Models\OriginArea;
use App\Models\TravelProfile;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            OriginAreaSeeder::class,
            BuildingSeeder::class,
            ParkingAreaSeeder::class,
            TrafficPatternSeeder::class,
            ParkingRuleSeeder::class,
        ]);

        $demoUser = User::query()->updateOrCreate(
            ['email' => 'mahasiswa@upnvj.ac.id'],
            [
                'name' => 'Mahasiswa Demo UPNVJ',
                'password' => 'password',
            ]
        );

        $cinere = OriginArea::query()->where('slug', 'cinere')->first();
        $fik = Building::query()->where('code', 'FIK')->first();
        $feb = Building::query()->where('code', 'FEB')->first();

        if ($cinere !== null) {
            TravelProfile::query()->updateOrCreate(
                ['user_id' => $demoUser->id],
                [
                    'origin_area_id' => $cinere->id,
                    'vehicle_mode' => 'motor',
                    'buffer_minutes' => 15,
                ]
            );
        }

        if ($fik !== null) {
            ClassSchedule::query()->updateOrCreate(
                [
                    'user_id' => $demoUser->id,
                    'schedule_date' => now()->next('Monday')->toDateString(),
                    'start_time' => '08:00:00',
                ],
                [
                    'building_id' => $fik->id,
                    'course_name' => 'Pemrograman Web',
                ]
            );
        }

        if ($feb !== null) {
            ClassSchedule::query()->updateOrCreate(
                [
                    'user_id' => $demoUser->id,
                    'schedule_date' => now()->next('Monday')->toDateString(),
                    'start_time' => '13:00:00',
                ],
                [
                    'building_id' => $feb->id,
                    'course_name' => 'Sistem Informasi Manajemen',
                ]
            );
        }
    }
}
