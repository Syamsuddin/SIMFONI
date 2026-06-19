<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Core\Database;

/**
 * Data access for the `user_opd_assignments` table.
 *
 * Authoritative columns (SCHEMA.sql):
 *   id, user_id, opd_id,
 *   role_in_opd['auditor'|'penanggungjawab_uk'|'penanggungjawab_up'],
 *   up_id, tahun_id, created_at, updated_at.
 */
final class AssignmentRepository
{
    public function __construct(private readonly Database $db)
    {
    }

    /**
     * All assignment rows for a user in a given year, joined with the OPD name.
     *
     * @return array<int,array<string,mixed>>
     */
    public function forUser(int $userId, int $tahunId): array
    {
        return $this->db->select(
            'SELECT a.id,
                    a.user_id,
                    a.opd_id,
                    a.role_in_opd,
                    a.up_id,
                    a.tahun_id,
                    o.nama_opd,
                    o.singkatan
               FROM user_opd_assignments a
               JOIN opd o ON o.id = a.opd_id
              WHERE a.user_id = ?
                AND a.tahun_id = ?
              ORDER BY o.nama_opd ASC',
            [$userId, $tahunId]
        );
    }

    /**
     * Distinct OPD ids assigned to a user in the given year.
     *
     * @return array<int,int>
     */
    public function opdIdsForUser(int $userId, int $tahunId): array
    {
        $rows = $this->db->select(
            'SELECT DISTINCT opd_id
               FROM user_opd_assignments
              WHERE user_id = ?
                AND tahun_id = ?',
            [$userId, $tahunId]
        );

        return array_map(static fn (array $r): int => (int) $r['opd_id'], $rows);
    }
}
