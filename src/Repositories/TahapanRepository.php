<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Core\Database;

/**
 * Data access for the `tahapan` table (read-only here; dropdown source).
 *
 * Authoritative columns (SCHEMA.sql):
 *   id, nama_tahapan, kode_tahapan, deskripsi, urutan, is_active,
 *   workflow_type, access_roles, can_edit_answers, can_upload_files,
 *   can_add_notes, color_theme, icon, created_at, updated_at.
 *
 * Semua query prepared. Tidak ada interpolasi input ke SQL.
 */
final class TahapanRepository
{
    public function __construct(private readonly Database $db)
    {
    }

    /**
     * Daftar tahapan aktif untuk dropdown (id + nama_tahapan).
     *
     * @return array<int,array<string,mixed>>
     */
    public function all(): array
    {
        return $this->db->select(
            'SELECT id, nama_tahapan, kode_tahapan, urutan
               FROM tahapan
              WHERE is_active = 1
              ORDER BY urutan ASC, nama_tahapan ASC'
        );
    }

    /**
     * Cari satu tahapan; mengembalikan id + nama_tahapan untuk denormalisasi.
     *
     * @return array<string,mixed>|null
     */
    public function find(int $id): ?array
    {
        return $this->db->selectOne(
            'SELECT id, nama_tahapan FROM tahapan WHERE id = ? LIMIT 1',
            [$id]
        );
    }

    /** Apakah tahapan dengan id tersebut ada. */
    public function exists(int $id): bool
    {
        return $this->find($id) !== null;
    }
}
