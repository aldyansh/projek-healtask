<?php

namespace Tests\Feature;

use App\Models\Task;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class TaskManagementTest extends TestCase
{
    use LazilyRefreshDatabase;

    /**
     * Persist a task for the signed-in user and show it on the schedule.
     */
    public function test_user_can_create_a_database_backed_task(): void
    {
        $user = User::factory()->create();
        $deadline = now()->toDateString();

        $this->actingAs($user)
            ->post(route('tugas.store'), [
                'nama_tugas' => 'Menyelesaikan laporan',
                'deskripsi' => 'Susun kesimpulan tugas akhir.',
                'deadline' => $deadline,
                'waktu' => '09:30',
                'estimasi_menit' => 90,
                'prioritas' => 'Tinggi',
            ])
            ->assertRedirect(route('tugas.index'));

        $this->assertDatabaseHas('tugas', [
            'user_id' => $user->id,
            'nama_tugas' => 'Menyelesaikan laporan',
            'deadline' => $deadline,
            'waktu' => '09:30',
            'estimasi_menit' => 90,
        ]);

        $this->get(route('beranda'))
            ->assertOk()
            ->assertSee('Menyelesaikan laporan')
            ->assertSee('data-calendar-task-row', false);
    }

    /**
     * Update an owned task using the task-page edit flow.
     */
    public function test_user_can_edit_an_owned_task(): void
    {
        $user = User::factory()->create();
        $task = Task::factory()->for($user)->create([
            'nama_tugas' => 'Tugas lama',
        ]);

        $this->actingAs($user)
            ->put(route('tugas.update', $task), [
                'nama_tugas' => 'Tugas diperbarui',
                'deskripsi' => 'Deskripsi baru',
                'deadline' => now()->addDay()->toDateString(),
                'waktu' => '13:00',
                'estimasi_menit' => 45,
                'prioritas' => 'Sedang',
            ])
            ->assertRedirect(route('tugas.index'));

        $this->assertDatabaseHas('tugas', [
            'id' => $task->id,
            'user_id' => $user->id,
            'nama_tugas' => 'Tugas diperbarui',
            'estimasi_menit' => 45,
        ]);
    }

    /**
     * Hide another user's task from editing and leave it unchanged.
     */
    public function test_user_cannot_edit_another_users_task(): void
    {
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();
        $task = Task::factory()->for($otherUser)->create([
            'nama_tugas' => 'Data pribadi',
        ]);

        $this->actingAs($owner)
            ->put(route('tugas.update', $task), [
                'nama_tugas' => 'Diubah tanpa izin',
                'deadline' => now()->toDateString(),
                'estimasi_menit' => 30,
                'prioritas' => 'Rendah',
            ])
            ->assertNotFound();

        $this->assertDatabaseHas('tugas', [
            'id' => $task->id,
            'user_id' => $otherUser->id,
            'nama_tugas' => 'Data pribadi',
        ]);
    }

    /**
     * Reject invalid task fields without writing a partial record.
     */
    public function test_task_creation_validates_required_fields_and_estimate(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->from(route('tugas.index'))
            ->post(route('tugas.store'), [
                'nama_tugas' => '',
                'deadline' => 'invalid-date',
                'estimasi_menit' => 0,
                'prioritas' => 'Urgent',
            ])
            ->assertSessionHasErrors(['nama_tugas', 'deadline', 'estimasi_menit', 'prioritas']);

        $this->assertDatabaseCount('tugas', 0);
    }

    /**
     * Persist completion changes and allow an owner to remove their task.
     */
    public function test_user_can_complete_and_delete_a_task(): void
    {
        $user = User::factory()->create();
        $task = Task::factory()->for($user)->create();

        $this->actingAs($user)
            ->patch(route('tugas.status', $task), ['selesai' => '1'])
            ->assertRedirect();

        $this->assertDatabaseHas('tugas', [
            'id' => $task->id,
            'selesai' => true,
        ]);
        $this->assertDatabaseMissing('tugas', [
            'id' => $task->id,
            'selesai_pada' => null,
        ]);

        $this->delete(route('tugas.destroy', $task))
            ->assertRedirect(route('tugas.index'));

        $this->assertDatabaseMissing('tugas', ['id' => $task->id]);
    }
}
