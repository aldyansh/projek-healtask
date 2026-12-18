<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class ReminderNotificationTest extends TestCase
{
    use LazilyRefreshDatabase;

    /**
     * Verify authenticated pages embed the user's stand and water reminder configuration.
     */
    public function test_authenticated_layout_renders_reminder_configuration_and_bell(): void
    {
        $user = User::factory()->create([
            'pengingat_berdiri_aktif' => true,
            'interval_berdiri_menit' => 45,
            'pengingat_air_aktif' => true,
            'interval_air_menit' => 30,
        ]);

        $this->actingAs($user)
            ->get(route('beranda'))
            ->assertOk()
            ->assertSee('data-reminder-config=', false)
            ->assertSee('"standIntervalMinutes":45', false)
            ->assertSee('"waterIntervalMinutes":30', false)
            ->assertSee('data-reminder-bell-toggle', false)
            ->assertSee('data-reminder-toast-container', false);
    }

    /**
     * Verify a user can update stand and water reminder intervals and toggles.
     */
    public function test_user_can_update_stand_and_water_reminder_preferences(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->patch(route('kesehatan.pengingat'), [
                'pengingat_berdiri_aktif' => '0',
                'interval_berdiri_menit' => 90,
                'pengingat_air_aktif' => '1',
                'interval_air_menit' => 30,
            ])
            ->assertRedirect(route('kesehatan.index'));

        $this->assertDatabaseHas('pengguna', [
            'id' => $user->id,
            'pengingat_berdiri_aktif' => false,
            'interval_berdiri_menit' => 90,
            'pengingat_air_aktif' => true,
            'interval_air_menit' => 30,
        ]);
    }

    /**
     * Verify invalid reminder intervals are rejected with validation errors.
     */
    public function test_reminder_update_validates_interval_bounds(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->from(route('kesehatan.index'))
            ->patch(route('kesehatan.pengingat'), [
                'pengingat_berdiri_aktif' => '1',
                'interval_berdiri_menit' => 2,
                'pengingat_air_aktif' => '1',
                'interval_air_menit' => 500,
            ])
            ->assertSessionHasErrors(['interval_berdiri_menit', 'interval_air_menit']);
    }

    /**
     * Verify logging a glass of water persists in log_kesehatan for today.
     */
    public function test_user_can_increment_daily_water_intake_from_reminder_endpoint(): void
    {
        $user = User::factory()->create(['target_air' => 8]);

        $this->actingAs($user)
            ->postJson(route('kesehatan.air'), ['delta' => 1])
            ->assertOk()
            ->assertJson([
                'gelas_air' => 1,
                'target_air' => 8,
            ]);

        $this->assertDatabaseHas('log_kesehatan', [
            'user_id' => $user->id,
            'tanggal' => now()->toDateString(),
            'gelas_air' => 1,
        ]);
    }
}
