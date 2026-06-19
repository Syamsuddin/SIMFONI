<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Core\Database;

/**
 * Data access for the `login_logs` table.
 *
 * Authoritative columns (SCHEMA.sql):
 *   id, user_id, username, login_time, logout_time, ip_address,
 *   user_agent, status['success'|'failed'|'logout'], message.
 */
final class LoginLogRepository
{
    public function __construct(private readonly Database $db)
    {
    }

    public function recordLogin(int $uid, string $username, string $ip, string $ua): void
    {
        $this->db->execute(
            "INSERT INTO login_logs (user_id, username, login_time, ip_address, user_agent, status)
             VALUES (?, ?, NOW(), ?, ?, 'success')",
            [$uid, $username, $ip, $ua]
        );
    }

    /**
     * Stamp the logout time on the most recent successful login row that has
     * not yet been closed out.
     */
    public function recordLogout(int $uid): void
    {
        $this->db->execute(
            "UPDATE login_logs
                SET logout_time = NOW(),
                    status = 'logout'
              WHERE id = (
                    SELECT last_open.id FROM (
                        SELECT id
                          FROM login_logs
                         WHERE user_id = ?
                           AND logout_time IS NULL
                         ORDER BY login_time DESC
                         LIMIT 1
                    ) AS last_open
              )",
            [$uid]
        );
    }

    /**
     * Page of login/logout records, newest first, joined to the user's full name.
     *
     * @return array<int,array<string,mixed>>
     */
    public function paginate(int $limit = 20, int $offset = 0): array
    {
        return $this->db->select(
            'SELECT ll.id, ll.username, ll.login_time, ll.logout_time,
                    ll.ip_address, ll.user_agent, ll.status, ll.message,
                    u.nama_lengkap
               FROM login_logs ll
          LEFT JOIN users u ON u.id = ll.user_id
              ORDER BY ll.login_time DESC, ll.id DESC
              LIMIT ? OFFSET ?',
            [$limit, $offset]
        );
    }

    public function count(): int
    {
        $row = $this->db->selectOne('SELECT COUNT(*) AS n FROM login_logs');

        return (int) ($row['n'] ?? 0);
    }
}
