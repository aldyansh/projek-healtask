<?php

namespace Database\Factories;

use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Task>
 */
class TaskFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'nama_tugas' => fake()->sentence(4),
            'deskripsi' => fake()->optional()->sentence(),
            'deadline' => fake()->dateTimeBetween('today', '+14 days')->format('Y-m-d'),
            'waktu' => fake()->time('H:i'),
            'estimasi_menit' => fake()->numberBetween(15, 180),
            'prioritas' => fake()->randomElement(['Tinggi', 'Sedang', 'Rendah']),
            'selesai' => false,
            'selesai_pada' => null,
        ];
    }
}
