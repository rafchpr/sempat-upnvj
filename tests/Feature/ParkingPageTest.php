<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ParkingPageTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_guest_is_redirected_to_login_from_parking_page(): void
    {
        $this->get(route('parking.index'))->assertRedirect(route('login'));
    }

    public function test_parking_page_and_json_endpoint_return_catalog_and_filter_vehicles(): void
    {
        $demoUser = User::query()->where('email', 'mahasiswa@upnvj.ac.id')->firstOrFail();

        $pageResponse = $this->actingAs($demoUser)->get(route('parking.index'));
        $pageResponse->assertOk();
        $pageResponse->assertSee('Info Area Parkir');
        $pageResponse->assertSee('Parkir Sebelah FIK');
        $pageResponse->assertSee('Parkir Anggrek');
        $pageResponse->assertSee('Matriks Perbandingan Jarak');

        $carJsonResponse = $this->actingAs($demoUser)->getJson(route('parking.data', ['vehicle' => 'mobil']));
        $carJsonResponse->assertOk();
        $carJsonResponse->assertJsonCount(3, 'data');
        $carJsonResponse->assertJsonMissing(['name' => 'Parkir Sebelah FIK']);
    }
}
