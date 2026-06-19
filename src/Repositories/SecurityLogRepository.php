<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Core\Database;

/**
 * Read access for the `security_logs` table (log viewer).
 *
 * Authoritative columns (SCHEMA.sql):
 *   id, user_id, event_type, event_details, ip_address, user_agent, created_at.
 *
 * Semua query prepared. Tidak ada interpolasi input ke SQL.
 */
final class SecurityLogRepository
{
    public function __construct(private readonly Database $db)
    {
    }

    /**
     * Page of security events, newest first, joined to the user's full name.
     * user_id is nullable (anonymous/system events), so the join is LEFT.
     *
     * @return array<int,array<string,mixed>>
     */
    public function paginate(int $limit = 20, int $offset = 0): array
    {
        return $this->db->select(
            'SELECT sl.id, sl.user_id, sl.event_type, sl.event_details,
                    sl.ip_address, sl.user_agent, sl.created_at,
                    u.username, u.nama_lengkap
               FROM security_logs sl
          LEFT JOIN users u ON u.id = sl.user_id
              ORDER BY sl.created_at DESC, sl.id DESC
              LIMIT ? OFFSET ?',
            [$limit, $offset]
        );
    }

    public function count(): int
    {
        $row = $this->db->selectOne('SELECT COUNT(*) AS n FROM security_logs');

        return (int) ($row['n'] ?? 0);
    }
}
