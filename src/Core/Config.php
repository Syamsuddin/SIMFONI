<?php

declare(strict_types=1);

namespace App\Core;

/**
 * Configuration store.
 *
 * Loads every config/*.php file (each returning an array) into a store
 * keyed by the file's basename, and exposes dot-notation lookups such as
 * config('app.base_url') or config('database.host').
 */
final class Config
{
    /** @var array<string, mixed> */
    private array $items = [];

    public function __construct(string $configDir)
    {
        $dir = rtrim($configDir, '/');

        if (!is_dir($dir)) {
            return;
        }

        $files = glob($dir . '/*.php');
        if ($files === false) {
            return;
        }

        foreach ($files as $file) {
            $key   = basename($file, '.php');
            $value = require $file;

            if (is_array($value)) {
                $this->items[$key] = $value;
            }
        }
    }

    /**
     * Retrieve a value using dot notation (e.g. "app.session.lifetime").
     */
    public function get(string $key, mixed $default = null): mixed
    {
        if ($key === '') {
            return $default;
        }

        if (array_key_exists($key, $this->items)) {
            return $this->items[$key];
        }

        $segments = explode('.', $key);
        $value    = $this->items;

        foreach ($segments as $segment) {
            if (is_array($value) && array_key_exists($segment, $value)) {
                $value = $value[$segment];
            } else {
                return $default;
            }
        }

        return $value;
    }

    /**
     * @return array<string, mixed>
     */
    public function all(): array
    {
        return $this->items;
    }
}
