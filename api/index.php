<?php

// SEMENTARA — hapus setelah masalah selesai
if (($_SERVER['REQUEST_URI'] ?? '') === '/__envcheck') {
    header('Content-Type: application/json');
    $key = getenv('APP_KEY') ?: '';
    $raw = str_starts_with($key, 'base64:') ? base64_decode(substr($key, 7), true) : $key;
    $out = [
        'APP_KEY_set' => $key !== '',
        'APP_KEY_valid' => $raw !== false && strlen($raw) === 32,
        'pdo_pgsql' => extension_loaded('pdo_pgsql'),
        'DB_CONNECTION_value' => getenv('DB_CONNECTION') ?: null,
    ];
    foreach (['APP_URL', 'DB_URL', 'DB_HOST', 'DB_DATABASE', 'DB_USERNAME', 'DB_PASSWORD', 'GOOGLE_CLIENT_ID', 'GOOGLE_CLIENT_SECRET', 'GOOGLE_REDIRECT_URI'] as $k) {
        $out[$k] = (getenv($k) !== false && getenv($k) !== '');
    }
    echo json_encode($out, JSON_PRETTY_PRINT);
    exit;
}

// Vercel: filesystem read-only kecuali /tmp
$forced = [
    'APP_CONFIG_CACHE' => '/tmp/config.php',
    'APP_EVENTS_CACHE' => '/tmp/events.php',
    'APP_PACKAGES_CACHE' => '/tmp/packages.php',
    'APP_ROUTES_CACHE' => '/tmp/routes.php',
    'APP_SERVICES_CACHE' => '/tmp/services.php',
    'VIEW_COMPILED_PATH' => '/tmp/storage/framework/views',
];

// Default aman untuk serverless
$defaults = [
    'SESSION_DRIVER' => 'cookie',
    'CACHE_STORE' => 'array',
    'LOG_CHANNEL' => 'stderr',
];

foreach ($forced as $k => $v) {
    putenv("$k=$v");
    $_ENV[$k] = $v;
    $_SERVER[$k] = $v;
}

foreach ($defaults as $k => $v) {
    if (getenv($k) === false) {
        putenv("$k=$v");
        $_ENV[$k] = $v;
        $_SERVER[$k] = $v;
    }
}

// Pastikan folder exist
foreach (['views', 'cache', 'sessions'] as $d) {
    @mkdir("/tmp/storage/framework/$d", 0777, true);
}
@mkdir('/tmp/storage/logs', 0777, true);

require __DIR__ . '/../public/index.php';
