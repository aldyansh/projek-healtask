<?php

namespace App\Models;

use Database\Factories\RecommendationFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['judul', 'deskripsi', 'jenis', 'durasi_menit', 'ikon'])]
class Recommendation extends Model
{
    /** @use HasFactory<RecommendationFactory> */
    use HasFactory;

    protected $table = 'rekomendasi';

    public $timestamps = false;

    /**
     * Get the scheduled tasks linked to this recommendation.
     */
    public function tasks(): HasMany
    {
        return $this->hasMany(Task::class, 'rekomendasi_id');
    }

    /**
     * Cast recommendation fields to strongly typed values.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'durasi_menit' => 'integer',
        ];
    }
}
