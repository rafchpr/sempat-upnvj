<?php

namespace Tests\Unit;

use App\Services\ParkingRecommendationService;
use Database\Seeders\BuildingSeeder;
use Database\Seeders\ParkingAreaSeeder;
use Database\Seeders\ParkingRuleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ParkingRecommendationServiceTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed([
            BuildingSeeder::class,
            ParkingAreaSeeder::class,
            ParkingRuleSeeder::class,
        ]);
    }

    public function test_recommends_closest_available_motor_parking_before_full_time(): void
    {
        $service = new ParkingRecommendationService;
        $result = $service->recommend(1, 'motor', '07:15');

        $this->assertNotNull($result['parking_area']);
        $this->assertSame('Parkir Sebelah FIK', $result['parking_area']->name);
        $this->assertFalse($result['is_likely_full']);
        $this->assertSame(2, $result['walking_minutes']);
    }

    public function test_does_not_recommend_motor_only_parking_for_cars(): void
    {
        $service = new ParkingRecommendationService;
        $result = $service->recommend(1, 'mobil', '07:15');

        $this->assertNotNull($result['parking_area']);
        $this->assertTrue($result['parking_area']->supports_car);
        $this->assertNotSame('Parkir Sebelah FIK', $result['parking_area']->name);
    }

    public function test_falls_back_when_closest_parking_is_already_full(): void
    {
        $service = new ParkingRecommendationService;
        $result = $service->recommend(1, 'motor', '07:35');

        $this->assertSame('Parkir Area Kantin', $result['parking_area']->name);
        $this->assertFalse($result['is_likely_full']);
    }
}