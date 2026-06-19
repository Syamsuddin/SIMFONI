<?php

declare(strict_types=1);

namespace App\Core;

use Throwable;

/**
 * Global error / exception / shutdown handler.
 *
 * On any uncaught error it logs full detail via Logger, then renders a
 * safe response to the client: full detail only when debug mode is on,
 * otherwise a generic HTML errors/500 page (or generic JSON for AJAX).
 * The stack trace is NEVER leaked to clients in non-debug mode.
 */
final class ErrorHandler
{
    private static ?Logger $logger = null;
    private static bool $debug = false;
    private static bool $registered = false;

    public static function register(Logger $logger, bool $debug): void
    {
        self::$logger = $logger;
        self::$debug  = $debug;

        if (self::$registered) {
            return;
        }
        self::$registered = true;

        error_reporting(E_ALL);
        ini_set('display_errors', $debug ? '1' : '0');
        ini_set('log_errors', '1');

        set_error_handler([self::class, 'handleError']);
        set_exception_handler([self::class, 'handleException']);
        register_shutdown_function([self::class, 'handleShutdown']);
    }

    /**
     * Convert PHP errors into ErrorException so they flow through the
     * exception handler. Honours the error-suppression operator.
     */
    public static function handleError(int $severity, string $message, string $file = '', int $line = 0): bool
    {
        if (!(error_reporting() & $severity)) {
            return false; // suppressed with @ or excluded by error_reporting
        }

        throw new \ErrorException($message, 0, $severity, $file, $line);
    }

    public static function handleException(Throwable $e): void
    {
        self::$logger?->error($e->getMessage(), [
            'exception' => $e::class,
            'file'      => $e->getFile(),
            'line'      => $e->getLine(),
            'trace'     => $e->getTraceAsString(),
        ]);

        self::renderError($e);
    }

    public static function handleShutdown(): void
    {
        $error = error_get_last();
        if ($error === null) {
            return;
        }

        $fatal = E_ERROR | E_PARSE | E_CORE_ERROR | E_COMPILE_ERROR | E_USER_ERROR;
        if (($error['type'] & $fatal) === 0) {
            return;
        }

        $e = new \ErrorException(
            $error['message'],
            0,
            $error['type'],
            $error['file'] ?? '',
            (int) ($error['line'] ?? 0)
        );

        self::$logger?->error('Fatal error: ' . $error['message'], [
            'file' => $error['file'] ?? '',
            'line' => $error['line'] ?? 0,
        ]);

        self::renderError($e);
    }

    private static function renderError(Throwable $e): void
    {
        if (headers_sent()) {
            // Cannot alter status/headers; emit minimal notice only in debug.
            if (self::$debug) {
                echo self::debugBlock($e);
            }
            return;
        }

        http_response_code(500);

        if (self::isAjax()) {
            header('Content-Type: application/json; charset=UTF-8');
            $payload = ['success' => false, 'error' => 'Terjadi kesalahan sistem.'];
            if (self::$debug) {
                $payload['debug'] = [
                    'message' => $e->getMessage(),
                    'file'    => $e->getFile(),
                    'line'    => $e->getLine(),
                ];
            }
            echo json_encode($payload, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
            return;
        }

        header('Content-Type: text/html; charset=UTF-8');

        if (self::$debug) {
            echo self::debugPage($e);
            return;
        }

        echo self::renderFriendlyPage();
    }

    private static function renderFriendlyPage(): string
    {
        // Prefer the application's themed error template when the kernel is
        // booted; fall back to inline HTML if the view layer is unavailable.
        try {
            if (Kernel::hasInstance()) {
                return Kernel::view()->render('errors/500', [], 'layouts/app');
            }
        } catch (Throwable) {
            // Ignore and use the inline fallback below.
        }

        return self::inlinePage(
            '500 — Kesalahan Sistem',
            'Terjadi kesalahan sistem. Silakan coba lagi beberapa saat lagi.'
        );
    }

    private static function debugPage(Throwable $e): string
    {
        $title = self::escape($e::class);
        $body  = self::debugBlock($e);

        return '<!doctype html><html lang="id"><head><meta charset="utf-8">'
            . '<meta name="viewport" content="width=device-width, initial-scale=1">'
            . '<title>' . $title . '</title>'
            . '<style>body{font-family:system-ui,Segoe UI,Roboto,Arial,sans-serif;background:#0f172a;color:#e2e8f0;margin:0;padding:2rem}'
            . 'h1{color:#fca5a5;font-size:1.25rem}pre{background:#1e293b;padding:1rem;border-radius:8px;overflow:auto;color:#cbd5e1}'
            . 'code{color:#fbbf24}</style></head><body>' . $body . '</body></html>';
    }

    private static function debugBlock(Throwable $e): string
    {
        return '<h1>' . self::escape($e::class) . '</h1>'
            . '<p><strong>' . self::escape($e->getMessage()) . '</strong></p>'
            . '<p><code>' . self::escape($e->getFile()) . ':' . $e->getLine() . '</code></p>'
            . '<pre>' . self::escape($e->getTraceAsString()) . '</pre>';
    }

    private static function inlinePage(string $title, string $message): string
    {
        return '<!doctype html><html lang="id"><head><meta charset="utf-8">'
            . '<meta name="viewport" content="width=device-width, initial-scale=1">'
            . '<title>' . self::escape($title) . '</title>'
            . '<style>body{font-family:system-ui,Segoe UI,Roboto,Arial,sans-serif;background:#e0f7fa;color:#012238;'
            . 'display:flex;min-height:100vh;align-items:center;justify-content:center;margin:0}'
            . '.box{background:#fff;border-radius:15px;box-shadow:0 12px 32px rgba(0,0,0,.2);padding:2.5rem 3rem;max-width:560px;text-align:center}'
            . 'h1{margin:0 0 .5rem;font-size:1.5rem}</style></head><body>'
            . '<div class="box"><h1>' . self::escape($title) . '</h1><p>' . self::escape($message) . '</p></div>'
            . '</body></html>';
    }

    private static function isAjax(): bool
    {
        $xrw = $_SERVER['HTTP_X_REQUESTED_WITH'] ?? '';
        if (strtolower($xrw) === 'xmlhttprequest') {
            return true;
        }

        $accept = $_SERVER['HTTP_ACCEPT'] ?? '';
        return str_contains(strtolower($accept), 'application/json');
    }

    private static function escape(string $value): string
    {
        return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
    }
}
