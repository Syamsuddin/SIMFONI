<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Core\Database;

/**
 * Data access for the `opd` table.
 *
 * Authoritative columns (SCHEMA.sql):
 *   id, nama_opd, singkatan, alamat, updated_at.
 *
 * Semua query prepared. Tidak ada interpolasi input ke SQL.
 */
final class OpdRepository
{
    public function __construct(private readonly Database $db)
    {
    }

    /** Daftar ringkas untuk dropdown (id + nama). */
    public function all(): array
    {
        return $this->db->select(
            'SELECT id, nama_opd, singkatan FROM opd ORDER BY nama_opd ASC'
        );
    }

    /**
     * Halaman daftar OPD + jumlah unit kearsipan/pengolah per OPD.
     *
     * @return array<int,array<string,mixed>>
     */
    public function paginate(string $search = '', int $limit = 20, int $offset = 0): array
    {
        $where = '';
        $params = [];
        if ($search !== '') {
            $where = 'WHERE o.nama_opd LIKE ? OR o.singkatan LIKE ?';
            $params[] = '%' . $search . '%';
            $params[] = '%' . $search . '%';
        }
        $params[] = $limit;
        $params[] = $offset;

        return $this->db->select(
            "SELECT o.id, o.nama_opd, o.singkatan, o.alamat,
                    (SELECT COUNT(*) FROM unit_kearsipan uk WHERE uk.opd_id = o.id) AS jumlah_uk,
                    (SELECT COUNT(*) FROM unit_pengolah up WHERE up.opd_id = o.id) AS jumlah_up
               FROM opd o
               {$where}
              ORDER BY o.nama_opd ASC
              LIMIT ? OFFSET ?",
            $params
        );
    }

    public function count(string $search = ''): int
    {
        if ($search !== '') {
            $row = $this->db->selectOne(
                'SELECT COUNT(*) AS n FROM opd WHERE nama_opd LIKE ? OR singkatan LIKE ?',
                ['%' . $search . '%', '%' . $search . '%']
            );
        } else {
            $row = $this->db->selectOne('SELECT COUNT(*) AS n FROM opd');
        }

        return (int) ($row['n'] ?? 0);
    }

    /**
     * @return array<string,mixed>|null
     */
    public function find(int $id): ?array
    {
        return $this->db->selectOne(
            'SELECT id, nama_opd, singkatan, alamat FROM opd WHERE id = ? LIMIT 1',
            [$id]
        );
    }

    /** Cek duplikasi nama (case-insensitive), boleh kecualikan satu id. */
    public function nameExists(string $nama, int $exceptId = 0): bool
    {
        $row = $this->db->selectOne(
            'SELECT id FROM opd WHERE LOWER(nama_opd) = LOWER(?) AND id <> ? LIMIT 1',
            [$nama, $exceptId]
        );

        return $row !== null;
    }

    public function create(string $namaOpd, ?string $singkatan, ?string $alamat): int
    {
        return $this->db->insert(
            'INSERT INTO opd (nama_opd, singkatan, alamat) VALUES (?, ?, ?)',
            [$namaOpd, $singkatan, $alamat]
        );
    }

    public function update(int $id, string $namaOpd, ?string $singkatan, ?string $alamat): int
    {
        return $this->db->execute(
            'UPDATE opd SET nama_opd = ?, singkatan = ?, alamat = ? WHERE id = ?',
            [$namaOpd, $singkatan, $alamat, $id]
        );
    }

    public function delete(int $id): int
    {
        return $this->db->execute('DELETE FROM opd WHERE id = ?', [$id]);
    }
}
