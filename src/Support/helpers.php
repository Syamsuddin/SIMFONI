<?php

declare(strict_types=1);

/**
 * Global helper functions (ARCH_CONTRACTS §6).
 *
 * Every function is guarded by function_exists so this file can be required
 * more than once safely (composer files-autoload + manual fallback). State is
 * read through the App\Core\Kernel static facade.
 */

use App\Auth\UserContext;
use App\Core\Csrf;
use App\Core\Kernel;
use App\Core\Response;
use App\Core\Session;

if (!function_exists('e')) {
    /**
     * Escape a value for safe HTML output (server-side escapeHtml equivalent).
     */
    function e(mixed $v): string
    {
        if ($v === null) {
            return '';
        }
        if (is_bool($v)) {
            return $v ? '1' : '';
        }

        return htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');
    }
}

if (!function_exists('config')) {
    /**
     * Read a config value via dot-notation.
     */
    function config(string $k, mixed $d = null): mixed
    {
        return Kernel::config()->get($k, $d);
    }
}

if (!function_exists('url')) {
    /**
     * Build an absolute application URL from base_url + path.
     */
    function url(string $p = ''): string
    {
        $base = rtrim((string) config('app.base_url', ''), '/');
        if ($p === '') {
            return $base === '' ? '/' : $base;
        }

        return $base . '/' . ltrim($p, '/');
    }
}

if (!function_exists('asset')) {
    /**
     * Build a URL to a static asset under /assets.
     */
    function asset(string $p): string
    {
        $base = rtrim((string) config('app.base_url', ''), '/');

        return $base . '/assets/' . ltrim($p, '/');
    }
}

if (!function_exists('session')) {
    function session(): Session
    {
        return Kernel::session();
    }
}

if (!function_exists('csrf')) {
    function csrf(): Csrf
    {
        return Kernel::csrf();
    }
}

if (!function_exists('csrf_token')) {
    function csrf_token(): string
    {
        return Kernel::csrf()->token();
    }
}

if (!function_exists('csrf_field')) {
    function csrf_field(): string
    {
        return Kernel::csrf()->field();
    }
}

if (!function_exists('auth')) {
    /**
     * The current authenticated user context, or null.
     */
    function auth(): ?UserContext
    {
        return Kernel::auth()->user();
    }
}

if (!function_exists('old')) {
    /**
     * Old input value from the previous request (validation redisplay),
     * already HTML-escaped for direct use in templates.
     */
    function old(string $k, string $d = ''): string
    {
        $old = Kernel::session()->oldInput();
        $value = $old[$k] ?? $d;

        return e($value);
    }
}

if (!function_exists('view')) {
    /**
     * Render a template (with default layout) into an HTML Response.
     *
     * @param array<string,mixed> $d
     */
    function view(string $t, array $d = []): Response
    {
        return Response::html(Kernel::view()->render($t, $d));
    }
}

if (!function_exists('partial')) {
    /**
     * Render a partial template and return its HTML.
     *
     * @param array<string,mixed> $d
     */
    function partial(string $n, array $d = []): string
    {
        return Kernel::view()->partial($n, $d);
    }
}

if (!function_exists('component')) {
    /**
     * Render a reusable component (templates/components/{n}).
     *
     * @param array<string,mixed> $d
     */
    function component(string $n, array $d = []): string
    {
        return Kernel::view()->partial('components/' . ltrim($n, '/'), $d);
    }
}

if (!function_exists('redirect')) {
    /**
     * Build a redirect Response to an application URL.
     */
    function redirect(string $to): Response
    {
        // Absolute URLs pass through untouched. Internal targets emit a
        // ROOT-RELATIVE Location so redirects follow the actual runtime host
        // (mis. saat dev port berbeda dari BASE_URL) — bukan terkunci ke
        // BASE_URL statis.
        if (str_starts_with($to, 'http://') || str_starts_with($to, 'https://')) {
            return Response::redirect($to);
        }

        return Response::redirect('/' . ltrim($to, '/'));
    }
}

if (!function_exists('active_menu')) {
    /**
     * Return 'active' when the current request URI matches the given route.
     */
    function active_menu(string $route): string
    {
        // Resolve current URI from the captured request path.
        $uri = $_SERVER['REQUEST_URI'] ?? '/';
        $path = parse_url((string) $uri, PHP_URL_PATH);
        $path = is_string($path) ? rawurldecode($path) : '/';
        $path = '/' . trim($path, '/');

        $target = '/' . trim($route, '/');
        if ($target === '/') {
            return $path === '/' ? 'active' : '';
        }

        return ($path === $target || str_starts_with($path, $target . '/')) ? 'active' : '';
    }
}

if (!function_exists('old_flash')) {
    /**
     * Read & remove a flash value set on the previous request.
     */
    function old_flash(string $k, mixed $d = null): mixed
    {
        return Kernel::session()->getFlash($k, $d);
    }
}

if (!function_exists('flash_messages')) {
    /**
     * Pull common flash message buckets (error/success/info/warning) for the
     * flash partial. Each present key is consumed (read-and-remove).
     *
     * @return array<string,string>
     */
    function flash_messages(): array
    {
        $session = Kernel::session();
        $messages = [];
        foreach (['error', 'success', 'info', 'warning'] as $type) {
            $value = $session->getFlash($type);
            if ($value !== null && $value !== '') {
                $messages[$type] = (string) $value;
            }
        }

        return $messages;
    }
}
