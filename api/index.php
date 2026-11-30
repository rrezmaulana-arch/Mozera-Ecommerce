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

// 2. Salin SQLite database yang sudah ter-seed jika belum ada atau versi deploy lebih baru
$sourceDb = __DIR__ . '/../database/database.sqlite';
$targetDb = '/tmp/database/database.sqlite';

if (file_exists($sourceDb) && (!file_exists($targetDb) || filemtime($sourceDb) > filemtime($targetDb))) {
    @copy($sourceDb, $targetDb);
}

// 3. Environment Variables untuk Vercel Serverless
// Jika APP_KEY / MIDTRANS_SERVER_KEY belum diset di Vercel (mode sandbox/preview),
// gunakan fallback ephemeral non-rahasia agar aplikasi tetap bisa dibuka tanpa hardcode secret di Git.
$isMidtransProd = strtolower((string) (getenv('MIDTRANS_IS_PRODUCTION') ?: ($_ENV['MIDTRANS_IS_PRODUCTION'] ?? 'false'))) === 'true';
$sandboxAppKey = 'base64:' . base64_encode(hash('sha256', __DIR__ . '|mozera-vercel-sandbox', true));

$defaults = [
    'APP_NAME' => 'MOZERA',
    'APP_ENV' => 'production',
    'APP_DEBUG' => 'false',
    'APP_KEY' => $sandboxAppKey,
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

if (! $isMidtransProd) {
    $defaults['MIDTRANS_SERVER_KEY'] = 'SB-Mid-server-SANDBOX-PLACEHOLDER';
    $defaults['MIDTRANS_CLIENT_KEY'] = 'SB-Mid-client-SANDBOX-PLACEHOLDER';
}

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
