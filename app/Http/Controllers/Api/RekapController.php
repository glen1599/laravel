<?php
// API rekap: GET /api/rekap (khusus sesi petugas)

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\RekapPesanan;
use Illuminate\Http\JsonResponse;

class RekapController extends Controller
{
    public function __invoke(RekapPesanan $rekap): JsonResponse
    {
        return response()->json($rekap->perLayanan(), 200);
    }
}
