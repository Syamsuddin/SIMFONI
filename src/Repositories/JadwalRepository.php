<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Core\Database;

/**
 * Data access for the `jadwal_evaluasi` table.
 *
 * Authoritative columns (SCHEMA.sql):
 *   id, tahun_id (NOT NULL), tahapan_id (nullable), tahapan (varchar NOT NULL,
 *   denormalised stage name), mulai (date NOT NULL), selesai (date NOT NULL),
 *   aktif (tinyint, default 1).
 *
 * `tahapan` (name) disimpan denormalised mengikuti skema; controller
 * mengisinya dari TahapanRepository agar konsisten dengan tahapan_id.
 *
 * Semua query prepared. Tidak ada interpolasi input ke SQL.
 */
final class JadwalRepository
{
    public function __construct(private readonly Database $db)
    {
    }

    /**
     * Daftar jadwal dengan nama tahun + nama tahapan ter-join.
     *
     * @return array<int,array<string,mixed>>
     */
    public function paginate(string $search = '', int $limit = 20, int $offset = 0): array
    {
        $where = '';
        $params = [];
        if ($search !== '') {
            $where = 'WHERE j.tahapan LIKE ? OR t.nama_tahun LIKE ? OR th.nama_tahapan LIKE ?';
            $like = '%' . $search . '%';
            $params[] = $like;
            $params[] = $like;
            $params[] = $like;
        }
        $params[] = $limit;
        $params[] = $offset;

        return $this->db->select(
            "SELECT j.id, j.tahun_id, j.tahapan_id, j.tahapan, j.mulai, j.selesai, j.aktif,
                    t.nama_tahun,
                    COALESCE(th.nama_tahapan, j.tahapan) AS nama_tahapan
               FROM jadwal_evaluasi j
               JOIN tahun t ON t.id = j.tahun_id
          LEFT JOIN tahapan th ON th.id = j.tahapan_id
               {$where}
              ORDER BY t.nama_tahun DESC, j.mulai ASC
              LIMIT ? OFFSET ?",
            $params
        );
    }

    public function count(string $search = ''): int
    {
        if ($search !== '') {
            $like = '%' . $search . '%';
            $row = $this->db->selectOne(
                'SELECT COUNT(*) AS n
                   FROM jadwal_evaluasi j
                   JOIN tahun t ON t.id = j.tahun_id
              LEFT JOIN tahapan th ON th.id = j.tahapan_id
                  WHERE j.tahapan LIKE ? OR t.nama_tahun LIKE ? OR th.nama_tahapan LIKE ?',
                [$like, $like, $like]
            );
        } else {
            $row = $this->db->selectOne('SELECT COUNT(*) AS n FROM jadwal_evaluasi');
        }

        return (int) ($row['n'] ?? 0);
    }

    /**
     * @return array<string,mixed>|null
     */
    public function find(int $id): ?array
    {
        return $this->db->selectOne(
            'SELECT id, tahun_id, tahapan_id, tahapan, mulai, selesai, aktif
               FROM jadwal_evaluasi
              WHERE id = ?
              LIMIT 1',
            [$id]
        );
    }

    /**
     * @return array<int,array<string,mixed>>
     */
    public function all(): array
    {
        return $this->db->select(
            'SELECT j.id, j.tahun_id, j.tahapan_id, j.tahapan, j.mulai, j.selesai, j.aktif,
                    t.nama_tahun,
                    COALESCE(th.nama_tahapan, j.tahapan) AS nama_tahapan
               FROM jadwal_evaluasi j
               JOIN tahun t ON t.id = j.tahun_id
          LEFT JOIN tahapan th ON th.id = j.tahapan_id
              ORDER BY t.nama_tahun DESC, j.mulai ASC'
        );
    }

    public function create(
        int $tahunId,
        ?int $tahapanId,
        string $tahapan,
        string $mulai,
        string $selesai,
        int $aktif = 1
    ): int {
        return $this->db->insert(
            'INSERT INTO jadwal_evaluasi (tahun_id, tahapan_id, tahapan, mulai, selesai, aktif)
                  VALUES (?, ?, ?, ?, ?, ?)',
            [$tahunId, $tahapanId, $tahapan, $mulai, $selesai, $aktif]
        );
    }

    public function update(
        int $id,
        int $tahunId,
        ?int $tahapanId,
        string $tahapan,
        string $mulai,
        string $selesai,
        int $aktif = 1
    ): int {
        return $this->db->execute(
            'UPDATE jadwal_evaluasi
                SET tahun_id = ?, tahapan_id = ?, tahapan = ?, mulai = ?, selesai = ?, aktif = ?
              WHERE id = ?',
            [$tahunId, $tahapanId, $tahapan, $mulai, $selesai, $aktif, $id]
        );
    }

    public function delete(int $id): int
    {
        return $this->db->execute('DELETE FROM jadwal_evaluasi WHERE id = ?', [$id]);
    }

    /** Apakah tahun dengan id tersebut ada (validasi FK). */
    public function tahunExists(int $id): bool
    {
        $row = $this->db->selectOne('SELECT id FROM tahun WHERE id = ? LIMIT 1', [$id]);

        return $row !== null;
    }

    /**
     * Daftar tahun untuk dropdown (id + nama_tahun + aktif).
     *
     * `TahunRepository` tidak menyediakan all(); query langsung di sini
     * memakai hanya kolom nyata dari SCHEMA.sql.
     *
     * @return array<int,array<string,mixed>>
     */
    public function tahunOptions(): array
    {
        return $this->db->select(
            'SELECT id, nama_tahun, aktif FROM tahun ORDER BY nama_tahun DESC'
        );
    }
}
