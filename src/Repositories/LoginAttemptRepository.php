<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Core\Database;

/**
 * Data access for the `login_attempts` table (brute-force lockout).
 *
 * Authoritative columns (SCHEMA.sql):
 *   id, username, ip_address, user_agent, attempt_time, success.
 *
 * Lockout is scoped by username + ip_address (per ARCH_CONTRACTS M2 fix).
 */
final class LoginAttemptRepository
{
    public function __construct(private readonly Database $db)
    {
    }

    /**
     * Number of attempts recorded for this username+ip within the last
     * $sec seconds.
     */
    public function countRecent(string $username, string $ip, int $sec): int
    {
        // INTERVAL operand cannot be a bound parameter when prepare emulation
        // is disabled, so the value is cast to a safe non-negative integer and
        // inlined (never derived from user input — $sec is a server constant).
        $seconds = max(0, $sec);

        $row = $this->db->selectOne(
            'SELECT COUNT(*) AS cnt
               FROM login_attempts
              WHERE username = ?
                AND ip_address = ?
                AND attempt_time > (NOW() - INTERVAL ' . $seconds . ' SECOND)',
            [$username, $ip]
        );

        return $row === null ? 0 : (int) $row['cnt'];
    }

    public function record(string $username, string $ip, string $ua): void
    {
        $this->db->execute(
            'INSERT INTO login_attempts (username, ip_address, user_agent, attempt_time, success)
             VALUES (?, ?, ?, NOW(), 0)',
            [$username, $ip, $ua]
        );
    }

    public function clear(string $username, string $ip): void
    {
        $this->db->execute(
            'DELETE FROM login_attempts
              WHERE username = ?
                AND ip_address = ?',
            [$username, $ip]
        );
    }
}
