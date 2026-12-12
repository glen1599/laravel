{{-- Layout utama aplikasi laundry --}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('judul', 'Pesanan') - {{ config('app.name') }}</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
<nav class="navbar">
    <div class="wadah">
        <a class="merek" href="{{ route('pesanan.index') }}">
            {{ config('app.name') }}
            <small>Layanan cuci dan setrika kiloan</small>
        </a>
        @auth
            <ul class="menu">
                <li><a class="{{ request()->routeIs('pesanan.index', 'pesanan.show') ? 'aktif' : '' }}" href="{{ route('pesanan.index') }}">Daftar Pesanan</a></li>
                <li><a class="{{ request()->routeIs('pesanan.create') ? 'aktif' : '' }}" href="{{ route('pesanan.create') }}">Tambah Pesanan</a></li>
                @if (auth()->user()->isPetugas())
                    <li><a href="{{ route('pesanan.index') }}#rekap">Rekap per Layanan</a></li>
                    <li><a href="{{ route('api.rekap') }}" target="_blank">API Rekap</a></li>
                @endif
            </ul>
            <div class="akun">
                <span>{{ auth()->user()->labelPeran() }}</span>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button class="tombol tombol-kecil tombol-keluar">Keluar</button>
                </form>
            </div>
        @endauth
    </div>
</nav>

<main class="wadah">
    @if (session('sukses'))
        <div class="notif notif-sukses" role="alert">{{ session('sukses') }}</div>
    @endif

    @if (session('galat'))
        <div class="notif notif-galat" role="alert">{{ session('galat') }}</div>
    @endif

    @if ($errors->any())
        <div class="notif notif-galat" role="alert">
            <strong>Data tidak disimpan. Periksa isian berikut:</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @yield('konten')
</main>

<footer>&copy; {{ date('Y') }} {{ config('app.name') }}</footer>
</body>
</html>
