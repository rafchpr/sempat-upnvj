<?php

namespace Tests\Feature;

use App\Models\OriginArea;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TrafficPageTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_guest_is_redirected_to_login_from_traffic_page(): void
    {
        $this->get(route('traffic.index'))->assertRedirect(route('login'));
    }

    public function test_traffic_page_and_json_endpoint_return_patterns(): void
    {
        $demoUser = User::query()->where('email', 'mahasiswa@upnvj.ac.id')->firstOrFail();

        $pageResponse = $this->actingAs($demoUser)->get(route('traffic.index'));
        $pageResponse->assertOk();
        $pageResponse->assertSee('Grafik Tren Macet');
        $pageResponse->assertSee('trafficCanvas');
        $pageResponse->assertSee('Cinere');

        $origin = OriginArea::query()->where('slug', 'cinere')->firstOrFail();
        $jsonResponse = $this->actingAs($demoUser)->getJson(route('traffic.data', [
            'origin_area_id' => $origin->id,
            'vehicle_mode' => 'motor',
            'day_of_week' => 1,
        ]));

        $jsonResponse->assertOk();
        $jsonResponse->assertJsonCount(14, 'data');
    }
}
