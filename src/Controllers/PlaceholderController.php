<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Kernel;
use App\Core\Request;
use App\Core\Response;

/**
 * Placeholder for module routes that exist in the navigation (config/menu.php)
 * but whose feature controllers are not yet built (ARCH_CONTRACTS §10).
 *
 * Renders templates/pages/errors/coming_soon with the requested module label so
 * the navbar stays fully functional while RBAC is still enforced by the route
 * meta (the Router applies the route's 'roles' before reaching this action).
 */
final class PlaceholderController
{
    public function __construct(private readonly Kernel $k)
    {
    }

    public function comingSoon(Request $req, array $params = []): Response|string
    {
        $label = $this->resolveLabel($req->uri());

        return $this->k->view->render('pages/errors/coming_soon', [
            'title' => $label,
            'label' => $label,
        ]);
    }

    /**
     * Find the human-readable label for the requested route by walking the
     * menu tree (the single source of truth). Falls back to a humanized form
     * of the URI path when no menu entry declares it.
     */
    private function resolveLabel(string $uri): string
    {
        $menu = $this->k->config->get('menu', []);
        if (is_array($menu)) {
            /** @var array<int,array<string,mixed>> $menu */
            $label = $this->findLabel($menu, '/' . trim($uri, '/'));
            if ($label !== null) {
                return $label;
            }
        }

        return $this->humanize($uri);
    }

    /**
     * @param array<int,array<string,mixed>> $items
     */
    private function findLabel(array $items, string $target): ?string
    {
        foreach ($items as $item) {
            if (!is_array($item)) {
                continue;
            }

            if (isset($item['route'])) {
                $route = '/' . trim((string) $item['route'], '/');
                if ($route === $target && isset($item['label'])) {
                    return (string) $item['label'];
                }
            }

            $children = $item['children'] ?? null;
            if (is_array($children) && $children !== []) {
                /** @var array<int,array<string,mixed>> $children */
                $found = $this->findLabel($children, $target);
                if ($found !== null) {
                    return $found;
                }
            }
        }

        return null;
    }

    /**
     * Turn a route path into a readable label, e.g. "/uk/evaluasi-mandiri"
     * → "Uk Evaluasi Mandiri".
     */
    private function humanize(string $uri): string
    {
        $clean = trim($uri, '/');
        if ($clean === '') {
            return 'Modul';
        }

        $words = preg_split('/[\/\-_]+/', $clean) ?: [];
        $words = array_map(static fn (string $w): string => ucfirst($w), $words);

        return implode(' ', $words);
    }
}
