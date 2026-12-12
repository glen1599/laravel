<?php

use Illuminate\Support\Facades\Artisan;

// Kembalikan data ke kondisi awal: php artisan laundry:reset
Artisan::command('laundry:reset', function () {
    $this->call('migrate:fresh', ['--seed' => true, '--force' => true]);
    $this->info('Data dikembalikan ke kondisi awal: 4 layanan, pesanan L-001 s.d. L-003, dan akun uji.');
})->purpose('Mengembalikan data laundry ke kondisi awal');
