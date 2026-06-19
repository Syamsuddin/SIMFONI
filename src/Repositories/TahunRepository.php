<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Core\Database;

/**
 * Data access for the `tahun` table.
 *
 * Authoritative columns (SCHEMA.sql):
 *   id, nama_tahun varchar(4), aktif tinyint.
 *
 * Single-active invariant is enforced at the engine level by a UNIQUE generated
 * column (migration 0004: `aktif_unik` = IF(aktif=1,1,NULL)). Activating a year
 * therefore REQUIRES clearing all other active rows first (see activate()).
 *
 * Semua query prepared. Tidak ada interpolasi input ke SQL.
 */
final class TahunRepository
{
    public function __construct(private readonly Database $db)
    {
    }

    /**
     * The currently active year row, or null when none is flagged active.
     *
     * @return array<string,mixed>|null
     */
    public function active(): ?array
    {
        return $this->db->selectOne(
            'SELECT id, nama_tahun, aktif
               FROM tahun
              WHERE aktif = 1
              ORDER BY id DESC
              LIMIT 1'
        );
    }

    public function activeId(): ?int
    {
        $row = $this->active();

        return $row === null ? null : (int) $row['id'];
    }

    /**
     * @return array<int,array<string,mixed>>
     */
    public function paginate(int $limit = 20, int $offset = 0): array
    {
        return $this->db->select(
            'SELECT id, nama_tahun, aktif
               FROM tahun
              ORDER BY nama_tahun DESC
              LIMIT ? OFFSET ?',
            [$limit, $offset]
        );
    }

    public function count(): int
    {
        $row = $this->db->selectOne('SELECT COUNT(*) AS n FROM tahun');

        return (int) ($row['n'] ?? 0);
    }

    /**
     * @return array<string,mixed>|null
     */
    public function find(int $id): ?array
    {
        return $this->db->selectOne(
            'SELECT id, nama_tahun, aktif FROM tahun WHERE id = ? LIMIT 1',
            [$id]
        );
    }

    /** Cek duplikasi nama_tahun, boleh kecualikan satu id. */
    public function nameExists(string $nama, int $exceptId = 0): bool
    {
        $row = $this->db->selectOne(
            'SELECT id FROM tahun WHERE nama_tahun = ? AND id <> ? LIMIT 1',
            [$nama, $exceptId]
        );

        return $row !== null;
    }

    /** Tahun baru selalu dibuat nonaktif (aktif=0). */
    public function create(string $namaTahun): int
    {
        return $this->db->insert(
            'INSERT INTO tahun (nama_tahun, aktif) VALUES (?, 0)',
            [$namaTahun]
        );
    }

    public function update(int $id, string $namaTahun): int
    {
        return $this->db->execute(
            'UPDATE tahun SET nama_tahun = ? WHERE id = ?',
            [$namaTahun, $id]
        );
    }

    public function delete(int $id): int
    {
        return $this->db->execute('DELETE FROM tahun WHERE id = ?', [$id]);
    }

    /**
     * Activate a single year. The UNIQUE generated column (migration 0004) forbids
     * two rows with aktif=1, so we MUST clear every active row first (within one
     * transaction) before flagging the target row, otherwise the second UPDATE
     * would violate uq_tahun_aktif_unik.
     */
    public function activate(int $id): void
    {
        $this->db->transaction(function (Database $db) use ($id): void {
            $db->execute('UPDATE tahun SET aktif = 0 WHERE aktif = 1');
            $db->execute('UPDATE tahun SET aktif = 1 WHERE id = ?', [$id]);
        });
    }
}
