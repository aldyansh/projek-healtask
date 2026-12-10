<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class DatabaseSchemaTest extends TestCase
{
    use LazilyRefreshDatabase;

    /**
     * Verify the reference tables are created by the initial migrations.
     */
    public function test_initial_migrations_create_all_healtask_tables(): void
    {
        $this->assertTrue(Schema::hasTable('pengguna'));
        $this->assertTrue(Schema::hasTable('tugas'));
        $this->assertTrue(Schema::hasTable('rekomendasi'));
        $this->assertTrue(Schema::hasTable('log_kesehatan'));
        $this->assertTrue(Schema::hasTable('riwayat_aktivitas'));
    }

    /**
     * Verify deleting a user cascades to their task records.
     */
    public function test_tasks_are_deleted_when_their_owner_is_deleted(): void
    {
        $userId = DB::table('pengguna')->insertGetId([
            'nama' => 'Test User',
            'email' => 'test@example.com',
            'password' => 'hashed-password',
        ]);

        $taskId = DB::table('tugas')->insertGetId([
            'user_id' => $userId,
            'nama_tugas' => 'Test task',
            'deadline' => '2026-12-11',
        ]);

        $this->assertDatabaseHas('tugas', ['id' => $taskId]);

        DB::table('pengguna')->where('id', $userId)->delete();

        $this->assertDatabaseMissing('tugas', ['id' => $taskId]);
    }
}
