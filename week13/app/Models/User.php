<?php
/*
 * =========================================================================
 * IMPLEMENTASI WEEK 11 (SPRINT 09) - JWT AUTHENTICATION USER MODEL
 * // WEEK 11 - JWT Setup: Implementasi PHPOpenSourceSaver\JWTAuth\Contracts\JWTSubject
 * Menyediakan method getJWTIdentifier() dan getJWTCustomClaims() untuk token JWT.
 * =========================================================================
 */

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use PHPOpenSourceSaver\JWTAuth\Contracts\JWTSubject;

class User extends Authenticatable implements JWTSubject
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'role',
        'phone',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password'          => 'hashed',
        ];
    }

    /**
     * Mengambil identifier yang akan disimpan pada subject claim (sub) di dalam token JWT.
     *
     * @return mixed
     */
    public function getJWTIdentifier(): mixed
    {
        return $this->getKey();
    }

    /**
     * Mengembalikan array key-value custom claims yang ditambahkan ke payload JWT.
     *
     * @return array<string, mixed>
     */
    public function getJWTCustomClaims(): array
    {
        return [
            'role' => $this->role ?? 'pelanggan',
        ];
    }
}
