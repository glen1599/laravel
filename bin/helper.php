<?php
// Helper persiapan PHP portable dan inisialisasi proyek (buat database, migrasi, data awal)
$S = DIRECTORY_SEPARATOR;
$root = dirname(__DIR__);
$cmd = $argv[1] ?? '';
$arg = $argv[2] ?? '';

if ($cmd === 'phpini') {
    $dir = rtrim($arg, '\\/');
    $ext = $dir . $S . 'ext';
    $ini = "extension_dir = \"$ext\"\n";
    foreach (['curl', 'fileinfo', 'mbstring', 'openssl', 'pdo_mysql', 'pdo_sqlite', 'sqlite3', 'zip'] as $e) {
        $ini .= "extension=$e\n";
    }
    $ini .= "memory_limit = 512M\nupload_max_filesize = 20M\npost_max_size = 25M\nmax_execution_time = 120\ndate.timezone = Asia/Jakarta\n";
    file_put_contents($dir . $S . 'php.ini', $ini);
    exit(0);
}

if ($cmd === 'init') {
    foreach (['storage/framework/cache/data', 'storage/framework/sessions', 'storage/framework/views', 'storage/logs'] as $d) {
        $full = $root . $S . str_replace('/', $S, $d);
        if (!is_dir($full)) mkdir($full, 0777, true);
    }

    $envPath = $root . $S . '.env';
    $firstRun = !is_file($envPath);

    if ($firstRun && is_file($root . $S . '.env.example')) {
        echo "Menyiapkan proyek pertama kali...\n";
        copy($root . $S . '.env.example', $envPath);
    }

    $env = is_file($envPath) ? file_get_contents($envPath) : '';
    $nilaiEnv = function ($kunci, $bawaan = '') use ($env) {
        return preg_match('/^' . $kunci . '=(.*)$/m', $env, $m) ? trim(trim($m[1]), '"') : $bawaan;
    };

    $artisan = function ($args) use ($root, $S) {
        $out = [];
        exec(escapeshellarg(PHP_BINARY) . ' ' . escapeshellarg($root . $S . 'artisan') . " $args 2>&1", $out, $code);
        echo ($code === 0 ? "OK  " : "GAGAL  ") . "php artisan $args\n";
        if ($code !== 0) echo implode("\n", $out) . "\n";
        return $code;
    };

    if ($firstRun) {
        $artisan('key:generate --force');
    }

    // Pastikan database MySQL/PostgreSQL ada (dibuat otomatis bila belum)
    $driver = $nilaiEnv('DB_CONNECTION', 'mysql');
    $namaDb = $nilaiEnv('DB_DATABASE', 'laundry');
    $dbBaru = false;
    if (in_array($driver, ['mysql', 'mariadb', 'pgsql'], true)) {
        $host = $nilaiEnv('DB_HOST', '127.0.0.1');
        $port = $nilaiEnv('DB_PORT', $driver === 'pgsql' ? '5432' : '3306');
        try {
            if ($driver === 'pgsql') {
                $pdo = new PDO("pgsql:host=$host;port=$port;dbname=postgres", $nilaiEnv('DB_USERNAME'), $nilaiEnv('DB_PASSWORD'));
                $ada = $pdo->query("SELECT 1 FROM pg_database WHERE datname = " . $pdo->quote($namaDb))->fetchColumn();
                if (!$ada) { $pdo->exec('CREATE DATABASE "' . str_replace('"', '', $namaDb) . '"'); $dbBaru = true; }
            } else {
                $pdo = new PDO("mysql:host=$host;port=$port", $nilaiEnv('DB_USERNAME'), $nilaiEnv('DB_PASSWORD'));
                $ada = $pdo->query("SHOW DATABASES LIKE " . $pdo->quote($namaDb))->fetchColumn();
                if (!$ada) { $pdo->exec('CREATE DATABASE `' . str_replace('`', '', $namaDb) . '` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci'); $dbBaru = true; }
            }
            echo "OK  database $namaDb siap" . ($dbBaru ? " (baru dibuat)" : "") . "\n";
        } catch (Throwable $e) {
            echo "GAGAL terhubung ke $driver di $host:$port -> " . $e->getMessage() . "\n";
            echo "Pastikan MySQL (XAMPP/Laragon) sudah berjalan, lalu jalankan ulang 1.bat\n";
            exit(1);
        }
    }

    if ($firstRun || $dbBaru) {
        $artisan('migrate:fresh --seed --force');
    } else {
        $artisan('migrate --force');
    }

    exit(0);
}

echo "Perintah: phpini | init\n";
exit(1);
