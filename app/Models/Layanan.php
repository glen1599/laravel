<?php
// Model jenis layanan laundry (Cuci Kering, Cuci Setrika, dll.)

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Layanan extends Model
{
    protected $table = 'layanan';

    protected $fillable = ['nama', 'harga_per_kg'];

    protected function casts(): array
    {
        return ['harga_per_kg' => 'integer'];
    }

    public function pesanan(): HasMany
    {
        return $this->hasMany(Pesanan::class, 'layanan_id');
    }

    // Harga total dibulatkan ke rupiah terdekat
    public function hitungHarga(float $beratKg): int
    {
        return (int) round($beratKg * $this->harga_per_kg);
    }
}
