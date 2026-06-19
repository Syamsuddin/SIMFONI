<?php

declare(strict_types=1);

namespace App\Middleware;

use App\Core\Kernel;
use App\Core\Request;
use App\Core\Response;

/**
 * Verify the CSRF token on state-changing requests (ARCH_CONTRACTS §4).
 *
 * Safe/idempotent methods (GET, HEAD, OPTIONS) are skipped. On a missing or
 * invalid token, AJAX requests receive a 419 JSON envelope and normal requests
 * render the 419 error page.
 */
final class CsrfMiddleware implements Middleware
{
    /** Methods that never change state and therefore bypass CSRF checks. */
    private const SAFE_METHODS = ['GET', 'HEAD', 'OPTIONS'];

    public function __construct(private readonly Kernel $kernel)
    {
    }

    public function handle(Request $req, callable $next): Response
    {
        if (in_array($req->method(), self::SAFE_METHODS, true)) {
            return $next($req);
        }

        if (!$this->kernel->csrf->verify($req->csrfToken())) {
            if ($req->isAjax()) {
                return Response::json(
                    ['success' => false, 'error' => 'Sesi keamanan kedaluwarsa. Muat ulang halaman.'],
                    419
                );
            }

            $html = $this->kernel->view->render('errors/419', [], 'layouts/app');

            return Response::html($html, 419);
        }

        return $next($req);
    }
}
