<?php

declare(strict_types=1);

$storagePath = '/tmp/storage';
$bootstrapCachePath = $storagePath . '/bootstrap/cache';

$directories = [
    $storagePath . '/app/private',
    $storagePath . '/app/public',
    $storagePath . '/framework/cache/data',
    $storagePath . '/framework/sessions',
    $storagePath . '/framework/views',
    $storagePath . '/logs',
    $bootstrapCachePath,
];

foreach ($directories as $directory) {
    if (!is_dir($directory) && !mkdir($directory, 0755, true) && !is_dir($directory)) {
        throw new RuntimeException(sprintf('Directory "%s" was not created.', $directory));
    }
}

$runtimeEnv = [
    'APP_STORAGE' => $storagePath,
    'VIEW_COMPILED_PATH' => $storagePath . '/framework/views',
    'APP_PACKAGES_CACHE' => $bootstrapCachePath . '/packages.php',
    'APP_SERVICES_CACHE' => $bootstrapCachePath . '/services.php',
    'APP_CONFIG_CACHE' => $bootstrapCachePath . '/config.php',
    'APP_ROUTES_CACHE' => $bootstrapCachePath . '/routes-v7.php',
    'APP_EVENTS_CACHE' => $bootstrapCachePath . '/events.php',
];

foreach ($runtimeEnv as $key => $value) {
    $_ENV[$key] = $value;
    $_SERVER[$key] = $value;
    putenv("{$key}={$value}");
}

if (!getenv('LOG_CHANNEL') && empty($_ENV['LOG_CHANNEL']) && empty($_SERVER['LOG_CHANNEL'])) {
    $_ENV['LOG_CHANNEL'] = 'stderr';
    $_SERVER['LOG_CHANNEL'] = 'stderr';
    putenv('LOG_CHANNEL=stderr');
}

require __DIR__ . '/../public/index.php';
