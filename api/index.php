<?php

declare(strict_types=1);

// Arahkan storage/cache writable ke /tmp karena filesystem Vercel read-only
$tmpStorage = '/tmp/laravel-storage';
foreach (
    [
        $tmpStorage . '/framework/cache/data',
        $tmpStorage . '/framework/sessions',
        $tmpStorage . '/framework/views',
        $tmpStorage . '/logs',
    ] as $dir
) {
    if (!is_dir($dir)) {
        mkdir($dir, 0777, true);
    }
}

$_ENV['APP_STORAGE'] = $tmpStorage;
$_SERVER['APP_STORAGE'] = $tmpStorage;
putenv("APP_STORAGE={$tmpStorage}");

$_ENV['VIEW_COMPILED_PATH'] = $tmpStorage . '/framework/views';
$_SERVER['VIEW_COMPILED_PATH'] = $tmpStorage . '/framework/views';
putenv("VIEW_COMPILED_PATH={$tmpStorage}/framework/views");

require __DIR__ . '/../public/index.php';