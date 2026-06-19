<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Core\Database;

/**
 * Data access for the `pilihan_jawaban` table.
 *
 * Authoritative columns (SCHEMA.sql):
 *   id, instrumen_id, nilai (int), label (varchar(1)), deskripsi (varchar(255)).
 *
 * Semua query prepared. Tidak ada interpolasi input ke SQL.
 */
final class PilihanJawabanRepository
{
    public function __construct(private readonly Database $db)
    {
    }

    /**
     * Pilihan jawaban untuk satu instrumen, urut menurut label.
     *
     * @return array<int,array<string,mixed>>
     */
    public function byInstrumen(int $instrumenId): array
    {
        return $this->db->select(
            'SELECT id, instrumen_id, nilai, label, deskripsi
               FROM pilihan_jawaban
              WHERE instrumen_id = ?
              ORDER BY label ASC, nilai ASC',
            [$instrumenId]
        );
    }

    /**
     * @return array<string,mixed>|null
     */
    public function find(int $id): ?array
    {
        return $this->db->selectOne(
            'SELECT id, instrumen_id, nilai, label, deskripsi
               FROM pilihan_jawaban
              WHERE id = ?
              LIMIT 1',
            [$id]
        );
    }

    /** Cek duplikasi label dalam satu instrumen. */
    public function labelExists(int $instrumenId, string $label): bool
    {
        $row = $this->db->selectOne(
            'SELECT id FROM pilihan_jawaban
              WHERE instrumen_id = ? AND LOWER(label) = LOWER(?)
              LIMIT 1',
            [$instrumenId, $label]
        );

        return $row !== null;
    }

    public function create(int $instrumenId, string $label, int $nilai, string $deskripsi): int
    {
        return $this->db->insert(
            'INSERT INTO pilihan_jawaban (instrumen_id, nilai, label, deskripsi)
                  VALUES (?, ?, ?, ?)',
            [$instrumenId, $nilai, $label, $deskripsi]
        );
    }

    public function delete(int $id): int
    {
        return $this->db->execute('DELETE FROM pilihan_jawaban WHERE id = ?', [$id]);
    }
}
