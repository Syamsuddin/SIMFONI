<?php

declare(strict_types=1);

/**
 * RBAC level map (level_id => Role enum value).
 *
 * Mirrors the Role enum (App\Auth\Role) and the `levels` table:
 *   1 = ADMIN, 2 = AUDITOR, 3 = PJ_UK, 4 = PJ_UP, 5 = PUBLIC.
 *
 * @return array{levels: array<int,string>}
 */
return [
    'levels' => [
        1 => 'ADMIN',
        2 => 'AUDITOR',
        3 => 'PJ_UK',
        4 => 'PJ_UP',
        5 => 'PUBLIC',
    ],
];
