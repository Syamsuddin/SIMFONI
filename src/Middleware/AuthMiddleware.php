<?php

declare(strict_types=1);

namespace App\Middleware;

use App\Core\Kernel;
use App\Core\Request;
use App\Core\Response;

/**
 * Require an authenticated session (ARCH_CONTRACTS §4).
 *
 * Unauthenticated AJAX requests get a 401 JSON envelope; normal requests are
 * redirected to the login page.
 */
final class AuthMiddleware implements Middleware
{
    public function __construct(private readonly Kernel $kernel)
    {
    }

    public function handle(Request $req, callable $next): Response
    {
        if ($this->kernel->auth->user() === null) {
            if ($req->isAjax()) {
                return Response::json(['success' => false, 'error' => 'Tidak terautentikasi'], 401);
            }

            // Root-relative agar redirect mengikuti host runtime (lihat helper redirect()).
            return Response::redirect('/login');
        }

        return $next($req);
    }
}
