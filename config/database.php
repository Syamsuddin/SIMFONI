<?php

declare(strict_types=1);

return [
    'host'    => env('DB_HOST', '127.0.0.1'),
    'port'    => (int) env('DB_PORT', 8889),
    'name'    => env('DB_NAME', 'simfoni'),
    'user'    => env('DB_USER', 'root'),
    'pass'    => env('DB_PASS', 'root'),
    'charset' => 'utf8mb4',
];
