<?php

declare(strict_types=1);

namespace App\Core;

/**
 * Immutable-ish snapshot of the incoming HTTP request.
 *
 * Captured once from PHP superglobals at the start of the request lifecycle.
 * All scope-bearing values (opd_id/unit_id/user_id) MUST come from UserContext,
 * never from this object directly.
 */
final class Request
{
    /**
     * @param array<string,mixed> $query  $_GET
     * @param array<string,mixed> $body   $_POST
     * @param array<string,mixed> $files  $_FILES
     * @param array<string,string> $headers normalised header map (lower-case keys)
     * @param array<string,mixed> $server $_SERVER
     */
    public function __construct(
        private readonly array $query,
        private readonly array $body,
        private readonly array $files,
        private readonly array $headers,
        private readonly array $server,
    ) {
    }

    public static function capture(): self
    {
        return new self(
            $_GET,
            $_POST,
            $_FILES,
            self::captureHeaders($_SERVER),
            $_SERVER,
        );
    }

    /**
     * @param array<string,mixed> $server
     * @return array<string,string>
     */
    private static function captureHeaders(array $server): array
    {
        $headers = [];
        foreach ($server as $key => $value) {
            if (str_starts_with($key, 'HTTP_')) {
                $name = strtolower(str_replace('_', '-', substr($key, 5)));
                $headers[$name] = (string) $value;
            }
        }
        // Content-Type / Content-Length are not prefixed with HTTP_.
        if (isset($server['CONTENT_TYPE'])) {
            $headers['content-type'] = (string) $server['CONTENT_TYPE'];
        }
        if (isset($server['CONTENT_LENGTH'])) {
            $headers['content-length'] = (string) $server['CONTENT_LENGTH'];
        }

        return $headers;
    }

    /**
     * Effective HTTP method, honouring the `_method` override on POST requests
     * (POST -> PUT/DELETE/PATCH).
     */
    public function method(): string
    {
        $method = $this->rawMethod();
        if ($method === 'POST') {
            $override = $this->body['_method'] ?? null;
            if (is_string($override) && $override !== '') {
                $override = strtoupper($override);
                if (in_array($override, ['PUT', 'PATCH', 'DELETE'], true)) {
                    return $override;
                }
            }
        }

        return $method;
    }

    public function rawMethod(): string
    {
        $method = $this->server['REQUEST_METHOD'] ?? 'GET';

        return strtoupper((string) $method);
    }

    /**
     * Request path only: normalised, no query string, no base sub-directory,
     * with a single leading slash and no trailing slash (except root '/').
     */
    public function uri(): string
    {
        $raw = (string) ($this->server['REQUEST_URI'] ?? '/');
        $path = parse_url($raw, PHP_URL_PATH);
        if (!is_string($path) || $path === '') {
            $path = '/';
        }

        $path = rawurldecode($path);

        // Strip base sub-directory ONLY for a real front-controller SCRIPT_NAME
        // ending in ".php" (e.g. Apache subdir: /simfoni/index.php → base /simfoni).
        // The PHP built-in server sets SCRIPT_NAME to the full request path for
        // pretty URLs (no ".php"); in that case dirname() would wrongly truncate
        // multi-segment paths, so we must NOT strip.
        $scriptName = (string) ($this->server['SCRIPT_NAME'] ?? '');
        if (str_ends_with($scriptName, '.php')) {
            $base = str_replace('\\', '/', dirname($scriptName));
            if ($base !== '' && $base !== '/' && $base !== '.' && str_starts_with($path, $base)) {
                $path = substr($path, strlen($base));
            }
        }

        $path = '/' . ltrim($path, '/');
        if ($path !== '/') {
            $path = rtrim($path, '/');
            if ($path === '') {
                $path = '/';
            }
        }

        return $path;
    }

    public function get(string $k, mixed $d = null): mixed
    {
        return $this->query[$k] ?? $d;
    }

    public function post(string $k, mixed $d = null): mixed
    {
        return $this->body[$k] ?? $d;
    }

    /** POST first, then GET. */
    public function input(string $k, mixed $d = null): mixed
    {
        if (array_key_exists($k, $this->body)) {
            return $this->body[$k];
        }
        if (array_key_exists($k, $this->query)) {
            return $this->query[$k];
        }

        return $d;
    }

    /**
     * Merged input (GET overlaid by POST).
     *
     * @return array<string,mixed>
     */
    public function all(): array
    {
        return array_merge($this->query, $this->body);
    }

    /**
     * @param array<int,string> $keys
     * @return array<string,mixed>
     */
    public function only(array $keys): array
    {
        $all = $this->all();
        $out = [];
        foreach ($keys as $key) {
            if (array_key_exists($key, $all)) {
                $out[$key] = $all[$key];
            }
        }

        return $out;
    }

    /**
     * @return array<string,mixed>|null
     */
    public function file(string $k): ?array
    {
        $file = $this->files[$k] ?? null;

        return is_array($file) ? $file : null;
    }

    public function header(string $k): ?string
    {
        $key = strtolower($k);

        return $this->headers[$key] ?? null;
    }

    public function isAjax(): bool
    {
        $requestedWith = $this->header('x-requested-with');
        if ($requestedWith !== null && strtolower($requestedWith) === 'xmlhttprequest') {
            return true;
        }

        $accept = $this->header('accept');

        return $accept !== null && str_contains(strtolower($accept), 'application/json');
    }

    public function ip(): string
    {
        $ip = $this->server['REMOTE_ADDR'] ?? null;

        return is_string($ip) && $ip !== '' ? $ip : 'unknown';
    }

    public function userAgent(): string
    {
        return $this->header('user-agent') ?? 'unknown';
    }

    /** CSRF token from POST `_token` or the `X-CSRF-Token` header. */
    public function csrfToken(): ?string
    {
        $token = $this->post('_token');
        if (is_string($token) && $token !== '') {
            return $token;
        }

        $header = $this->header('x-csrf-token');

        return ($header !== null && $header !== '') ? $header : null;
    }
}
