<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PageNavigationTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Verify each dashboard page renders for an authenticated database user.
     */
    public function test_dashboard_pages_render_for_an_authenticated_user(): void
    {
        $this->actingAs(User::factory()->create());

        $pages = [
            '/' => 'Ringkasan hari ini',
            '/tugas' => 'Rencanakan harimu',
            '/aktivitas' => 'Pilih aktivitas fisik ke kalender',
            '/kesehatan' => 'Rawat dirimu hari ini',
            '/profil' => 'Data diri dan target harian',
        ];

        foreach ($pages as $path => $heading) {
            $this->get($path)
                ->assertOk()
                ->assertSee($heading);
        }

        $this->get('/tugas')
            ->assertOk()
            ->assertSee('Kalender tugas')
            ->assertSee('Tugas pada tanggal');

        $this->get('/')
            ->assertOk()
            ->assertSee('Kalender tugas')
            ->assertSee('data-calendar-grid', false);
    }
}
