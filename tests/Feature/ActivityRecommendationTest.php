<?php

namespace Tests\Feature;

use App\Models\Recommendation;
use App\Models\User;
use Database\Seeders\RecommendationSeeder;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class ActivityRecommendationTest extends TestCase
{
    use LazilyRefreshDatabase;

    /**
     * Verify the physical activity recommendations page lists seeded activity items.
     */
    public function test_authenticated_user_can_view_physical_activity_recommendations(): void
    {
        $this->seed(RecommendationSeeder::class);
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('aktivitas.index'))
            ->assertOk()
            ->assertSee('Pilih aktivitas fisik ke kalender')
            ->assertSee('Peregangan Leher & Bahu')
            ->assertSee('Jalan Cepat Santai')
            ->assertSee('data-calendar-grid', false);
    }

    /**
     * Verify a single selected physical activity can be scheduled onto the calendar.
     */
    public function test_user_can_add_a_selected_activity_to_the_calendar(): void
    {
        $user = User::factory()->create();
        $activity = Recommendation::factory()->create([
            'judul' => 'Joging Ringan',
            'deskripsi' => 'Lari santai selama 20 menit.',
            'jenis' => 'aktivitas',
            'durasi_menit' => 20,
            'ikon' => '🏃',
        ]);
        $date = now()->addDay()->toDateString();

        $this->actingAs($user)
            ->post(route('aktivitas.kalender'), [
                'rekomendasi_ids' => [$activity->id],
                'deadline' => $date,
                'waktu' => '07:00',
                'estimasi_menit' => 25,
                'prioritas' => 'Tinggi',
            ])
            ->assertRedirect(route('aktivitas.index'));

        $this->assertDatabaseHas('tugas', [
            'user_id' => $user->id,
            'rekomendasi_id' => $activity->id,
            'nama_tugas' => 'Joging Ringan',
            'deadline' => $date,
            'waktu' => '07:00',
            'estimasi_menit' => 25,
            'prioritas' => 'Tinggi',
        ]);

        $this->get(route('beranda'))
            ->assertOk()
            ->assertSee('Joging Ringan')
            ->assertSee('data-is-activity="true"', false);
    }

    /**
     * Verify multiple selected physical activities can be added to the calendar at once.
     */
    public function test_user_can_add_multiple_selected_activities_to_the_calendar(): void
    {
        $user = User::factory()->create();
        $first = Recommendation::factory()->create([
            'judul' => 'Peregangan Bahu',
            'jenis' => 'aktivitas',
            'durasi_menit' => 10,
        ]);
        $second = Recommendation::factory()->create([
            'judul' => 'Bersepeda Santai',
            'jenis' => 'aktivitas',
            'durasi_menit' => 30,
        ]);
        $date = now()->toDateString();

        $this->actingAs($user)
            ->post(route('aktivitas.kalender'), [
                'rekomendasi_ids' => [$first->id, $second->id],
                'deadline' => $date,
                'waktu' => '17:30',
            ])
            ->assertRedirect(route('aktivitas.index'));

        $this->assertDatabaseHas('tugas', [
            'user_id' => $user->id,
            'rekomendasi_id' => $first->id,
            'nama_tugas' => 'Peregangan Bahu',
            'estimasi_menit' => 10,
        ]);
        $this->assertDatabaseHas('tugas', [
            'user_id' => $user->id,
            'rekomendasi_id' => $second->id,
            'nama_tugas' => 'Bersepeda Santai',
            'estimasi_menit' => 30,
        ]);
    }

    /**
     * Verify non-activity recommendations or empty selections cannot be scheduled.
     */
    public function test_scheduling_requires_valid_physical_activity_recommendations(): void
    {
        $user = User::factory()->create();
        $waterRecommendation = Recommendation::factory()->create([
            'judul' => 'Minum Air',
            'jenis' => 'air',
            'durasi_menit' => 0,
        ]);

        $this->actingAs($user)
            ->from(route('aktivitas.index'))
            ->post(route('aktivitas.kalender'), [
                'rekomendasi_ids' => [$waterRecommendation->id],
                'deadline' => now()->toDateString(),
            ])
            ->assertSessionHasErrors(['rekomendasi_ids']);

        $this->assertDatabaseCount('tugas', 0);
    }
}
