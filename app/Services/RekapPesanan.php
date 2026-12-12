<?php
// Menghitung rekap jumlah pesanan per jenis layanan (dipakai halaman petugas dan API)

namespace App\Services;

use App\Models\Layanan;
use App\Models\Pesanan;

class RekapPesanan
{
    /**
     * Rekap semua layanan, termasuk layanan yang belum punya pesanan.
     *
     * @return array<int, array{layanan: string, diterima: int, dicuci: int, selesai: int, total: int}>
     */
    public function perLayanan(): array
    {
        return Layanan::query()
            ->withCount([
                'pesanan as jumlah_diterima' => fn ($q) => $q->where('status', Pesanan::DITERIMA),
                'pesanan as jumlah_dicuci' => fn ($q) => $q->where('status', Pesanan::DICUCI),
                'pesanan as jumlah_selesai' => fn ($q) => $q->where('status', Pesanan::SELESAI),
                'pesanan as jumlah_total',
            ])
            ->orderBy('id')
            ->get()
            ->map(fn (Layanan $layanan) => [
                'layanan' => $layanan->nama,
                'diterima' => (int) $layanan->jumlah_diterima,
                'dicuci' => (int) $layanan->jumlah_dicuci,
                'selesai' => (int) $layanan->jumlah_selesai,
                'total' => (int) $layanan->jumlah_total,
            ])
            ->values()
            ->all();
    }
}
