<?php

declare(strict_types=1);

use App\Core\Kernel;
use App\Core\Request;

define('BASE_PATH', dirname(__DIR__));

// Built-in server: serahkan file statis yang benar2 ada ke server
if (PHP_SAPI === 'cli-server') {
    $file = __DIR__ . parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
    if (is_file($file)) {
        return false;
    }
}

// Autoload: composer bila ada, jika tidak pakai autoloader manual PSR-4
if (is_file(BASE_PATH . '/vendor/autoload.php')) {
    require BASE_PATH . '/vendor/autoload.php';
} else {
    require BASE_PATH . '/src/Core/autoload.php';
}

$kernel = Kernel::boot(BASE_PATH);
$kernel->run();
