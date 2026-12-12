{{-- Form tambah pesanan: pelanggan untuk dirinya, petugas memilih pelanggan terdaftar --}}
@extends('layouts.app')

@section('judul', 'Tambah Pesanan')

@section('konten')
@php($petugas = auth()->user()->isPetugas())

<div class="kepala">
    <div>
        <h1>Tambah Pesanan</h1>
        <p>{{ $petugas ? 'Catat pesanan pelanggan yang datang langsung ke outlet.' : 'Pesanan akan tercatat atas nama ' . auth()->user()->name . '.' }}</p>
    </div>
</div>

<div class="kartu kartu-isi form-sempit">
    <form action="{{ route('pesanan.store') }}" method="POST">
        @csrf

        @if ($petugas)
            <div class="kolom">
                <label for="pelanggan_id">Pelanggan</label>
                <select name="pelanggan_id" id="pelanggan_id" class="@error('pelanggan_id') salah @enderror">
                    <option value="">-- Pilih pelanggan --</option>
                    @foreach ($daftarPelanggan as $pelanggan)
                        <option value="{{ $pelanggan->id }}" @selected((string) old('pelanggan_id') === (string) $pelanggan->id)>{{ $pelanggan->name }} ({{ $pelanggan->email }})</option>
                    @endforeach
                </select>
                @error('pelanggan_id')<div class="pesan-salah">{{ $message }}</div>@enderror
            </div>
        @else
            <div class="kolom">
                <label>Pelanggan</label>
                <input type="text" value="{{ auth()->user()->name }}" disabled>
                <div class="bantuan">Ditetapkan otomatis oleh server dari sesi login.</div>
            </div>
        @endif

        <div class="kolom">
            <label for="layanan_id">Jenis layanan</label>
            <select name="layanan_id" id="layanan_id" class="@error('layanan_id') salah @enderror">
                <option value="">-- Pilih layanan --</option>
                @foreach ($daftarLayanan as $layanan)
                    <option value="{{ $layanan->id }}" @selected((string) old('layanan_id') === (string) $layanan->id)>
                        {{ $layanan->nama }} - Rp{{ number_format($layanan->harga_per_kg, 0, ',', '.') }}/kg
                    </option>
                @endforeach
            </select>
            @error('layanan_id')<div class="pesan-salah">{{ $message }}</div>@enderror
        </div>

        <div class="kolom">
            <label for="berat_kg">Berat cucian (kg)</label>
            <input type="text" inputmode="decimal" name="berat_kg" id="berat_kg" value="{{ old('berat_kg') }}" placeholder="contoh: 2,5" class="@error('berat_kg') salah @enderror">
            <div class="bantuan">Minimal 0,5 kg, maksimal 50 kg. Total harga dihitung otomatis.</div>
            @error('berat_kg')<div class="pesan-salah">{{ $message }}</div>@enderror
        </div>

        <div class="kolom">
            <label for="catatan">Catatan (opsional)</label>
            <textarea name="catatan" id="catatan" rows="3" maxlength="500" class="@error('catatan') salah @enderror">{{ old('catatan') }}</textarea>
            @error('catatan')<div class="pesan-salah">{{ $message }}</div>@enderror
        </div>

        <button class="tombol">Simpan Pesanan</button>
        <a href="{{ route('pesanan.index') }}" class="tombol tombol-garis">Batal</a>
    </form>
</div>
@endsection
