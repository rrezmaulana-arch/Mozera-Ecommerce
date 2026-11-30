<?php

// 1. Setup temporary writable directories for Vercel Serverless
$tmpDirs = [
    '/tmp/storage/framework/views',
    '/tmp/storage/framework/cache/data',
    '/tmp/storage/framework/cache',
    '/tmp/storage/framework/sessions',
    '/tmp/storage/logs',
    '/tmp/database',
];

foreach ($tmpDirs as $dir) {
    if (!is_dir($dir)) {
        @mkdir($dir, 0755, true);
    }
}

// 2. Salin SQLite database yang sudah ter-seed jika belum ada di /tmp
$sourceDb = __DIR__ . '/../database/database.sqlite';
$targetDb = '/tmp/database/database.sqlite';

if (file_exists($sourceDb) && !file_exists($targetDb)) {
    @copy($sourceDb, $targetDb);
}

// 3. Environment Variables untuk Vercel Serverless
$defaults = [
    'APP_NAME' => 'MOZERA',
    'APP_ENV' => 'production',
    'APP_DEBUG' => 'false',
    'DB_CONNECTION' => 'sqlite',
    'DB_DATABASE' => file_exists($targetDb) ? $targetDb : (file_exists($sourceDb) ? $sourceDb : ':memory:'),
    'SESSION_DRIVER' => 'cookie',
    'CACHE_STORE' => 'array',
    'LOG_CHANNEL' => 'stderr',
    'MIDTRANS_IS_PRODUCTION' => 'false',
    'VIEW_COMPILED_PATH' => '/tmp/storage/framework/views',
    'APP_STORAGE' => '/tmp/storage',
    'APP_SERVICES_CACHE' => '/tmp/storage/framework/cache/services.php',
    'APP_PACKAGES_CACHE' => '/tmp/storage/framework/cache/packages.php',
    'APP_CONFIG_CACHE' => '/tmp/storage/framework/cache/config.php',
    'APP_ROUTES_CACHE' => '/tmp/storage/framework/cache/routes.php',
    'APP_EVENTS_CACHE' => '/tmp/storage/framework/cache/events.php',
];

foreach ($defaults as $k => $v) {
    if (!getenv($k) && !isset($_ENV[$k])) {
        putenv("{$k}={$v}");
        $_ENV[$k] = $v;
        $_SERVER[$k] = $v;
    }
}

try {
    require __DIR__ . '/../public/index.php';
} catch (\Throwable $e) {
    http_response_code(500);
    error_log('Laravel startup failed. ' . $e->getMessage());
    echo 'Layanan toko sedang tidak tersedia.';
}
