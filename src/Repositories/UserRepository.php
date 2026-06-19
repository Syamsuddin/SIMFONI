<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Core\Database;

/**
 * Data access for the `users` table.
 *
 * Authoritative columns (SCHEMA.sql):
 *   id, username, password_hash, nama_lengkap, photo_profile,
 *   level_id, status['aktif'|'nonaktif'], created_at, updated_at.
 */
final class UserRepository
{
    public function __construct(private readonly Database $db)
    {
    }

    /**
     * @return array<string,mixed>|null
     */
    public function findByUsername(string $username): ?array
    {
        return $this->db->selectOne(
            'SELECT id, username, password_hash, nama_lengkap, photo_profile, level_id, status
               FROM users
              WHERE username = ?
              LIMIT 1',
            [$username]
        );
    }

    /**
     * @return array<string,mixed>|null
     */
    public function findById(int $id): ?array
    {
        return $this->db->selectOne(
            'SELECT id, username, password_hash, nama_lengkap, photo_profile, level_id, status
               FROM users
              WHERE id = ?
              LIMIT 1',
            [$id]
        );
    }

    /**
     * Only an account whose status is 'aktif' is returned.
     *
     * @return array<string,mixed>|null
     */
    public function findActiveByUsername(string $username): ?array
    {
        return $this->db->selectOne(
            "SELECT id, username, password_hash, nama_lengkap, photo_profile, level_id, status
               FROM users
              WHERE username = ?
                AND status = 'aktif'
              LIMIT 1",
            [$username]
        );
    }

    /**
     * Update an allowed subset of profile fields. Only whitelisted columns are
     * touched so callers can never inject arbitrary column names.
     *
     * @param array<string,mixed> $fields
     */
    public function updateProfile(int $id, array $fields): int
    {
        $allowed = ['nama_lengkap', 'photo_profile'];
        $sets = [];
        $params = [];

        foreach ($allowed as $column) {
            if (array_key_exists($column, $fields)) {
                $sets[] = "`{$column}` = ?";
                $params[] = $fields[$column];
            }
        }

        if ($sets === []) {
            return 0;
        }

        $params[] = $id;

        return $this->db->execute(
            'UPDATE users SET ' . implode(', ', $sets) . ' WHERE id = ?',
            $params
        );
    }

    public function updatePassword(int $id, string $hash): int
    {
        return $this->db->execute(
            'UPDATE users SET password_hash = ? WHERE id = ?',
            [$hash, $id]
        );
    }

    public function getPhoto(int $id): ?string
    {
        $row = $this->db->selectOne(
            'SELECT photo_profile FROM users WHERE id = ? LIMIT 1',
            [$id]
        );

        if ($row === null || $row['photo_profile'] === null) {
            return null;
        }

        return (string) $row['photo_profile'];
    }

    public function setPhoto(int $id, ?string $file): int
    {
        return $this->db->execute(
            'UPDATE users SET photo_profile = ? WHERE id = ?',
            [$file, $id]
        );
    }

    // --- Master/Admin CRUD ----------------------------------------------------

    /**
     * Halaman daftar pengguna + nama level (join levels).
     *
     * @return array<int,array<string,mixed>>
     */
    public function paginate(string $search = '', int $limit = 20, int $offset = 0): array
    {
        $where = '';
        $params = [];
        if ($search !== '') {
            $where = 'WHERE u.nama_lengkap LIKE ? OR u.username LIKE ?';
            $params[] = '%' . $search . '%';
            $params[] = '%' . $search . '%';
        }
        $params[] = $limit;
        $params[] = $offset;

        return $this->db->select(
            "SELECT u.id, u.username, u.nama_lengkap, u.level_id, u.status,
                    l.nama_level
               FROM users u
               LEFT JOIN levels l ON l.id = u.level_id
               {$where}
              ORDER BY u.nama_lengkap ASC
              LIMIT ? OFFSET ?",
            $params
        );
    }

    public function count(string $search = ''): int
    {
        if ($search !== '') {
            $row = $this->db->selectOne(
                'SELECT COUNT(*) AS n FROM users WHERE nama_lengkap LIKE ? OR username LIKE ?',
                ['%' . $search . '%', '%' . $search . '%']
            );
        } else {
            $row = $this->db->selectOne('SELECT COUNT(*) AS n FROM users');
        }

        return (int) ($row['n'] ?? 0);
    }

    public function createUser(string $username, string $hash, string $nama, int $levelId, string $status): int
    {
        return $this->db->insert(
            'INSERT INTO users (username, password_hash, nama_lengkap, level_id, status)
                  VALUES (?, ?, ?, ?, ?)',
            [$username, $hash, $nama, $levelId, $status]
        );
    }

    public function updateUser(int $id, string $username, string $nama, int $levelId, string $status): int
    {
        return $this->db->execute(
            'UPDATE users SET username = ?, nama_lengkap = ?, level_id = ?, status = ? WHERE id = ?',
            [$username, $nama, $levelId, $status, $id]
        );
    }

    public function deleteUser(int $id): int
    {
        return $this->db->execute('DELETE FROM users WHERE id = ?', [$id]);
    }

    /** Cek duplikasi username (case-insensitive), boleh kecualikan satu id. */
    public function usernameExists(string $username, int $exceptId = 0): bool
    {
        $row = $this->db->selectOne(
            'SELECT id FROM users WHERE LOWER(username) = LOWER(?) AND id <> ? LIMIT 1',
            [$username, $exceptId]
        );

        return $row !== null;
    }
}
