<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['user_id', 'tanggal', 'gelas_air', 'menit_aktivitas'])]
class HealthLog extends Model
{
    protected $table = 'log_kesehatan';

    public $timestamps = false;

    /**
     * Get the user who owns this daily health log.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Cast health log fields to date and integer values.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'tanggal' => 'date:Y-m-d',
            'gelas_air' => 'integer',
            'menit_aktivitas' => 'integer',
        ];
    }
}
