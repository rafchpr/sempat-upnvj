<?php

namespace Tests\Feature;

use App\Models\ParkingArea;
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
        $pageResponse->assertSee('"car_tariff_idr":15000', false);
        $pageResponse->assertSee('images\/parking\/fik.jpg', false);
        $pageResponse->assertSee('images\/parking\/anggrek.png', false);
        $pageResponse->assertSee('Matriks Perbandingan Jarak');

        $carJsonResponse = $this->actingAs($demoUser)->getJson(route('parking.data', ['vehicle' => 'mobil']));
        $carJsonResponse->assertOk();
        $carJsonResponse->assertJsonCount(2, 'data');
        $carJsonResponse->assertJsonFragment([
            'name' => 'Parkir Anggrek',
            'image_path' => 'images/parking/anggrek.png',
            'tariff_idr' => 4000,
            'car_tariff_idr' => 15000,
        ]);
        $carJsonResponse->assertJsonMissing(['name' => 'Parkir Sebelah FIK']);
    }

    public function test_all_seeded_parking_areas_reference_existing_image_files(): void
    {
        $areas = ParkingArea::query()->get();

        $this->assertCount(5, $areas);

        foreach ($areas as $area) {
            $this->assertNotNull($area->image_path);
            $this->assertFileExists(public_path($area->image_path));
            $this->assertSame(asset($area->image_path), $area->imageUrl());
        }
    }
}
