<?php
// Model akun pengguna dengan peran petugas atau pelanggan

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password', 'peran', 'no_hp'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    public const PERAN_PETUGAS = 'petugas';
    public const PERAN_PELANGGAN = 'pelanggan';

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function pesanan(): HasMany
    {
        return $this->hasMany(Pesanan::class, 'user_id');
    }

    public function isPetugas(): bool
    {
        return $this->peran === self::PERAN_PETUGAS;
    }

    public function isPelanggan(): bool
    {
        return $this->peran === self::PERAN_PELANGGAN;
    }

    public function labelPeran(): string
    {
        return $this->isPetugas() ? 'Petugas Laundry' : 'Pelanggan: ' . $this->name;
    }
}
