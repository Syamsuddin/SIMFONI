<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Core\Database;

/**
 * Data access for the `pengumuman` table.
 *
 * Authoritative columns (SCHEMA.sql):
 *   id, judul, konten, jenis, status['draft'|'aktif'|'nonaktif'],
 *   tanggal_mulai, tanggal_selesai, target_user, prioritas,
 *   tampil_marquee, created_by, created_at, updated_at.
 */
final class PengumumanRepository
{
    public function __construct(private readonly Database $db)
    {
    }

    /**
     * Active announcements destined for the footer marquee.
     *
     * Replicates the query in page/footer.php verbatim: only rows that are
     * 'aktif', flagged tampil_marquee, currently within their date window,
     * ordered by prioritas DESC then created_at DESC, limited to 3.
     *
     * @return array<int,array<string,mixed>>
     */
    public function activeMarquee(): array
    {
        return $this->db->select(
            "SELECT judul, konten
               FROM pengumuman
              WHERE status = 'aktif'
                AND tampil_marquee = 1
                AND tanggal_mulai <= NOW()
                AND (tanggal_selesai IS NULL OR tanggal_selesai >= NOW())
              ORDER BY prioritas DESC, created_at DESC
              LIMIT 3"
        );
    }
}
