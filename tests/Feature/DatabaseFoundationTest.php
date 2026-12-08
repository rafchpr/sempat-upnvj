<?php

namespace Tests\Feature;

use App\Models\Building;
use App\Models\BuildingParkingDistance;
use App\Models\ClassSchedule;
use App\Models\OriginArea;
use App\Models\ParkingArea;
use App\Models\ParkingRule;
use App\Models\TrafficPattern;
use App\Models\TravelProfile;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DatabaseFoundationTest extends TestCase
{
    use RefreshDatabase;

    public function test_database_seeder_populates_all_sempat_tables_and_relationships(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->assertSame(8, OriginArea::query()->count());
        $this->assertSame(6, Building::query()->count());
        $this->assertSame(5, ParkingArea::query()->count());
        $this->assertSame(30, BuildingParkingDistance::query()->count());
        $this->assertSame(8 * 2 * 6 * 14, TrafficPattern::query()->count());
        $this->assertSame(8, ParkingRule::query()->count());
        $this->assertSame(7, TravelProfile::query()->count());
        $this->assertSame(54, ClassSchedule::query()->count());

        $user = User::query()->where('email', 'mahasiswa@upnvj.ac.id')->first();
        $this->assertNotNull($user);
        $this->assertInstanceOf(TravelProfile::class, $user->travelProfile);
        $this->assertSame('cinere', $user->travelProfile->originArea->slug);
        $this->assertSame('motor', $user->travelProfile->vehicle_mode);
        $this->assertSame(15, $user->travelProfile->buffer_minutes);

        $this->assertSame(30, $user->classSchedules()->count());
        $firstSchedule = $user->classSchedules()
            ->orderBy('schedule_date')
            ->orderBy('start_time')
            ->first();
        $this->assertInstanceOf(ClassSchedule::class, $firstSchedule);
        $this->assertSame('FIK', $firstSchedule->building->code);

        $fikParking = ParkingArea::query()->where('name', 'Parkir Sebelah FIK')->first();
        $this->assertNotNull($fikParking);
        $this->assertTrue($fikParking->supports_motor);
        $this->assertFalse($fikParking->supports_car);
        $this->assertSame(6, $fikParking->buildingDistances()->count());
        $this->assertGreaterThanOrEqual(1, $fikParking->parkingRules()->count());
    }

    public function test_database_seeder_is_idempotent_when_run_twice(): void
    {
        $this->seed(DatabaseSeeder::class);
        $this->seed(DatabaseSeeder::class);

        $this->assertSame(8, OriginArea::query()->count());
        $this->assertSame(6, Building::query()->count());
        $this->assertSame(5, ParkingArea::query()->count());
        $this->assertSame(30, BuildingParkingDistance::query()->count());
        $this->assertSame(8 * 2 * 6 * 14, TrafficPattern::query()->count());
        $this->assertSame(8, ParkingRule::query()->count());
        $this->assertSame(7, TravelProfile::query()->count());
        $this->assertSame(54, ClassSchedule::query()->count());
        $this->assertSame(1, User::query()->where('email', 'mahasiswa@upnvj.ac.id')->count());
    }
}
