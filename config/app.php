<?php

declare(strict_types=1);

return [
    'name'     => 'SIMFONI ARSIP',
    'base_url' => env('BASE_URL', 'http://localhost:8000'),
    'env'      => env('APP_ENV', 'production'),
    'debug'    => filter_var(env('APP_DEBUG', 'false'), FILTER_VALIDATE_BOOL),
    'timezone' => 'Asia/Makassar', // WITA
    'session'  => [
        'name'     => 'simfoni_session',
        'lifetime' => (int) env('SESSION_LIFETIME', 3600),
        'secure'   => filter_var(env('SESSION_SECURE', 'false'), FILTER_VALIDATE_BOOL),
        'samesite' => 'Lax',
    ],
    'uploads' => [
        'base' => BASE_PATH . '/storage/uploads',
    ],
];
