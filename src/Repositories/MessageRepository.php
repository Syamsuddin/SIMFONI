<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Core\Database;

/**
 * Data access for the `messages` table. ALL read/update queries are
 * OWNER-SCOPED: a recipient may only ever see or mutate their own messages
 * (WHERE recipient_id = ?). The owner id always originates from UserContext,
 * never from raw request input.
 *
 * Authoritative columns (SCHEMA.sql):
 *   id, sender_id, recipient_id, subject, content, is_read,
 *   created_at, read_at, updated_at. Sender name via JOIN users.
 */
final class MessageRepository
{
    public function __construct(private readonly Database $db)
    {
    }

    /**
     * Inbox for the owner ($uid = recipient), newest first, with sender name.
     *
     * @return array<int,array<string,mixed>>
     */
    public function inbox(int $uid, int $limit = 20): array
    {
        return $this->db->select(
            'SELECT m.id,
                    m.subject,
                    m.content,
                    m.is_read,
                    m.created_at,
                    m.read_at,
                    m.sender_id,
                    u.nama_lengkap AS sender_name,
                    u.photo_profile AS sender_photo
               FROM messages m
               JOIN users u ON u.id = m.sender_id
              WHERE m.recipient_id = ?
              ORDER BY m.created_at DESC
              LIMIT ' . $this->limitClause($limit),
            [$uid]
        );
    }

    public function unreadCount(int $uid): int
    {
        $row = $this->db->selectOne(
            'SELECT COUNT(*) AS cnt
               FROM messages
              WHERE recipient_id = ?
                AND is_read = 0',
            [$uid]
        );

        return $row === null ? 0 : (int) $row['cnt'];
    }

    /**
     * Fetch a single message owned by $uid, or null if it does not belong to
     * them (owner-scoped — prevents reading another user's message by id).
     *
     * @return array<string,mixed>|null
     */
    public function find(int $id, int $uid): ?array
    {
        return $this->db->selectOne(
            'SELECT m.id,
                    m.subject,
                    m.content,
                    m.is_read,
                    m.created_at,
                    m.read_at,
                    m.sender_id,
                    u.nama_lengkap AS sender_name,
                    u.photo_profile AS sender_photo
               FROM messages m
               JOIN users u ON u.id = m.sender_id
              WHERE m.id = ?
                AND m.recipient_id = ?
              LIMIT 1',
            [$id, $uid]
        );
    }

    /**
     * Mark a message read; only succeeds when $uid owns it.
     * Returns affected row count.
     */
    public function markRead(int $id, int $uid): int
    {
        return $this->db->execute(
            'UPDATE messages
                SET is_read = 1,
                    read_at = NOW()
              WHERE id = ?
                AND recipient_id = ?',
            [$id, $uid]
        );
    }

    /**
     * Persist a new message. Returns the new message id.
     */
    public function send(int $from, int $to, string $subj, string $content): int
    {
        return $this->db->insert(
            'INSERT INTO messages (sender_id, recipient_id, subject, content, is_read, created_at)
             VALUES (?, ?, ?, ?, 0, NOW())',
            [$from, $to, $subj, $content]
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
