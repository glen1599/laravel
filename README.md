# Laundry Bersih

Aplikasi web pemesanan laundry kiloan dengan dua peran:

- **Pelanggan**: membuat pesanan laundry dan memantau pesanannya sendiri.
- **Petugas laundry**: melihat semua pesanan, mencatat pesanan pelanggan yang datang langsung ke outlet, mengubah status, dan melihat rekap.

Teknologi: Laravel 13 (PHP 8.3+, pola MVC), MySQL, halaman HTML + CSS yang dirender server, tanpa library frontend. Folder `vendor` sudah ikut di repo, jadi aplikasi bisa jalan tanpa internet.

## Ringkasan akses

| Item | Nilai |
|---|---|
| Alamat aplikasi | http://127.0.0.1:8000 |
| Daftar pesanan | http://127.0.0.1:8000/pesanan |
| API rekap | `GET` http://127.0.0.1:8000/api/rekap (port yang sama, harus login sebagai petugas) |
| Basis data | MySQL `127.0.0.1:3306`, nama database **`laundry`**, user `root`, password kosong |

## Akun uji (password semua: `password`)

| Peran | Email |
|---|---|
| Petugas | `petugas@laundry.test` |
| Pelanggan Budi | `budi@laundry.test` |
| Pelanggan Sari | `sari@laundry.test` |
| Pelanggan Andi (belum punya pesanan) | `andi@laundry.test` |

## Menjalankan aplikasi

### Windows (cara cepat)

1. Nyalakan **MySQL** (XAMPP Control Panel → Start MySQL, atau Laragon → Start All).
2. Klik dua kali **`1.bat`**. Skrip ini akan:
   - menyiapkan PHP (memakai PHP portable di folder `php-windows` bila tidak ada PHP 8.3+ di komputer),
   - membuat `.env` dari `.env.example` saat pertama kali,
   - membuat database `laundry` bila belum ada, lalu menjalankan migrasi dan data awal,
   - menjalankan server di http://127.0.0.1:8000.
3. Biarkan jendela `1.bat` tetap terbuka selama aplikasi dipakai.

| File | Fungsi |
|---|---|
| `1.bat` | Menyiapkan proyek lalu menjalankan server |
| `2.bat` | Membuka Command Prompt dengan PHP portable aktif (untuk `php artisan ...`) |
| `3.bat` | Memeriksa proyek: sintaks PHP, view, migrasi, route, dan tes halaman (jalankan saat server hidup) |
| `4.bat` | Mengembalikan data ke kondisi awal |

### Manual (semua OS)

1. Nyalakan MySQL (misalnya lewat XAMPP atau Laragon), lalu buat database kosong bernama `laundry`.
2. Jalankan perintah berikut di folder proyek:

```bash
cp .env.example .env          # Windows: copy .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
php artisan serve --host=127.0.0.1 --port=8000
```

3. Buka http://127.0.0.1:8000.

### Menjalankan kembali

Nyalakan lagi MySQL, lalu jalankan `1.bat` (atau `php artisan serve --host=127.0.0.1 --port=8000`). Data lama tetap ada.

Layanan yang tersedia: Cuci Kering (Rp6.000/kg), Cuci Setrika (Rp8.000/kg), Setrika Saja (Rp5.000/kg), dan Cuci Selimut (Rp12.000/kg, belum punya pesanan). Pesanan baru mendapat kode lanjutan L-004, L-005, dan seterusnya.

## Langkah uji

### Membuat pesanan (pelanggan)

1. Masuk sebagai `andi@laundry.test`, lalu klik **Tambah Pesanan**.
2. Pilih jenis layanan, isi berat (boleh pakai koma, misalnya `2,5`), dan catatan bila perlu. Klik **Simpan Pesanan**.
3. Pesanan tersimpan dengan kode unik dan status **Diterima**. Pemilik pesanan dan total harga ditetapkan server, bukan dari isian form.
4. Coba kosongkan layanan atau berat, atau isi berat di luar 0,5–50 kg: pesanan ditolak dan tidak tersimpan.

### Mencatat pesanan walk-in (petugas)

Masuk sebagai petugas → **Tambah Pesanan** → pilih pelanggan terdaftar dan layanan → isi berat → **Simpan Pesanan**.

### Memproses dan menyelesaikan pesanan (petugas)

1. Masuk sebagai `petugas@laundry.test`, lalu klik **Detail** pada sebuah pesanan.
2. Di kotak **Ubah status**, pilih **Dicuci** lalu klik **Simpan Status**.
3. Ulangi dengan memilih **Selesai** saat cucian siap diambil.
4. Urutan yang diizinkan hanya Diterima → Dicuci → Selesai. Jika urutan dilompati atau dimundurkan, server menolak, menampilkan alasannya, dan status lama tetap.

### Filter, rekap, dan API

- **Filter status**: pilih status di atas daftar lalu klik **Terapkan**. Jika tidak ada hasil, muncul pesan "Tidak ada pesanan dengan status …".
- **Rekap per layanan**: tabel di bagian bawah halaman Daftar Pesanan (khusus petugas), termasuk layanan tanpa pesanan.
- **API**: saat login sebagai petugas, buka http://127.0.0.1:8000/api/rekap. Tanpa login hasilnya HTTP 401, dengan sesi pelanggan hasilnya HTTP 403.

Contoh hasil API dengan data awal:

```json
[
  {"layanan":"Cuci Kering","diterima":0,"dicuci":1,"selesai":0,"total":1},
  {"layanan":"Cuci Setrika","diterima":1,"dicuci":0,"selesai":0,"total":1},
  {"layanan":"Setrika Saja","diterima":1,"dicuci":0,"selesai":0,"total":1},
  {"layanan":"Cuci Selimut","diterima":0,"dicuci":0,"selesai":0,"total":0}
]
```

## Lokasi kode penting

| Bagian | Berkas |
|---|---|
| **Aturan perubahan status** | `app/Models/Pesanan.php` → method **`ubahStatus()`** (dibantu `statusBerikutnya()` dan konstanta `URUTAN_STATUS`) |
| Exception penolakan status | `app/Exceptions/PerubahanStatusDitolak.php` |
| Controller pesanan | `app/Http/Controllers/PesananController.php` |
| Validasi form | `app/Http/Requests/SimpanPesananRequest.php` |
| Hak akses | `app/Policies/PesananPolicy.php`, `app/Http/Middleware/CekPeran.php` |
| Perhitungan rekap | `app/Services/RekapPesanan.php` → `perLayanan()` |
| API rekap | `app/Http/Controllers/Api/RekapController.php` |
| Route | `routes/web.php` |
| Struktur tabel (`layanan`, `pesanan`, peran user) | `database/migrations/2026_12_12_*` |
| Data awal | `database/seeders/DatabaseSeeder.php` |
| Tampilan | `resources/views/pesanan/*.blade.php`, `public/css/app.css` |
