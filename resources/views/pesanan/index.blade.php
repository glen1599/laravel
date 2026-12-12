{{-- Daftar pesanan (pelanggan: miliknya saja, petugas: semua) + rekap untuk petugas --}}
@extends('layouts.app')

@section('judul', 'Daftar Pesanan')

@section('konten')
@php($petugas = auth()->user()->isPetugas())

<div class="kepala">
    <div>
        <h1>Daftar Pesanan</h1>
        <p>{{ $petugas ? 'Semua pesanan dari seluruh pelanggan.' : 'Pesanan laundry milik Anda.' }}</p>
    </div>
    <a href="{{ route('pesanan.create') }}" class="tombol">+ Tambah Pesanan</a>
</div>

<div class="kartu kartu-isi">
    <form method="GET" action="{{ route('pesanan.index') }}" class="baris-form">
        <div class="kolom">
            <label for="status">Filter status</label>
            <select name="status" id="status">
                <option value="">Semua status</option>
                @foreach (\App\Models\Pesanan::URUTAN_STATUS as $status)
                    <option value="{{ $status }}" @selected($statusDipilih === $status)>{{ $status }}</option>
                @endforeach
            </select>
        </div>
        <button class="tombol tombol-garis">Terapkan</button>
        @if ($statusDipilih)
            <a href="{{ route('pesanan.index') }}">Hapus filter</a>
        @endif
    </form>
</div>

<div class="kartu tabel-gulir">
    <table>
        <thead>
            <tr>
                <th>Kode</th>
                <th>Pelanggan</th>
                <th>Layanan</th>
                <th class="kanan">Berat</th>
                <th class="kanan">Total</th>
                <th>Status</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            @forelse ($daftarPesanan as $pesanan)
                <tr>
                    <td class="kode">{{ $pesanan->kode }}</td>
                    <td>{{ $pesanan->pelanggan->name }}</td>
                    <td>{{ $pesanan->layanan->nama }}</td>
                    <td class="kanan">{{ $pesanan->beratTeks() }}</td>
                    <td class="kanan">{{ $pesanan->totalRupiah() }}</td>
                    <td>@include('partials.status', ['status' => $pesanan->status])</td>
                    <td class="kanan"><a href="{{ route('pesanan.show', $pesanan) }}" class="tombol tombol-garis tombol-kecil">Detail</a></td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="kosong">
                        @if ($statusDipilih)
                            Tidak ada pesanan dengan status {{ $statusDipilih }}.
                        @else
                            Belum ada pesanan.
                        @endif
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

@if ($petugas)
    <div class="kepala" id="rekap">
        <div>
            <h1 style="font-size: 20px">Rekap per Layanan</h1>
            <p>Jumlah pesanan per status untuk setiap layanan, termasuk layanan tanpa pesanan. Data yang sama tersedia di <a href="{{ route('api.rekap') }}" target="_blank"><code>GET /api/rekap</code></a>.</p>
        </div>
    </div>
    <div class="kartu tabel-gulir">
        <table>
            <thead>
                <tr>
                    <th>Layanan</th>
                    <th class="kanan">Diterima</th>
                    <th class="kanan">Dicuci</th>
                    <th class="kanan">Selesai</th>
                    <th class="kanan">Total</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($rekap as $baris)
                    <tr>
                        <td>{{ $baris['layanan'] }}</td>
                        <td class="kanan">{{ $baris['diterima'] }}</td>
                        <td class="kanan">{{ $baris['dicuci'] }}</td>
                        <td class="kanan">{{ $baris['selesai'] }}</td>
                        <td class="kanan tebal">{{ $baris['total'] }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endif
@endsection
