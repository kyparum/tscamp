<?php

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
