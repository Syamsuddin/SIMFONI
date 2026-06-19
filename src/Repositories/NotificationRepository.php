<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Core\Database;

/**
 * Data access for the `notifications` table. ALL read/update queries are
 * OWNER-SCOPED: a user may only ever see or mutate their own notifications
 * (WHERE user_id = ?). The owner id always originates from UserContext,
 * never from raw request input.
 *
 * Authoritative columns (SCHEMA.sql):
 *   id, user_id, type['message'|'system'|'reminder'|'alert'],
 *   title, content, is_read, created_at, read_at.
 */
final class NotificationRepository
{
    public function __construct(private readonly Database $db)
    {
    }

    /**
     * Recent notifications for the owner, newest first.
     *
     * @return array<int,array<string,mixed>>
     */
    public function recent(int $uid, int $limit = 20): array
    {
        return $this->db->select(
            'SELECT id, type, title, content, is_read, created_at, read_at
               FROM notifications
              WHERE user_id = ?
              ORDER BY created_at DESC
              LIMIT ' . $this->limitClause($limit),
            [$uid]
        );
    }

    public function unreadCount(int $uid): int
    {
        $row = $this->db->selectOne(
            'SELECT COUNT(*) AS cnt
               FROM notifications
              WHERE user_id = ?
                AND is_read = 0',
            [$uid]
        );

        return $row === null ? 0 : (int) $row['cnt'];
    }

    /**
     * Mark one notification read; only succeeds when $uid owns it.
     * Returns affected row count.
     */
    public function markRead(int $id, int $uid): int
    {
        return $this->db->execute(
            'UPDATE notifications
                SET is_read = 1,
                    read_at = NOW()
              WHERE id = ?
                AND user_id = ?',
            [$id, $uid]
        );
    }

    /**
     * Mark every unread notification for the owner read.
     * Returns affected row count.
     */
    public function markAllRead(int $uid): int
    {
        return $this->db->execute(
            'UPDATE notifications
                SET is_read = 1,
                    read_at = NOW()
              WHERE user_id = ?
                AND is_read = 0',
            [$uid]
        );
    }

    /**
     * Build a bounded, integer-only LIMIT clause. LIMIT cannot be a bound
     * parameter under emulation-off PDO, so we cast to a safe positive int.
     */
    private function limitClause(int $limit): string
    {
        return (string) max(1, $limit);
    }
}
