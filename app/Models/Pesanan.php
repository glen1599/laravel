<?php
// Model pesanan laundry beserta aturan perubahan status

namespace App\Models;

use App\Exceptions\PerubahanStatusDitolak;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\DB;

class Pesanan extends Model
{
    public const DITERIMA = 'Diterima';
    public const DICUCI = 'Dicuci';
    public const SELESAI = 'Selesai';

    // Urutan status yang diizinkan: Diterima -> Dicuci -> Selesai
    public const URUTAN_STATUS = [self::DITERIMA, self::DICUCI, self::SELESAI];

    protected $table = 'pesanan';

    protected $fillable = ['kode', 'user_id', 'layanan_id', 'berat_kg', 'total_harga', 'catatan', 'status'];

    protected function casts(): array
    {
        return [
            'berat_kg' => 'float',
            'total_harga' => 'integer',
        ];
    }

    // URL detail memakai kode pesanan, misalnya /pesanan/L-001
    public function getRouteKeyName(): string
    {
        return 'kode';
    }

    public function pelanggan(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function layanan(): BelongsTo
    {
        return $this->belongsTo(Layanan::class, 'layanan_id');
    }

    // Pelanggan hanya melihat pesanannya sendiri, petugas melihat semua
    public function scopeTerlihatOleh(Builder $query, User $user): Builder
    {
        if ($user->isPetugas()) {
            return $query;
        }

        return $query->where('user_id', $user->id);
    }

    // Filter status (nilai yang tidak dikenal diabaikan)
    public function scopeBerstatus(Builder $query, ?string $status): Builder
    {
        if (in_array($status, self::URUTAN_STATUS, true)) {
            $query->where('status', $status);
        }

        return $query;
    }

    // Membuat pesanan baru: kode unik, harga dihitung server, status Diterima
    public static function buat(User $pelanggan, Layanan $layanan, float $beratKg, ?string $catatan): self
    {
        return DB::transaction(function () use ($pelanggan, $layanan, $beratKg, $catatan) {
            return static::create([
                'kode' => static::kodeBerikutnya(),
                'user_id' => $pelanggan->id,
                'layanan_id' => $layanan->id,
                'berat_kg' => $beratKg,
                'total_harga' => $layanan->hitungHarga($beratKg),
                'catatan' => $catatan,
                'status' => self::DITERIMA,
            ]);
        });
    }

    // Kode berikutnya dengan format L-001, L-002, dst.
    public static function kodeBerikutnya(): string
    {
        $nomorTerakhir = static::query()
            ->where('kode', 'like', 'L-%')
            ->lockForUpdate()
            ->pluck('kode')
            ->map(fn (string $kode) => (int) substr($kode, 2))
            ->max() ?? 0;

        return 'L-' . str_pad((string) ($nomorTerakhir + 1), 3, '0', STR_PAD_LEFT);
    }

    // Status berikutnya yang sah, atau null bila pesanan sudah Selesai
    public function statusBerikutnya(): ?string
    {
        $posisi = array_search($this->status, self::URUTAN_STATUS, true);

        return self::URUTAN_STATUS[$posisi + 1] ?? null;
    }

    /**
     * Mengubah status pesanan. Hanya boleh maju satu langkah: Diterima -> Dicuci -> Selesai.
     * Jika tidak sesuai urutan, melempar PerubahanStatusDitolak dan status lama tetap.
     */
    public function ubahStatus(string $statusTujuan): void
    {
        if (! in_array($statusTujuan, self::URUTAN_STATUS, true)) {
            throw new PerubahanStatusDitolak("Status \"{$statusTujuan}\" tidak dikenal. Pilih Diterima, Dicuci, atau Selesai.");
        }

        if ($statusTujuan === $this->status) {
            throw new PerubahanStatusDitolak("Pesanan {$this->kode} sudah berstatus {$this->status}.");
        }

        $berikutnya = $this->statusBerikutnya();

        if ($berikutnya === null) {
            throw new PerubahanStatusDitolak("Pesanan {$this->kode} sudah Selesai sehingga statusnya tidak dapat diubah lagi.");
        }

        if ($statusTujuan !== $berikutnya) {
            throw new PerubahanStatusDitolak(
                "Status tidak dapat diubah dari {$this->status} ke {$statusTujuan}. "
                . "Urutan yang diizinkan adalah Diterima → Dicuci → Selesai, jadi langkah berikutnya adalah {$berikutnya}."
            );
        }

        // Update bersyarat agar dua permintaan bersamaan tidak melompati urutan
        $berubah = static::whereKey($this->getKey())
            ->where('status', $this->status)
            ->update(['status' => $statusTujuan, 'updated_at' => now()]);

        if ($berubah === 0) {
            throw new PerubahanStatusDitolak("Status pesanan {$this->kode} baru saja diubah petugas lain. Muat ulang halaman lalu coba lagi.");
        }

        $this->refresh();
    }

    public function totalRupiah(): string
    {
        return 'Rp' . number_format($this->total_harga, 0, ',', '.');
    }

    public function beratTeks(): string
    {
        return rtrim(rtrim(number_format($this->berat_kg, 2, ',', '.'), '0'), ',') . ' kg';
    }
}
