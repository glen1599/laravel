<?php
// Daftar, tambah, detail, dan ubah status pesanan untuk peran pelanggan dan petugas

namespace App\Http\Controllers;

use App\Exceptions\PerubahanStatusDitolak;
use App\Http\Requests\SimpanPesananRequest;
use App\Models\Layanan;
use App\Models\Pesanan;
use App\Models\User;
use App\Services\RekapPesanan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class PesananController extends Controller
{
    public function __construct(private readonly RekapPesanan $rekap)
    {
    }

    // Daftar pesanan + filter status; petugas juga melihat rekap per layanan
    public function index(Request $request)
    {
        $user = $request->user();
        $status = $request->query('status');
        $status = in_array($status, Pesanan::URUTAN_STATUS, true) ? $status : null;

        $daftarPesanan = Pesanan::with(['pelanggan', 'layanan'])
            ->terlihatOleh($user)
            ->berstatus($status)
            ->orderBy('id')
            ->get();

        return view('pesanan.index', [
            'daftarPesanan' => $daftarPesanan,
            'statusDipilih' => $status,
            'rekap' => $user->isPetugas() ? $this->rekap->perLayanan() : null,
        ]);
    }

    public function create(Request $request)
    {
        return view('pesanan.create', [
            'daftarLayanan' => Layanan::orderBy('id')->get(),
            'daftarPelanggan' => $request->user()->isPetugas()
                ? User::where('peran', User::PERAN_PELANGGAN)->orderBy('name')->get()
                : collect(),
        ]);
    }

    public function store(SimpanPesananRequest $request)
    {
        $user = $request->user();

        // Pemilik pesanan ditetapkan server: dari sesi pelanggan, atau pilihan petugas
        $pelanggan = $user->isPetugas()
            ? User::findOrFail($request->validated('pelanggan_id'))
            : $user;

        $pesanan = Pesanan::buat(
            $pelanggan,
            Layanan::findOrFail($request->validated('layanan_id')),
            (float) $request->validated('berat_kg'),
            $request->validated('catatan'),
        );

        return redirect()
            ->route('pesanan.show', $pesanan)
            ->with('sukses', "Pesanan {$pesanan->kode} berhasil dibuat dengan status Diterima.");
    }

    public function show(Pesanan $pesanan)
    {
        Gate::authorize('view', $pesanan);

        return view('pesanan.show', ['pesanan' => $pesanan->load(['pelanggan', 'layanan'])]);
    }

    // Hanya petugas (middleware + policy); urutan dicek di Pesanan::ubahStatus()
    public function ubahStatus(Request $request, Pesanan $pesanan)
    {
        Gate::authorize('ubahStatus', $pesanan);

        $request->validate(
            ['status' => ['required', 'string']],
            ['status.required' => 'Pilih status tujuan.']
        );

        try {
            $statusLama = $pesanan->status;
            $pesanan->ubahStatus($request->input('status'));
        } catch (PerubahanStatusDitolak $e) {
            return redirect()
                ->route('pesanan.show', $pesanan)
                ->with('galat', 'Perubahan status ditolak: ' . $e->getMessage());
        }

        return redirect()
            ->route('pesanan.show', $pesanan)
            ->with('sukses', "Status pesanan {$pesanan->kode} diubah dari {$statusLama} ke {$pesanan->status}.");
    }
}
