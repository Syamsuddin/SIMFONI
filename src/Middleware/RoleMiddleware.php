<?php

declare(strict_types=1);

namespace App\Middleware;

use App\Core\Kernel;
use App\Core\Request;
use App\Core\Response;

/**
 * Restrict a route to a set of role values (ARCH_CONTRACTS §4).
 *
 * Runs AFTER AuthMiddleware, so a user context is expected to exist; if the
 * user's role string is not in the allowed list, forbidden AJAX requests get a
 * 403 JSON envelope and normal requests render the 403 error page.
 */
final class RoleMiddleware implements Middleware
{
    /**
     * @param array<int,string> $roles Allowed role values (e.g. ['ADMIN']).
     */
    public function __construct(
        private readonly Kernel $kernel,
        private readonly array $roles,
    ) {
    }

    public function handle(Request $req, callable $next): Response
    {
        $user = $this->kernel->auth->user();
        $roleValue = $user?->role->value;

        if ($roleValue === null || !in_array($roleValue, $this->roles, true)) {
            if ($req->isAjax()) {
                return Response::json(['success' => false, 'error' => 'Akses ditolak'], 403);
            }

            $html = $this->kernel->view->render('errors/403', [], 'layouts/app');

            return Response::html($html, 403);
        }

        return $next($req);
    }
}
