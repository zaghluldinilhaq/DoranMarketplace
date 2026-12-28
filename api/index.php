<?php

declare(strict_types=1);

error_reporting(E_ALL & ~E_DEPRECATED & ~E_USER_DEPRECATED);
ini_set('display_errors', '0');

use Illuminate\Contracts\Console\Kernel as ConsoleKernel;
use Illuminate\Contracts\Http\Kernel as HttpKernel;
use Illuminate\Foundation\Application;
use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

$tmpBase = is_dir('/tmp') ? '/tmp' : sys_get_temp_dir();
$tmpStorage = $tmpBase.'/storage';
foreach ([
    $tmpBase.'/views',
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
    $sqlitePath = $_ENV['DB_DATABASE'] ?? getenv('DB_DATABASE') ?: $tmpBase.'/database.sqlite';
    if ($sqlitePath === '' || (! str_starts_with($sqlitePath, '/tmp/') && ! str_starts_with($sqlitePath, $tmpBase))) {
        $sqlitePath = $tmpBase.'/database.sqlite';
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

// Fallback APP_KEY sementara untuk demo jika belum disetel di Vercel Environment Variables
// Catatan keamanan: segera atur APP_KEY sendiri di Vercel Settings -> Environment Variables sebelum live production.
$appKey = $_ENV['APP_KEY'] ?? $_SERVER['APP_KEY'] ?? getenv('APP_KEY') ?: '';
if ($appKey === '') {
    $fallbackKey = 'base64:jgYlC/6pWhzQ2ncqh1Br+iua9l2BUM6QsciW3J43yso=';
    putenv('APP_KEY='.$fallbackKey);
    $_ENV['APP_KEY'] = $fallbackKey;
    $_SERVER['APP_KEY'] = $fallbackKey;
}

// Inisialisasi otomatis database /tmp SQLite (atau DB eksternal baru jika AUTO_MIGRATE=true)
$shouldBootstrapSqlite = ($_ENV['DB_CONNECTION'] ?? '') === 'sqlite'
    && (! file_exists($_ENV['DB_DATABASE']) || filesize($_ENV['DB_DATABASE']) === 0);

if ($shouldBootstrapSqlite) {
    @touch($_ENV['DB_DATABASE']);
    /** @var ConsoleKernel $console */
    $console = $app->make(ConsoleKernel::class);
    $console->call('migrate', ['--force' => true]);
    $console->call('db:seed', ['--force' => true]);
} elseif (($_ENV['AUTO_MIGRATE'] ?? $_SERVER['AUTO_MIGRATE'] ?? getenv('AUTO_MIGRATE')) === 'true') {
    try {
        /** @var ConsoleKernel $console */
        $console = $app->make(ConsoleKernel::class);
        $console->bootstrap();
        if (! $app->make('db')->getSchemaBuilder()->hasTable('users')) {
            $console->call('migrate', ['--force' => true]);
            $console->call('db:seed', ['--force' => true]);
        }
    } catch (\Throwable) {
        // Biarkan aplikasi menangani error koneksi DB secara normal
    }
}

/** @var HttpKernel $kernel */
$kernel = $app->make(HttpKernel::class);
$request = Request::capture();
$response = $kernel->handle($request);
$response->send();
$kernel->terminate($request, $response);
