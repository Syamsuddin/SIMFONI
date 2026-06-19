<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Core\Database;

/**
 * Data access for the `levels` table.
 *
 * Authoritative columns (SCHEMA.sql):
 *   id, nama_level.
 */
final class LevelRepository
{
    public function __construct(private readonly Database $db)
    {
    }

    /**
     * @return array<int,array<string,mixed>>
     */
    public function all(): array
    {
        return $this->db->select(
            'SELECT id, nama_level
               FROM levels
              ORDER BY id ASC'
        );
    }

    public function nameById(int $id): ?string
    {
        $row = $this->db->selectOne(
            'SELECT nama_level FROM levels WHERE id = ? LIMIT 1',
            [$id]
        );

        return $row === null ? null : (string) $row['nama_level'];
    }
}
