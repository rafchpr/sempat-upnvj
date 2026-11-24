<?php

namespace Tests\Unit;

use App\Models\ClassSchedule;
use App\Models\TravelProfile;
use App\Models\User;
use App\Services\DepartureRecommendationService;
use Database\Seeders\BuildingSeeder;
use Database\Seeders\OriginAreaSeeder;
use Database\Seeders\ParkingAreaSeeder;
use Database\Seeders\ParkingRuleSeeder;
use Database\Seeders\TrafficPatternSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DepartureRecommendationServiceTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed([
            OriginAreaSeeder::class,
            BuildingSeeder::class,
            TrafficPatternSeeder::class,
            ParkingAreaSeeder::class,
            ParkingRuleSeeder::class,
        ]);
    }

    public function test_returns_missing_profile_when_user_has_no_travel_profile(): void
    {
        $user = User::factory()->create();
        $service = new DepartureRecommendationService;

        $result = $service->recommendForUser($user);

        $this->assertSame(['status' => 'missing_profile'], $result);
    }

    public function test_returns_no_schedule_when_user_has_no_upcoming_classes(): void
    {
        $user = User::factory()->create();
        TravelProfile::create([
            'user_id' => $user->id,
            'origin_area_id' => 1,
            'vehicle_mode' => 'motor',
            'buffer_minutes' => 15,
        ]);

        $service = new DepartureRecommendationService;
        $result = $service->recommendForUser($user, '2026-11-25');

        $this->assertSame(['status' => 'no_schedule'], $result);
    }

    public function test_calculates_morning_departure_recommendation_across_hour_boundary(): void
    {
        $user = User::factory()->create();
        TravelProfile::create([
            'user_id' => $user->id,
            'origin_area_id' => 1,
            'vehicle_mode' => 'motor',
            'buffer_minutes' => 15,
        ]);

        // Monday morning 08:00 class at FIK (building_id = 1)
        ClassSchedule::create([
            'user_id' => $user->id,
            'building_id' => 1,
            'course_name' => 'Pemrograman Web',
            'schedule_date' => '2026-11-23',
            'start_time' => '08:00:00',
        ]);

        $service = new DepartureRecommendationService;
        $result = $service->recommendForUser($user, '2026-11-23');

        $this->assertSame('ready', $result['status']);
        $this->assertSame('08:00', $result['class_start_time']);
        $this->assertSame(15, $result['buffer_minutes']);
        $this->assertArrayHasKey('recommended_departure_time', $result);
        $this->assertArrayHasKey('parking_advice', $result);
        $this->assertNotNull($result['parking_advice']['parking_area']);
    }
}