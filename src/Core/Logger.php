<?php

declare(strict_types=1);

namespace App\Core;

/**
 * Tiny file logger.
 *
 * Writes one line per entry to storage/logs/app-YYYY-MM-DD.log. Never
 * throws to its callers: logging failures must not break the application.
 */
final class Logger
{
    private string $logDir;

    public function __construct(string $logDir)
    {
        $this->logDir = rtrim($logDir, '/');
    }

    /**
     * @param array<string, mixed> $ctx
     */
    public function log(string $level, string $msg, array $ctx = []): void
    {
        $level = strtoupper($level);
        $time  = date('Y-m-d H:i:s');
        $file  = $this->logDir . '/app-' . date('Y-m-d') . '.log';

        $context = '';
        if ($ctx !== []) {
            $encoded = json_encode($ctx, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PARTIAL_OUTPUT_ON_ERROR);
            $context = ' ' . ($encoded !== false ? $encoded : '[unencodable context]');
        }

        $line = sprintf('[%s] %s: %s%s%s', $time, $level, $msg, $context, PHP_EOL);

        $this->ensureDir();

        // Suppress I/O errors; logging must never fatal the request.
        @file_put_contents($file, $line, FILE_APPEND | LOCK_EX);
    }

    /**
     * @param array<string, mixed> $ctx
     */
    public function error(string $msg, array $ctx = []): void
    {
        $this->log('error', $msg, $ctx);
    }

    /**
     * @param array<string, mixed> $ctx
     */
    public function warning(string $msg, array $ctx = []): void
    {
        $this->log('warning', $msg, $ctx);
    }

    /**
     * @param array<string, mixed> $ctx
     */
    public function info(string $msg, array $ctx = []): void
    {
        $this->log('info', $msg, $ctx);
    }

    private function ensureDir(): void
    {
        if (!is_dir($this->logDir)) {
            @mkdir($this->logDir, 0775, true);
        }
    }
}
