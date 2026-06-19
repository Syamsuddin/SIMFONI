<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Core\Database;

/**
 * Data access for the `instrumen` table.
 *
 * Authoritative columns (SCHEMA.sql):
 *   id, tahun_id, kode, aspek, sub_aspek, pernyataan,
 *   tipe enum('uk','up','auditor'), urutan, aktif, definisi.
 *
 * Semua query prepared. Tidak ada interpolasi input ke SQL.
 * `tipe` selalu ditentukan oleh controller (uk/up), tidak pernah dari input mentah.
 *
 * CATATAN KEAMANAN: kolom `definisi` di aplikasi lama disimpan sebagai HTML
 * mentah dan dirender tanpa escape (lubang stored-XSS). Repository ini hanya
 * menyimpan teks apa adanya; SEMUA output `definisi` WAJIB di-escape via e()
 * pada template.
 */
final class InstrumenRepository
{
    public function __construct(private readonly Database $db)
    {
    }

    /**
     * Daftar instrumen untuk satu tipe + tahun, beserta jumlah pilihan jawaban.
     *
     * @return array<int,array<string,mixed>>
     */
    public function byTipe(string $tipe, int $tahunId, string $search = '', int $limit = 20, int $offset = 0): array
    {
        $where = 'WHERE i.tipe = ? AND i.tahun_id = ?';
        $params = [$tipe, $tahunId];
        if ($search !== '') {
            $where .= ' AND (i.kode LIKE ? OR i.aspek LIKE ? OR i.pernyataan LIKE ?)';
            $like = '%' . $search . '%';
            $params[] = $like;
            $params[] = $like;
            $params[] = $like;
        }
        $params[] = $limit;
        $params[] = $offset;

        return $this->db->select(
            "SELECT i.id, i.tahun_id, i.kode, i.aspek, i.sub_aspek, i.pernyataan,
                    i.tipe, i.urutan, i.aktif, i.definisi,
                    (SELECT COUNT(*) FROM pilihan_jawaban pj WHERE pj.instrumen_id = i.id) AS jumlah_pilihan
               FROM instrumen i
               {$where}
              ORDER BY i.urutan ASC, i.kode ASC, i.id ASC
              LIMIT ? OFFSET ?",
            $params
        );
    }

    public function countByTipe(string $tipe, int $tahunId, string $search = ''): int
    {
        $where = 'WHERE tipe = ? AND tahun_id = ?';
        $params = [$tipe, $tahunId];
        if ($search !== '') {
            $where .= ' AND (kode LIKE ? OR aspek LIKE ? OR pernyataan LIKE ?)';
            $like = '%' . $search . '%';
            $params[] = $like;
            $params[] = $like;
            $params[] = $like;
        }

        $row = $this->db->selectOne(
            "SELECT COUNT(*) AS n FROM instrumen {$where}",
            $params
        );

        return (int) ($row['n'] ?? 0);
    }

    /**
     * @return array<string,mixed>|null
     */
    public function find(int $id): ?array
    {
        return $this->db->selectOne(
            'SELECT id, tahun_id, kode, aspek, sub_aspek, pernyataan, tipe, urutan, aktif, definisi
               FROM instrumen
              WHERE id = ?
              LIMIT 1',
            [$id]
        );
    }

    /** Cek duplikasi kode dalam satu tipe + tahun, boleh kecualikan satu id. */
    public function kodeExists(string $kode, string $tipe, int $tahunId, int $exceptId = 0): bool
    {
        $row = $this->db->selectOne(
            'SELECT id FROM instrumen
              WHERE LOWER(kode) = LOWER(?) AND tipe = ? AND tahun_id = ? AND id <> ?
              LIMIT 1',
            [$kode, $tipe, $tahunId, $exceptId]
        );

        return $row !== null;
    }

    /**
     * @param array{kode:string,aspek:?string,sub_aspek:?string,pernyataan:string,urutan:int,aktif:int,definisi:string} $data
     */
    public function create(string $tipe, int $tahunId, array $data): int
    {
        return $this->db->insert(
            'INSERT INTO instrumen (tahun_id, kode, aspek, sub_aspek, pernyataan, tipe, urutan, aktif, definisi)
                  VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)',
            [
                $tahunId,
                $data['kode'],
                $data['aspek'],
                $data['sub_aspek'],
                $data['pernyataan'],
                $tipe,
                $data['urutan'],
                $data['aktif'],
                $data['definisi'],
            ]
        );
    }

    /**
     * @param array{kode:string,aspek:?string,sub_aspek:?string,pernyataan:string,urutan:int,aktif:int,definisi:string} $data
     */
    public function update(int $id, array $data): int
    {
        return $this->db->execute(
            'UPDATE instrumen
                SET kode = ?, aspek = ?, sub_aspek = ?, pernyataan = ?, urutan = ?, aktif = ?, definisi = ?
              WHERE id = ?',
            [
                $data['kode'],
                $data['aspek'],
                $data['sub_aspek'],
                $data['pernyataan'],
                $data['urutan'],
                $data['aktif'],
                $data['definisi'],
                $id,
            ]
        );
    }

    public function delete(int $id): int
    {
        return $this->db->execute('DELETE FROM instrumen WHERE id = ?', [$id]);
    }
}
