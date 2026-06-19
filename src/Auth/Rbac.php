<?php

declare(strict_types=1);

namespace App\Auth;

use App\Core\Kernel;

/**
 * Role-based menu/route filtering (ARCH_CONTRACTS §5).
 *
 * The menu tree lives in config/menu.php (the single source of navigation,
 * derived from MENU.md). An item is visible to a role when its `roles` list
 * contains the role value; parent items are kept when at least one descendant
 * is visible.
 */
final class Rbac
{
    /**
     * Return the menu tree filtered for the given role.
     *
     * @return array<int,array<string,mixed>>
     */
    public static function menuFor(Role $role): array
    {
        $menu = Kernel::config()->get('menu', []);
        if (!is_array($menu)) {
            return [];
        }

        /** @var array<int,array<string,mixed>> $menu */
        return self::filterItems($menu, $role->value);
    }

    /**
     * Whether the given role may access a route path declared in config/menu.php.
     *
     * Walks the (unfiltered) menu tree looking for an item whose `route`
     * matches and whose `roles` include the role. Returns false when no menu
     * item declares the route (deny-by-default for menu-driven routes).
     */
    public static function roleCanRoute(string $routePath, Role $role): bool
    {
        $menu = Kernel::config()->get('menu', []);
        if (!is_array($menu)) {
            return false;
        }

        $target = '/' . trim($routePath, '/');

        /** @var array<int,array<string,mixed>> $menu */
        return self::routeAllowed($menu, $target, $role->value);
    }

    /**
     * Recursively keep items whose `roles` include $roleValue. A branch with
     * children is retained when it (or any descendant) is visible.
     *
     * @param array<int,array<string,mixed>> $items
     * @return array<int,array<string,mixed>>
     */
    private static function filterItems(array $items, string $roleValue): array
    {
        $result = [];

        foreach ($items as $item) {
            if (!is_array($item)) {
                continue;
            }

            $roles = $item['roles'] ?? [];
            $selfVisible = is_array($roles) && in_array($roleValue, $roles, true);

            $children = $item['children'] ?? null;
            $filteredChildren = [];
            if (is_array($children) && $children !== []) {
                /** @var array<int,array<string,mixed>> $children */
                $filteredChildren = self::filterItems($children, $roleValue);
            }

            // Keep a leaf only if it is directly visible. Keep a branch if it is
            // directly visible OR has at least one visible descendant.
            if ($filteredChildren !== []) {
                $copy = $item;
                $copy['children'] = $filteredChildren;
                $result[] = $copy;
            } elseif ($selfVisible && !is_array($children)) {
                $result[] = $item;
            } elseif ($selfVisible && is_array($children) && $children === []) {
                $result[] = $item;
            }
        }

        return array_values($result);
    }

    /**
     * @param array<int,array<string,mixed>> $items
     */
    private static function routeAllowed(array $items, string $target, string $roleValue): bool
    {
        foreach ($items as $item) {
            if (!is_array($item)) {
                continue;
            }

            $route = isset($item['route']) ? '/' . trim((string) $item['route'], '/') : null;
            $roles = $item['roles'] ?? [];

            if ($route === $target && is_array($roles) && in_array($roleValue, $roles, true)) {
                return true;
            }

            $children = $item['children'] ?? null;
            if (is_array($children) && $children !== []) {
                /** @var array<int,array<string,mixed>> $children */
                if (self::routeAllowed($children, $target, $roleValue)) {
                    return true;
                }
            }
        }

        return false;
    }
}
