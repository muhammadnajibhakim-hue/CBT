<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password', 'role'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * Artikel yang ditulis oleh user.
     *
     * @return HasMany<Artikel, $this>
     */
    public function artikel(): HasMany
    {
        return $this->hasMany(Artikel::class, 'user_id');
    }

    /**
     * Log aktivitas admin yang dilakukan oleh user.
     *
     * @return HasMany<AktivitasLog, $this>
     */
    public function aktivitasLogs(): HasMany
    {
        return $this->hasMany(AktivitasLog::class, 'user_id');
    }

    /**
     * Menentukan apakah user memiliki peran administrator.
     */
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }
}
