<?php

declare(strict_types=1);

namespace App\Core;

use App\Middleware\AuthMiddleware;
use App\Middleware\CsrfMiddleware;
use App\Middleware\Middleware;
use App\Middleware\RoleMiddleware;

/**
 * Method + path router with {param} segments and a per-route middleware chain
 * (Csrf -> Auth -> Role -> controller), driven by route meta.
 *
 * Route entry format (see ARCH_CONTRACTS §7):
 *   ['method'=>'GET','path'=>'/users/{id}','handler'=>[Ctrl::class,'show'],
 *    'name'=>'users.show','auth'=>true,'roles'=>['ADMIN'],'csrf'=>true]
 */
final class Router
{
    /**
     * @param array<int,array<string,mixed>> $routes
     */
    public function __construct(
        private readonly array $routes,
        private readonly Kernel $kernel,
    ) {
    }

    public function dispatch(Request $req): Response
    {
        $method = $req->method();
        $uri = $req->uri();
        $pathMatchedButMethodNot = false;

        foreach ($this->routes as $route) {
            $routePath = (string) ($route['path'] ?? '');
            $params = $this->matchPath($routePath, $uri);
            if ($params === null) {
                continue;
            }

            $routeMethod = strtoupper((string) ($route['method'] ?? 'GET'));
            if ($routeMethod !== $method) {
                // HEAD may be served by a GET route.
                if (!($method === 'HEAD' && $routeMethod === 'GET')) {
                    $pathMatchedButMethodNot = true;
                    continue;
                }
            }

            return $this->runRoute($route, $req, $params);
        }

        // Method-not-allowed on an existing path is treated as 404 per §3.
        unset($pathMatchedButMethodNot);

        return $this->notFound();
    }

    /**
     * Run the controller wrapped in the route's middleware chain.
     *
     * @param array<string,mixed> $route
     * @param array<string,string> $params
     */
    private function runRoute(array $route, Request $req, array $params): Response
    {
        $core = function (Request $request) use ($route, $params): Response {
            return $this->invokeController($route, $request, $params);
        };

        $pipeline = $this->buildPipeline($route, $core);

        return $pipeline($req);
    }

    /**
     * Build the middleware chain. Order of execution: Csrf -> Auth -> Role.
     * Middlewares are layered so the outermost runs first.
     *
     * @param array<string,mixed> $route
     * @param callable(Request):Response $core
     * @return callable(Request):Response
     */
    private function buildPipeline(array $route, callable $core): callable
    {
        /** @var array<int,Middleware> $middlewares */
        $middlewares = [];

        if (!empty($route['csrf'])) {
            $middlewares[] = new CsrfMiddleware($this->kernel);
        }

        $roles = $route['roles'] ?? null;
        $needsAuth = !empty($route['auth']) || (is_array($roles) && $roles !== []);
        if ($needsAuth) {
            $middlewares[] = new AuthMiddleware($this->kernel);
        }

        if (is_array($roles) && $roles !== []) {
            $middlewares[] = new RoleMiddleware($this->kernel, $roles);
        }

        // Wrap from the innermost (last middleware) outward so that the array
        // order Csrf,Auth,Role becomes the execution order.
        $next = $core;
        foreach (array_reverse($middlewares) as $middleware) {
            $current = $next;
            $next = static function (Request $request) use ($middleware, $current): Response {
                return $middleware->handle($request, $current);
            };
        }

        return $next;
    }

    /**
     * Instantiate the controller and call its action.
     *
     * @param array<string,mixed> $route
     * @param array<string,string> $params
     */
    private function invokeController(array $route, Request $req, array $params): Response
    {
        $handler = $route['handler'] ?? null;
        if (!is_array($handler) || count($handler) !== 2) {
            return $this->notFound();
        }

        [$class, $action] = $handler;
        if (!is_string($class) || !is_string($action) || !class_exists($class)) {
            return $this->notFound();
        }

        $controller = new $class($this->kernel);
        $result = $controller->$action($req, $params);

        if ($result instanceof Response) {
            return $result;
        }

        return Response::html((string) $result);
    }

    /**
     * Match a route path (with {param} segments) against the request URI.
     *
     * @return array<string,string>|null  matched params, or null if no match
     */
    private function matchPath(string $routePath, string $uri): ?array
    {
        $routePath = '/' . trim($routePath, '/');
        if ($routePath === '/' && $uri === '/') {
            return [];
        }

        // Static fast-path.
        if (!str_contains($routePath, '{')) {
            return $routePath === $uri ? [] : null;
        }

        $names = [];
        $pattern = preg_replace_callback(
            '/\{([a-zA-Z_][a-zA-Z0-9_]*)\}/',
            static function (array $m) use (&$names): string {
                $names[] = $m[1];

                return '([^/]+)';
            },
            $routePath
        );

        if (!is_string($pattern)) {
            return null;
        }

        $regex = '#^' . $pattern . '$#';
        if (preg_match($regex, $uri, $matches) !== 1) {
            return null;
        }

        $params = [];
        foreach ($names as $i => $name) {
            $params[$name] = rawurldecode($matches[$i + 1] ?? '');
        }

        return $params;
    }

    private function notFound(): Response
    {
        $html = $this->kernel->view->render('errors/404', [], 'layouts/app');

        return Response::html($html, 404);
    }
}
