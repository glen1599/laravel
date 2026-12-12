<?php
// Data awal: jenis layanan, akun uji kedua peran, dan pesanan L-001 s.d. L-003

namespace Database\Seeders;

use App\Models\Layanan;
use App\Models\Pesanan;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $cuciKering = Layanan::create(['nama' => 'Cuci Kering', 'harga_per_kg' => 6000]);
        $cuciSetrika = Layanan::create(['nama' => 'Cuci Setrika', 'harga_per_kg' => 8000]);
        $setrika = Layanan::create(['nama' => 'Setrika Saja', 'harga_per_kg' => 5000]);
        Layanan::create(['nama' => 'Cuci Selimut', 'harga_per_kg' => 12000]);

        // Akun uji (password semua: password)
        User::create([
            'name' => 'Petugas Laundry',
            'email' => 'petugas@laundry.test',
            'password' => 'password',
            'peran' => User::PERAN_PETUGAS,
        ]);

        $budi = User::create(['name' => 'Budi', 'email' => 'budi@laundry.test', 'password' => 'password', 'peran' => User::PERAN_PELANGGAN, 'no_hp' => '081200000001']);
        $sari = User::create(['name' => 'Sari', 'email' => 'sari@laundry.test', 'password' => 'password', 'peran' => User::PERAN_PELANGGAN, 'no_hp' => '081200000002']);
        User::create(['name' => 'Andi', 'email' => 'andi@laundry.test', 'password' => 'password', 'peran' => User::PERAN_PELANGGAN, 'no_hp' => '081200000003']);

        $pesananAwal = [
            ['L-001', $budi, $cuciSetrika, 3, 'Kemeja putih dipisah', Pesanan::DITERIMA],
            ['L-002', $budi, $cuciKering, 2.5, null, Pesanan::DICUCI],
            ['L-003', $sari, $setrika, 4, 'Seragam kantor', Pesanan::DITERIMA],
        ];

        foreach ($pesananAwal as [$kode, $pelanggan, $layanan, $berat, $catatan, $status]) {
            Pesanan::create([
                'kode' => $kode,
                'user_id' => $pelanggan->id,
                'layanan_id' => $layanan->id,
                'berat_kg' => $berat,
                'total_harga' => $layanan->hitungHarga($berat),
                'catatan' => $catatan,
                'status' => $status,
            ]);
        }
    }
}
