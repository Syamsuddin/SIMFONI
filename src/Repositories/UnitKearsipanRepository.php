<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Core\Database;

/**
 * Data access for the `unit_kearsipan` table.
 *
 * Authoritative columns (SCHEMA.sql):
 *   id, opd_id, nama_unit, penanggung_jawab, kontak, alamat, aktif, updated_at.
 *
 * Semua query prepared. Tidak ada interpolasi input ke SQL.
 */
final class UnitKearsipanRepository
{
    public function __construct(private readonly Database $db)
    {
    }

    /**
     * Daftar Unit Kearsipan milik satu OPD.
     *
     * @return array<int,array<string,mixed>>
     */
    public function byOpd(int $opdId): array
    {
        return $this->db->select(
            'SELECT id, opd_id, nama_unit, penanggung_jawab, kontak, alamat, aktif
               FROM unit_kearsipan
              WHERE opd_id = ?
              ORDER BY nama_unit ASC',
            [$opdId]
        );
    }

    /**
     * Semua Unit Kearsipan + nama OPD induk (untuk pengelompokan di view).
     *
     * @return array<int,array<string,mixed>>
     */
    public function allWithOpd(): array
    {
        return $this->db->select(
            'SELECT uk.id, uk.opd_id, uk.nama_unit, uk.penanggung_jawab, uk.kontak,
                    uk.alamat, uk.aktif, o.nama_opd
               FROM unit_kearsipan uk
               JOIN opd o ON o.id = uk.opd_id
              ORDER BY o.nama_opd ASC, uk.nama_unit ASC'
        );
    }

    /**
     * @return array<string,mixed>|null
     */
    public function find(int $id): ?array
    {
        return $this->db->selectOne(
            'SELECT id, opd_id, nama_unit, penanggung_jawab, kontak, alamat, aktif
               FROM unit_kearsipan
              WHERE id = ? LIMIT 1',
            [$id]
        );
    }

    public function create(
        int $opdId,
        string $namaUnit,
        ?string $penanggungJawab,
        ?string $kontak,
        ?string $alamat,
        int $aktif = 1
    ): int {
        return $this->db->insert(
            'INSERT INTO unit_kearsipan (opd_id, nama_unit, penanggung_jawab, kontak, alamat, aktif)
             VALUES (?, ?, ?, ?, ?, ?)',
            [$opdId, $namaUnit, $penanggungJawab, $kontak, $alamat, $aktif]
        );
    }

    public function update(
        int $id,
        int $opdId,
        string $namaUnit,
        ?string $penanggungJawab,
        ?string $kontak,
        ?string $alamat,
        int $aktif = 1
    ): int {
        return $this->db->execute(
            'UPDATE unit_kearsipan
                SET opd_id = ?, nama_unit = ?, penanggung_jawab = ?, kontak = ?, alamat = ?, aktif = ?
              WHERE id = ?',
            [$opdId, $namaUnit, $penanggungJawab, $kontak, $alamat, $aktif, $id]
        );
    }

    public function delete(int $id): int
    {
        return $this->db->execute('DELETE FROM unit_kearsipan WHERE id = ?', [$id]);
    }
}
