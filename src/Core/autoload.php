<?php

declare(strict_types=1);

/**
 * Manual PSR-4 autoloader (composer-less fallback).
 *
 * Maps the "App\" namespace prefix to the project's src/ directory and
 * loads the global helper functions. Used by public/index.php only when
 * vendor/autoload.php is absent, so the application boots with ZERO
 * vendor dependencies.
 */

spl_autoload_register(static function (string $class): void {
    $prefix  = 'App\\';
    $baseDir = __DIR__ . '/../'; // .../src/

    $len = strlen($prefix);
    if (strncmp($class, $prefix, $len) !== 0) {
        return; // not our namespace; let other autoloaders try
    }

    $relativeClass = substr($class, $len);
    $relativePath  = str_replace('\\', '/', $relativeClass) . '.php';
    $file          = $baseDir . $relativePath;

    if (is_file($file)) {
        require $file;
    }
});

// Ensure the global env() function is available immediately. It is defined in
// Env.php (a global-namespace block) and is needed by config/*.php, which can
// be required before App\Core\Env is otherwise autoloaded.
require_once __DIR__ . '/Env.php';

// Global helper functions (e(), url(), csrf_field(), auth(), ...).
$helpers = __DIR__ . '/../Support/helpers.php';
if (is_file($helpers)) {
    require_once $helpers;
}
