<?php

namespace Tests\Feature;

use App\Models\Building;
use App\Models\ClassSchedule;
use App\Models\OriginArea;
use App\Models\TravelProfile;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardPageTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_guest_is_redirected_to_login_from_dashboard(): void
    {
        $this->get(route('dashboard'))->assertRedirect(route('login'));
    }

    public function test_dashboard_prompts_user_without_travel_profile(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get(route('dashboard'));

        $response->assertOk();
        $response->assertSee('Atur Profil Perjalananmu Terlebih Dahulu');
    }

    public function test_dashboard_prompts_user_with_profile_but_no_schedule(): void
    {
        $user = User::factory()->create();
        $origin = OriginArea::query()->first();

        TravelProfile::create([
            'user_id' => $user->id,
            'origin_area_id' => $origin->id,
            'vehicle_mode' => 'motor',
            'buffer_minutes' => 15,
        ]);

        $response = $this->actingAs($user)->get(route('dashboard'));

        $response->assertOk();
        $response->assertSee('Tambahkan Jadwal Kuliah untuk Melihat Rekomendasi');
    }

    public function test_dashboard_renders_departure_and_parking_recommendation_cards(): void
    {
        $demoUser = User::query()->where('email', 'mahasiswa@upnvj.ac.id')->firstOrFail();

        $response = $this->actingAs($demoUser)->get(route('dashboard'));

        $response->assertOk();
        $response->assertSee('Jam Berangkat Ideal');
        $response->assertSee('Saran Parkir Utama');
        $response->assertSee('Parkir Area Kantin');
        $response->assertSee('images/parking/kantin.jpg');
        $response->assertSee('Parkir Sebelah FIK');
        $response->assertSee('images/parking/fik.jpg');
        $response->assertSee('Pemrograman Web');
        $response->assertSee('Opsi Parkir Alternatif');
    }

    public function test_dashboard_accepts_date_query_parameter(): void
    {
        $user = User::factory()->create();
        $origin = OriginArea::query()->where('slug', 'fatmawati')->firstOrFail();
        $feb = Building::query()->where('code', 'FEB')->firstOrFail();

        TravelProfile::create([
            'user_id' => $user->id,
            'origin_area_id' => $origin->id,
            'vehicle_mode' => 'mobil',
            'buffer_minutes' => 20,
        ]);

        ClassSchedule::create([
            'user_id' => $user->id,
            'building_id' => $feb->id,
            'course_name' => 'Ekonomi Mikro',
            'schedule_date' => '2026-12-10',
            'start_time' => '09:00:00',
        ]);

        $response = $this->actingAs($user)->get(route('dashboard', ['date' => '2026-12-10']));

        $response->assertOk();
        $response->assertSee('Ekonomi Mikro');
        $response->assertSee('09:00 WIB');
        $response->assertSee('Fatmawati');
    }
}
