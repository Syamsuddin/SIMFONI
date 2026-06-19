<?php

declare(strict_types=1);

namespace App\Middleware;

use App\Core\Request;
use App\Core\Response;

/**
 * A middleware wraps the next handler in the request pipeline (ARCH_CONTRACTS
 * §4). It either short-circuits with its own Response or delegates to $next.
 */
interface Middleware
{
    /**
     * @param callable(Request):Response $next
     */
    public function handle(Request $req, callable $next): Response;
}
