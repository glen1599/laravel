<?php
// Exception saat perubahan status pesanan tidak mengikuti urutan Diterima -> Dicuci -> Selesai

namespace App\Exceptions;

use RuntimeException;

class PerubahanStatusDitolak extends RuntimeException
{
}
