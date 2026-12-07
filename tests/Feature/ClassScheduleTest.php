<?php

namespace Tests\Feature;

use App\Models\Building;
use App\Models\ClassSchedule;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ClassScheduleTest extends TestCase
{
    use RefreshDatabase;

    private function building(): Building
    {
        return Building::firstOrCreate(
        ['code' => 'FIK'],
        ['name' => 'Fakultas Ilmu Komputer']
        );
    }

    private function schedule(User $user, string $course): ClassSchedule
    {
        return ClassSchedule::create([
            'user_id'       => $user->id,
            'building_id'   => $this->building()->id,
            'course_name'   => $course,
            'schedule_date' => '2026-12-01',
            'start_time'    => '08:00',
        ]);
    }

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get(route('schedules.index'))->assertRedirect(route('login'));
    }

    public function test_index_shows_only_own_schedules(): void
    {
        $this->withoutVite();
        $me = User::factory()->create();
        $other = User::factory()->create();
        $this->schedule($me, 'Milik Saya');
        $this->schedule($other, 'Milik Orang Lain');

        $this->actingAs($me)->get(route('schedules.index'))
            ->assertOk()
            ->assertSee('Milik Saya')
            ->assertDontSee('Milik Orang Lain');
    }

    public function test_user_can_store_a_schedule(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post(route('schedules.store'), [
            'schedule_date' => '2026-12-01',
            'start_time'    => '08:00',
            'building_id'   => $this->building()->id,
            'course_name'   => 'Basis Data',
        ])->assertRedirect(route('schedules.index'));

        $this->assertDatabaseHas('class_schedules', [
            'user_id'     => $user->id,
            'course_name' => 'Basis Data',
        ]);
    }

    public function test_course_name_is_optional(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post(route('schedules.store'), [
            'schedule_date' => '2026-12-01',
            'start_time'    => '08:00',
            'building_id'   => $this->building()->id,
        ])->assertSessionHasNoErrors();
    }

    public function test_store_validates_required_fields(): void
    {
        $this->actingAs(User::factory()->create())
            ->post(route('schedules.store'), [])
            ->assertSessionHasErrors(['schedule_date', 'start_time', 'building_id']);
    }

    public function test_owner_can_update_and_delete(): void
    {
        $user = User::factory()->create();
        $schedule = $this->schedule($user, 'Lama');

        $this->actingAs($user)->put(route('schedules.update', $schedule), [
            'schedule_date' => '2026-12-02',
            'start_time'    => '10:00',
            'building_id'   => $schedule->building_id,
            'course_name'   => 'Baru',
        ])->assertRedirect(route('schedules.index'));
        $this->assertDatabaseHas('class_schedules', ['id' => $schedule->id, 'course_name' => 'Baru']);

        $this->actingAs($user)->delete(route('schedules.destroy', $schedule))
            ->assertRedirect(route('schedules.index'));
        $this->assertDatabaseMissing('class_schedules', ['id' => $schedule->id]);
    }

    public function test_user_cannot_update_or_delete_others_schedule(): void
    {
        $me = User::factory()->create();
        $schedule = $this->schedule(User::factory()->create(), 'Orang Lain');

        $this->actingAs($me)->put(route('schedules.update', $schedule), [
            'schedule_date' => '2026-12-02',
            'start_time'    => '10:00',
            'building_id'   => $schedule->building_id,
        ])->assertForbidden();

        $this->actingAs($me)->delete(route('schedules.destroy', $schedule))->assertForbidden();
        $this->assertDatabaseHas('class_schedules', ['id' => $schedule->id]);
    }
}