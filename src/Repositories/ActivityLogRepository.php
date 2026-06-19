<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Core\Database;

/**
 * Data access for the `activity_logs` table.
 *
 * Authoritative columns (SCHEMA.sql):
 *   id, user_id, username, menu_token, menu_label, module_path,
 *   ip_address, user_agent, access_time, session_id.
 */
final class ActivityLogRepository
{
    public function __construct(private readonly Database $db)
    {
    }

    /**
     * Record a navigation/access event. menu_token and menu_label are required
     * NOT NULL columns; the path maps to the nullable module_path column.
     */
    public function log(
        int $uid,
        string $username,
        ?string $path,
        string $ip,
        string $ua,
        string $sid
    ): void {
        $this->db->execute(
            'INSERT INTO activity_logs
                (user_id, username, menu_token, menu_label, module_path,
                 ip_address, user_agent, session_id, access_time)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, NOW())',
            [$uid, $username, '', '', $path, $ip, $ua, $sid]
        );
    }

    /**
     * Page of activity records, newest first, joined to the user's full name.
     *
     * @return array<int,array<string,mixed>>
     */
    public function paginate(int $limit = 20, int $offset = 0): array
    {
        return $this->db->select(
            'SELECT al.id, al.username, al.menu_label, al.module_path,
                    al.ip_address, al.user_agent, al.access_time,
                    u.nama_lengkap
               FROM activity_logs al
          LEFT JOIN users u ON u.id = al.user_id
              ORDER BY al.access_time DESC, al.id DESC
              LIMIT ? OFFSET ?',
            [$limit, $offset]
        );
    }

    public function count(): int
    {
        $row = $this->db->selectOne('SELECT COUNT(*) AS n FROM activity_logs');

        return (int) ($row['n'] ?? 0);
    }
}
