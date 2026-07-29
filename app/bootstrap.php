<?php
/**
 * BellezaPro - Autoloader e Bootstrap
 */

require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../config/oauth.php';

spl_autoload_register(function ($class) {
    $prefixes = [
        'App\\' => __DIR__ . '/',
    ];

    foreach ($prefixes as $prefix => $baseDir) {
        $len = strlen($prefix);
        if (strncmp($prefix, $class, $len) !== 0) {
            continue;
        }
        $relative = substr($class, $len);
        $file = $baseDir . str_replace('\\', '/', $relative) . '.php';
        if (file_exists($file)) {
            require_once $file;
            return;
        }
    }
});

require_once __DIR__ . '/Helpers/functions.php';
require_once __DIR__ . '/Models/Entities.php';
