<?php
// Hak akses pesanan: pelanggan hanya pesanannya, petugas semua pesanan

namespace App\Policies;

use App\Models\Pesanan;
use App\Models\User;

class PesananPolicy
{
    public function view(User $user, Pesanan $pesanan): bool
    {
        return $user->isPetugas() || $user->id === $pesanan->user_id;
    }

    // Hanya petugas yang boleh mengubah status
    public function ubahStatus(User $user, Pesanan $pesanan): bool
    {
        return $user->isPetugas();
    }
}
