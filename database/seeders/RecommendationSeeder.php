<?php

namespace Database\Seeders;

use App\Models\Recommendation;
use Illuminate\Database\Seeder;

class RecommendationSeeder extends Seeder
{
    /**
     * Seed default physical activity recommendations for the catalog page.
     */
    public function run(): void
    {
        foreach ($this->physicalActivities() as $activity) {
            Recommendation::query()->updateOrCreate(
                [
                    'judul' => $activity['judul'],
                    'jenis' => 'aktivitas',
                ],
                $activity
            );
        }
    }

    /**
     * Return the curated physical activity recommendations.
     *
     * @return array<int, array{judul: string, deskripsi: string, jenis: string, durasi_menit: int, ikon: string}>
     */
    public function physicalActivities(): array
    {
        return [
            [
                'judul' => 'Peregangan Leher & Bahu',
                'deskripsi' => 'Putar bahu perlahan dan regangkan leher ke kiri serta kanan untuk melepas ketegangan setelah duduk lama.',
                'jenis' => 'aktivitas',
                'durasi_menit' => 10,
                'ikon' => '🧘',
            ],
            [
                'judul' => 'Jalan Cepat Santai',
                'deskripsi' => 'Berjalan dengan tempo sedang di sekitar rumah, halaman, atau koridor untuk melancarkan sirkulasi darah.',
                'jenis' => 'aktivitas',
                'durasi_menit' => 20,
                'ikon' => '🚶',
            ],
            [
                'judul' => 'Peregangan Punggung & Pinggang',
                'deskripsi' => 'Lakukan peregangan punggung dan putaran torso ringan agar postur tetap tegak dan tidak pegal.',
                'jenis' => 'aktivitas',
                'durasi_menit' => 10,
                'ikon' => '🤸',
            ],
            [
                'judul' => 'Senam Kardio Ringan',
                'deskripsi' => 'Kombinasi gerakan marching in place, step touch, dan jumping jacks ringan untuk mengembalikan energi.',
                'jenis' => 'aktivitas',
                'durasi_menit' => 15,
                'ikon' => '🏃',
            ],
            [
                'judul' => 'Yoga Mobilitas Tubuh',
                'deskripsi' => 'Rangkaian pose yoga ringan yang fokus pada pernapasan dalam serta kelenturan sendi bahu dan pinggul.',
                'jenis' => 'aktivitas',
                'durasi_menit' => 25,
                'ikon' => '🪷',
            ],
            [
                'judul' => 'Naik Turun Tangga',
                'deskripsi' => 'Aktivitas kardio praktis selama beberapa menit untuk melatih otot kaki dan menjaga kebugaran jantung.',
                'jenis' => 'aktivitas',
                'durasi_menit' => 10,
                'ikon' => '🪜',
            ],
            [
                'judul' => 'Latihan Kekuatan Tanpa Alat',
                'deskripsi' => 'Gabungan squat, wall push-up, dan plank singkat untuk menjaga kekuatan otot inti dan tubuh bagian atas.',
                'jenis' => 'aktivitas',
                'durasi_menit' => 20,
                'ikon' => '💪',
            ],
            [
                'judul' => 'Bersepeda Santai',
                'deskripsi' => 'Bersepeda di luar ruangan atau sepeda statis dengan intensitas ringan hingga sedang.',
                'jenis' => 'aktivitas',
                'durasi_menit' => 30,
                'ikon' => '🚴',
            ],
            [
                'judul' => 'Relaksasi Tangan & Pergelangan',
                'deskripsi' => 'Regangkan jari dan pergelangan tangan setelah mengetik lama agar terhindar dari rasa kaku.',
                'jenis' => 'aktivitas',
                'durasi_menit' => 5,
                'ikon' => '🙆',
            ],
            [
                'judul' => 'Jalan Santai Sore',
                'deskripsi' => 'Aktivitas pendinginan ringan di sore hari untuk menurunkan stres setelah menyelesaikan jadwal harian.',
                'jenis' => 'aktivitas',
                'durasi_menit' => 15,
                'ikon' => '🌿',
            ],
        ];
    }
}
