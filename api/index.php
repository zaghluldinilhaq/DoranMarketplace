<?php

declare(strict_types=1);

use Illuminate\Foundation\Application;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schema;

define('LARAVEL_START', microtime(true));

$tmpStorage = '/tmp/storage';
foreach ([
    '/tmp/views',
    $tmpStorage.'/app/public',
    $tmpStorage.'/framework/cache/data',
    $tmpStorage.'/framework/sessions',
    $tmpStorage.'/framework/views',
    $tmpStorage.'/logs',
] as $dir) {
    if (! is_dir($dir)) {
        @mkdir($dir, 0777, true);
    }
}

// Fallback ke SQLite di /tmp jika belum ada koneksi DB eksternal yang dikonfigurasi di Vercel
$dbConnection = $_ENV['DB_CONNECTION'] ?? getenv('DB_CONNECTION') ?: '';
if ($dbConnection === '' || $dbConnection === 'sqlite') {
    $sqlitePath = $_ENV['DB_DATABASE'] ?? getenv('DB_DATABASE') ?: '/tmp/database.sqlite';
    if ($sqlitePath === '' || ! str_starts_with($sqlitePath, '/tmp/')) {
        $sqlitePath = '/tmp/database.sqlite';
    }
    putenv('DB_CONNECTION=sqlite');
    putenv('DB_DATABASE='.$sqlitePath);
    $_ENV['DB_CONNECTION'] = 'sqlite';
    $_ENV['DB_DATABASE'] = $sqlitePath;
    $_SERVER['DB_CONNECTION'] = 'sqlite';
    $_SERVER['DB_DATABASE'] = $sqlitePath;
}

require __DIR__.'/../vendor/autoload.php';

/** @var Application $app */
$app = require_once __DIR__.'/../bootstrap/app.php';
$app->useStoragePath($tmpStorage);

$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);

// Inisialisasi otomatis database /tmp SQLite (atau DB baru jika AUTO_MIGRATE=true)
$shouldBootstrapSqlite = ($_ENV['DB_CONNECTION'] ?? '') === 'sqlite'
    && (! file_exists($_ENV['DB_DATABASE']) || filesize($_ENV['DB_DATABASE']) === 0);

if ($shouldBootstrapSqlite) {
    @touch($_ENV['DB_DATABASE']);
    Artisan::call('migrate', ['--force' => true]);
    Artisan::call('db:seed', ['--force' => true]);
} elseif (($_ENV['AUTO_MIGRATE'] ?? getenv('AUTO_MIGRATE')) === 'true') {
    try {
        if (! Schema::hasTable('users')) {
            Artisan::call('migrate', ['--force' => true]);
            Artisan::call('db:seed', ['--force' => true]);
        }
    } catch (\Throwable) {
        // Biarkan aplikasi menangani error koneksi DB secara normal
    }
}

$request = Request::capture();
$response = $kernel->handle($request);
$response->send();
$kernel->terminate($request, $response);
