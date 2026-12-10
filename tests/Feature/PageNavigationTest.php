<?php

namespace Tests\Feature;

use Tests\TestCase;

class PageNavigationTest extends TestCase
{
    /**
     * Verify each demo page renders without loading database records.
     */
    public function test_dashboard_pages_render_without_database_records(): void
    {
        $pages = [
            '/' => 'Ringkasan hari ini',
            '/tugas' => 'Rencanakan harimu',
            '/kesehatan' => 'Rawat dirimu hari ini',
            '/profil' => 'Data diri dan target harian',
        ];

        foreach ($pages as $path => $heading) {
            $this->get($path)
                ->assertOk()
                ->assertSee($heading);
        }
    }
}
