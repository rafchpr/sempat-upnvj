<?php

namespace Tests\Feature;

use App\Models\OriginArea;
use App\Models\TravelProfile;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TravelProfileTest extends TestCase
{
    use RefreshDatabase;

    private function originArea(string $name = 'Cinere', string $slug = 'cinere', float $distanceKm = 3.50): OriginArea
    {
        return OriginArea::firstOrCreate(
            ['slug' => $slug],
            [
                'name' => $name,
                'distance_km' => $distanceKm,
            ]
        );
    }

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get(route('travel-profile.edit'))
            ->assertRedirect(route('login'));

        $this->put(route('travel-profile.update'), [])
            ->assertRedirect(route('login'));
    }

    public function test_edit_page_displays_origin_areas_when_user_has_no_profile(): void
    {
        $this->withoutVite();

        $user = User::factory()->create();
        $this->originArea('Cinere', 'cinere', 3.50);
        $this->originArea('Fatmawati', 'fatmawati', 4.20);

        $this->actingAs($user)
            ->get(route('travel-profile.edit'))
            ->assertOk()
            ->assertViewIs('profile.edit')
            ->assertViewHas('profile', null)
            ->assertViewHas('originAreas', fn ($areas) => $areas->count() === 2)
            ->assertSee('Cinere')
            ->assertSee('Fatmawati');
    }

    public function test_edit_page_displays_existing_travel_profile(): void
    {
        $this->withoutVite();

        $user = User::factory()->create();
        $origin = $this->originArea('Cilandak', 'cilandak', 5.00);
        $profile = TravelProfile::create([
            'user_id' => $user->id,
            'origin_area_id' => $origin->id,
            'vehicle_mode' => 'mobil',
            'buffer_minutes' => 25,
        ]);

        $this->actingAs($user)
            ->get(route('travel-profile.edit'))
            ->assertOk()
            ->assertViewIs('profile.edit')
            ->assertViewHas('profile', fn ($viewProfile) => $viewProfile !== null
                && $viewProfile->id === $profile->id
                && $viewProfile->origin_area_id === $origin->id
                && $viewProfile->vehicle_mode === 'mobil'
                && $viewProfile->buffer_minutes === 25)
            ->assertSee('Cilandak');
    }

    public function test_user_can_create_travel_profile(): void
    {
        $user = User::factory()->create();
        $origin = $this->originArea('Cinere', 'cinere', 3.50);

        $this->actingAs($user)
            ->put(route('travel-profile.update'), [
                'origin_area_id' => $origin->id,
                'vehicle_mode' => 'motor',
                'buffer_minutes' => 20,
            ])
            ->assertRedirect(route('travel-profile.edit'))
            ->assertSessionHas('status')
            ->assertSessionHasNoErrors();

        $this->assertDatabaseHas('travel_profiles', [
            'user_id' => $user->id,
            'origin_area_id' => $origin->id,
            'vehicle_mode' => 'motor',
            'buffer_minutes' => 20,
        ]);
    }

    public function test_user_can_update_existing_travel_profile_without_creating_duplicate(): void
    {
        $user = User::factory()->create();
        $cinere = $this->originArea('Cinere', 'cinere', 3.50);
        $fatmawati = $this->originArea('Fatmawati', 'fatmawati', 4.20);

        TravelProfile::create([
            'user_id' => $user->id,
            'origin_area_id' => $cinere->id,
            'vehicle_mode' => 'motor',
            'buffer_minutes' => 15,
        ]);

        $this->actingAs($user)
            ->put(route('travel-profile.update'), [
                'origin_area_id' => $fatmawati->id,
                'vehicle_mode' => 'mobil',
                'buffer_minutes' => 30,
            ])
            ->assertRedirect(route('travel-profile.edit'))
            ->assertSessionHas('status')
            ->assertSessionHasNoErrors();

        $this->assertDatabaseCount('travel_profiles', 1);
        $this->assertDatabaseHas('travel_profiles', [
            'user_id' => $user->id,
            'origin_area_id' => $fatmawati->id,
            'vehicle_mode' => 'mobil',
            'buffer_minutes' => 30,
        ]);
    }

    public function test_buffer_minutes_defaults_to_15_when_omitted(): void
    {
        $user = User::factory()->create();
        $origin = $this->originArea('Cinere', 'cinere', 3.50);

        $this->actingAs($user)
            ->put(route('travel-profile.update'), [
                'origin_area_id' => $origin->id,
                'vehicle_mode' => 'motor',
            ])
            ->assertRedirect(route('travel-profile.edit'))
            ->assertSessionHasNoErrors();

        $this->assertDatabaseHas('travel_profiles', [
            'user_id' => $user->id,
            'origin_area_id' => $origin->id,
            'vehicle_mode' => 'motor',
            'buffer_minutes' => 15,
        ]);
    }

    public function test_update_validates_required_and_invalid_fields(): void
    {
        $user = User::factory()->create();
        $origin = $this->originArea('Cinere', 'cinere', 3.50);

        $this->actingAs($user)
            ->put(route('travel-profile.update'), [])
            ->assertSessionHasErrors(['origin_area_id', 'vehicle_mode']);

        $this->actingAs($user)
            ->put(route('travel-profile.update'), [
                'origin_area_id' => 999999,
                'vehicle_mode' => 'sepeda',
                'buffer_minutes' => 4,
            ])
            ->assertSessionHasErrors(['origin_area_id', 'vehicle_mode', 'buffer_minutes']);

        $this->actingAs($user)
            ->put(route('travel-profile.update'), [
                'origin_area_id' => $origin->id,
                'vehicle_mode' => 'motor',
                'buffer_minutes' => 61,
            ])
            ->assertSessionHasErrors(['buffer_minutes']);
    }

    public function test_updating_profile_only_affects_authenticated_user(): void
    {
        $me = User::factory()->create();
        $other = User::factory()->create();
        $cinere = $this->originArea('Cinere', 'cinere', 3.50);
        $fatmawati = $this->originArea('Fatmawati', 'fatmawati', 4.20);

        TravelProfile::create([
            'user_id' => $other->id,
            'origin_area_id' => $cinere->id,
            'vehicle_mode' => 'motor',
            'buffer_minutes' => 15,
        ]);

        $this->actingAs($me)
            ->put(route('travel-profile.update'), [
                'origin_area_id' => $fatmawati->id,
                'vehicle_mode' => 'mobil',
                'buffer_minutes' => 45,
            ])
            ->assertRedirect(route('travel-profile.edit'));

        $this->assertDatabaseHas('travel_profiles', [
            'user_id' => $other->id,
            'origin_area_id' => $cinere->id,
            'vehicle_mode' => 'motor',
            'buffer_minutes' => 15,
        ]);

        $this->assertDatabaseHas('travel_profiles', [
            'user_id' => $me->id,
            'origin_area_id' => $fatmawati->id,
            'vehicle_mode' => 'mobil',
            'buffer_minutes' => 45,
        ]);
    }
}
