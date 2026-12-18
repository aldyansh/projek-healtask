<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable([
    'nama',
    'email',
    'password',
    'target_air',
    'target_aktivitas',
    'pengingat_berdiri_aktif',
    'interval_berdiri_menit',
    'pengingat_air_aktif',
    'interval_air_menit',
])]
#[Hidden(['password'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected $table = 'pengguna';

    public $timestamps = false;

    /**
     * Get the tasks owned by this user.
     */
    public function tasks(): HasMany
    {
        return $this->hasMany(Task::class, 'user_id');
    }

    /**
     * Get the daily health logs owned by this user.
     */
    public function healthLogs(): HasMany
    {
        return $this->hasMany(HealthLog::class, 'user_id');
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'target_air' => 'integer',
            'target_aktivitas' => 'integer',
            'pengingat_berdiri_aktif' => 'boolean',
            'interval_berdiri_menit' => 'integer',
            'pengingat_air_aktif' => 'boolean',
            'interval_air_menit' => 'integer',
        ];
    }
}
