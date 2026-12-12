{{-- Detail pesanan; petugas dapat mengubah status --}}
@extends('layouts.app')

@section('judul', 'Pesanan ' . $pesanan->kode)

@section('konten')
<div class="kepala">
    <div>
        <h1>Pesanan {{ $pesanan->kode }}</h1>
        <p>{{ $pesanan->pelanggan->name }} &middot; {{ $pesanan->layanan->nama }}</p>
    </div>
    <a href="{{ route('pesanan.index') }}" class="tombol tombol-garis">&larr; Kembali ke daftar</a>
</div>

<div class="grid-detail">
    <div class="kartu kartu-isi">
        <dl class="detail">
            <dt>Kode</dt>
            <dd class="kode">{{ $pesanan->kode }}</dd>

            <dt>Pelanggan</dt>
            <dd>{{ $pesanan->pelanggan->name }}{{ $pesanan->pelanggan->no_hp ? ' (' . $pesanan->pelanggan->no_hp . ')' : '' }}</dd>

            <dt>Layanan</dt>
            <dd>{{ $pesanan->layanan->nama }}</dd>

            <dt>Berat</dt>
            <dd>{{ $pesanan->beratTeks() }}</dd>

            <dt>Total harga</dt>
            <dd class="tebal">{{ $pesanan->totalRupiah() }}</dd>

            <dt>Catatan</dt>
            <dd>{{ $pesanan->catatan ?? '-' }}</dd>

            <dt>Status terakhir</dt>
            <dd>@include('partials.status', ['status' => $pesanan->status])</dd>

            <dt>Diperbarui</dt>
            <dd>{{ $pesanan->updated_at?->format('d-m-Y H:i') ?? '-' }}</dd>
        </dl>
    </div>

    @if (auth()->user()->isPetugas())
        <div class="kartu kartu-isi">
            <h2>Ubah status</h2>
            <p class="bantuan" style="margin-top: 0">Urutan yang diizinkan: Diterima &rarr; Dicuci &rarr; Selesai.</p>
            @if ($pesanan->statusBerikutnya())
                <form action="{{ route('pesanan.status', $pesanan) }}" method="POST">
                    @csrf
                    @method('PATCH')
                    <div class="kolom">
                        <select name="status" aria-label="Status tujuan">
                            @foreach (\App\Models\Pesanan::URUTAN_STATUS as $status)
                                <option value="{{ $status }}" @selected($status === $pesanan->statusBerikutnya())>{{ $status }}</option>
                            @endforeach
                        </select>
                    </div>
                    <button class="tombol tombol-penuh">Simpan Status</button>
                </form>
            @else
                <div class="notif notif-sukses" style="margin: 0">Pesanan sudah Selesai.</div>
            @endif
        </div>
    @endif
</div>
@endsection
