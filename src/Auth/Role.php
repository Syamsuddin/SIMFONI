<?php

declare(strict_types=1);

namespace App\Auth;

/**
 * Application role, derived from the user's `level_id` (ARCH_CONTRACTS §5).
 *
 * Level mapping (config/rbac.php is the source of truth for labels):
 *   1 = ADMIN, 2 = AUDITOR, 3 = PJ_UK, 4 = PJ_UP, everything else = PUBLIC.
 */
enum Role: string
{
    case ADMIN = 'ADMIN';
    case AUDITOR = 'AUDITOR';
    case PJ_UK = 'PJ_UK';
    case PJ_UP = 'PJ_UP';
    case PUBLIC = 'PUBLIC';

    /**
     * Resolve a Role from a numeric level id. Unknown ids degrade to PUBLIC.
     */
    public static function fromLevelId(int $id): self
    {
        return match ($id) {
            1 => self::ADMIN,
            2 => self::AUDITOR,
            3 => self::PJ_UK,
            4 => self::PJ_UP,
            default => self::PUBLIC,
        };
    }

    /**
     * The canonical level id backing this role.
     */
    public function levelId(): int
    {
        return match ($this) {
            self::ADMIN => 1,
            self::AUDITOR => 2,
            self::PJ_UK => 3,
            self::PJ_UP => 4,
            self::PUBLIC => 5,
        };
    }

    /**
     * Human-readable Indonesian label for the role.
     */
    public function label(): string
    {
        return match ($this) {
            self::ADMIN => 'Administrator',
            self::AUDITOR => 'Auditor',
            self::PJ_UK => 'Penanggung Jawab UK',
            self::PJ_UP => 'Penanggung Jawab UP',
            self::PUBLIC => 'Publik',
        };
    }
}
