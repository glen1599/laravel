<?php
// Pemeriksa cepat project Laravel (Windows/Mac/Linux). Jalankan dari folder root project:
//   php <path>/cek-laravel.php [URL_SERVER]
$url = rtrim($argv[1] ?? 'http://127.0.0.1:8000', '/');
$php = escapeshellarg(PHP_BINARY);
if (!file_exists('artisan')) { echo "GAGAL: jalankan dari folder root project Laravel (yang ada file artisan).\n"; exit(1); }
$err = false;
function jalan($cmd) { $out = []; exec($cmd . ' 2>&1', $out, $code); return [$code, implode("\n", $out)]; }
function semuaPhp($dirs) {
    $hasil = [];
    foreach ($dirs as $d) {
        if (!is_dir($d)) continue;
        $it = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($d, FilesystemIterator::SKIP_DOTS));
        foreach ($it as $f) if (substr($f->getFilename(), -4) === '.php') $hasil[] = $f->getPathname();
    }
    return $hasil;
}

echo "== 1. Cek sintaks PHP ==\n";
$ok = true;
foreach (semuaPhp(['app', 'routes', 'database', 'config', 'bootstrap']) as $f) {
    [$c, $o] = jalan("$php -l " . escapeshellarg($f));
    if ($c !== 0) { echo "ERROR: $o\n"; $ok = false; $err = true; }
}
if ($ok) echo "OK\n";

echo "== 2. Cek view Blade ==\n";
jalan("$php artisan view:clear");
[$c, $o] = jalan("$php artisan view:cache");
if ($c !== 0) { echo "ERROR view:cache:\n" . substr($o, -800) . "\n"; $err = true; }
$ok = true;
foreach (glob('storage/framework/views/*.php') as $f) {
    [$c, $o] = jalan("$php -l " . escapeshellarg($f));
    if ($c !== 0) {
        preg_match('/PATH (.+?\.blade\.php)/', file_get_contents($f), $m);
        echo "ERROR di view: " . ($m[1] ?? $f) . "\n   " . strtok($o, "\n") . "\n";
        $ok = false; $err = true;
    }
}
jalan("$php artisan view:clear");
if ($ok) echo "OK\n";

echo "== 3. Status migration ==\n";
[$c, $o] = jalan("$php artisan migrate:status");
foreach (explode("\n", $o) as $l) if (preg_match('/Pending|Ran|ERROR|rror/', $l)) echo preg_replace('/\.{3,}/', ' ', trim($l)) . "\n";
if (strpos($o, 'Pending') !== false) { echo "PERINGATAN: ada migration Pending -> jalankan: php artisan migrate\n"; $err = true; }

echo "== 4. Daftar route ==\n";
[$c, $o] = jalan("$php artisan route:list --except-vendor");
echo trim($o) . "\n";
if ($c !== 0) $err = true;

echo "== 5. Tes halaman GET (server: $url) ==\n";
if (!function_exists('curl_init')) {
    echo "Lewati: ekstensi curl PHP tidak aktif.\n";
} else {
    $jar = tempnam(sys_get_temp_dir(), 'cek');
    $req = function ($path, $post = null) use ($url, $jar) {
        $ch = curl_init($url . $path);
        curl_setopt_array($ch, [CURLOPT_RETURNTRANSFER => true, CURLOPT_COOKIEJAR => $jar, CURLOPT_COOKIEFILE => $jar, CURLOPT_TIMEOUT => 15, CURLOPT_FOLLOWLOCATION => false]);
        if ($post !== null) { curl_setopt($ch, CURLOPT_POST, true); curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($post)); }
        $body = curl_exec($ch);
        $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $loc = curl_getinfo($ch, CURLINFO_REDIRECT_URL);
        return [$code, (string) $body, (string) $loc];
    };
    [$code] = $req('/');
    if ($code === 0) {
        echo "Server tidak jalan. Jalankan di terminal lain: php artisan serve   (lalu ulangi cek ini)\n";
    } else {
        $email = getenv('CEK_EMAIL') ?: 'petugas@laundry.test';
        $pass = getenv('CEK_PASS') ?: 'password';
        [$c, $body] = $req('/login');
        if (preg_match('/name="_token" value="([^"]+)"/', $body, $m)) {
            $req('/login', ['_token' => $m[1], 'email' => $email, 'password' => $pass]);
            [$c2, , $loc] = $req('/login');
            echo ($c2 === 302 && strpos($loc, '/login') === false)
                ? "(login sebagai $email berhasil, halaman admin ikut dites)\n"
                : "(login $email gagal/tidak ada - halaman admin hanya dites sebagai tamu)\n";
        }
        [$c, $o] = jalan("$php artisan route:list --except-vendor --method=GET --json");
        $routes = json_decode(substr($o, strpos($o, '[') ?: 0), true) ?: [];
        $paths = [];
        foreach ($routes as $r) {
            $p = '/' . ltrim($r['uri'], '/');
            if (strpos($p, 'logout') !== false) continue;
            $paths[] = preg_replace('/\{[^}]+\}/', '1', $p);
        }
        $paths = array_unique($paths); sort($paths);
        foreach ($paths as $p) {
            [$code] = $req($p);
            $ket = '';
            if ($code === 302) $ket = '(redirect)';
            if ($code === 404) $ket = '(tidak ditemukan - wajar jika data id=1 belum ada)';
            if ($code >= 500) { $ket = '<== ERROR SERVER, lihat bagian 6 / storage/logs/laravel.log'; $err = true; }
            echo "$code $p $ket\n";
        }
    }
    @unlink($jar);
}

echo "== 6. Error terakhir di log ==\n";
$log = 'storage/logs/laravel.log';
if (is_file($log)) {
    preg_match_all('/^\[[^\]]+\] \w+\.ERROR: .*$/m', file_get_contents($log), $m);
    foreach (array_slice($m[0], -3) as $l) echo substr($l, 0, 300) . "\n";
}
echo "\n" . ($err ? "HASIL: ADA MASALAH, perbaiki yang bertanda ERROR/PERINGATAN di atas\n" : "HASIL: SEMUA CEK LULUS\n");
exit($err ? 1 : 0);
