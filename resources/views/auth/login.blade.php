{{-- Halaman login petugas dan pelanggan --}}
@extends('layouts.app')

@section('judul', 'Masuk')

@section('konten')
<div class="login">
    <div class="kartu kartu-isi">
        <h1 style="margin: 0 0 4px; font-size: 22px">Masuk</h1>
        <p class="bantuan" style="margin: 0 0 18px">Masuk sebagai petugas laundry atau pelanggan.</p>

        <form action="{{ route('login.proses') }}" method="POST">
            @csrf
            <div class="kolom">
                <label for="email">Email</label>
                <input type="email" name="email" id="email" value="{{ old('email') }}" required autofocus>
            </div>
            <div class="kolom">
                <label for="password">Password</label>
                <input type="password" name="password" id="password" required>
            </div>
            <button class="tombol tombol-penuh">Masuk</button>
        </form>
    </div>

    <div class="kartu">
        <div class="kartu-isi" style="padding-bottom: 8px">
            <h2>Akun uji lokal (password: <code>password</code>)</h2>
        </div>
        <table>
            <thead><tr><th>Peran</th><th>Email</th></tr></thead>
            <tbody>
                <tr><td>Petugas</td><td><code>petugas@laundry.test</code></td></tr>
                <tr><td>Pelanggan Budi</td><td><code>budi@laundry.test</code></td></tr>
                <tr><td>Pelanggan Sari</td><td><code>sari@laundry.test</code></td></tr>
                <tr><td>Pelanggan Andi</td><td><code>andi@laundry.test</code></td></tr>
            </tbody>
        </table>
    </div>
</div>
@endsection
