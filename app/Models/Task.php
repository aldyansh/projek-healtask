<?php

namespace App\Models;

use Database\Factories\TaskFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['user_id', 'rekomendasi_id', 'nama_tugas', 'deskripsi', 'deadline', 'waktu', 'estimasi_menit', 'prioritas', 'selesai', 'selesai_pada'])]
class Task extends Model
{
    /** @use HasFactory<TaskFactory> */
    use HasFactory;

    protected $table = 'tugas';

    public $timestamps = false;

    /**
     * Get the user who owns this task.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the physical activity recommendation associated with this task, if any.
     */
    public function recommendation(): BelongsTo
    {
        return $this->belongsTo(Recommendation::class, 'rekomendasi_id');
    }

    /**
     * Cast task fields to values suitable for scheduling and display.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'deadline' => 'date:Y-m-d',
            'estimasi_menit' => 'integer',
            'selesai' => 'boolean',
            'selesai_pada' => 'datetime',
        ];
    }
}
