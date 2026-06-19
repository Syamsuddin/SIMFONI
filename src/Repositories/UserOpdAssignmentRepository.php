<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Core\Database;

/**
 * Data access for the `user_opd_assignments` table — penugasan untuk SEMUA
 * peran non-admin (auditor, penanggungjawab_uk, penanggungjawab_up).
 *
 * Authoritative columns (SCHEMA.sql):
 *   id, user_id, opd_id,
 *   role_in_opd enum('auditor','penanggungjawab_uk','penanggungjawab_up'),
 *   up_id (nullable; hanya untuk penanggungjawab_up),
 *   tahun_id, created_at, updated_at.
 *
 * Catatan integritas: ada UNIQUE KEY `user_opd_tahun_unique` (user_id, opd_id,
 * tahun_id) — seorang user hanya boleh punya SATU penugasan per OPD per tahun
 * tanpa memandang peran. Pengecekan duplikat di sini mengikuti kontrak yang
 * diminta (per user+opd+role+tahun) sekaligus diselaraskan dengan constraint DB.
 *
 * Repositori ini tidak menyentuh AssignmentRepository (yang dipakai AuthService).
 * Semua query memakai prepared statement; tidak ada interpolasi input ke SQL.
 */
final class UserOpdAssignmentRepository
{
    /** @var array<int,string> */
    public const ROLES = ['auditor', 'penanggungjawab_uk', 'penanggungjawab_up'];

    public function __construct(private readonly Database $db)
    {
    }

    /**
     * Daftar penugasan lengkap dengan nama user, nama OPD, dan nama unit
     * pengolah (bila peran penanggungjawab_up). Disaring per tahun bila diberikan.
     *
     * @return array<int,array<string,mixed>>
     */
    public function listWithNames(?int $tahunId = null): array
    {
        $where = '';
        $params = [];
        if ($tahunId !== null && $tahunId > 0) {
            $where = 'WHERE uoa.tahun_id = ?';
            $params[] = $tahunId;
        }

        return $this->db->select(
            "SELECT uoa.id,
                    uoa.user_id,
                    uoa.opd_id,
                    uoa.role_in_opd,
                    uoa.up_id,
                    uoa.tahun_id,
                    u.nama_lengkap,
                    o.nama_opd,
                    o.singkatan,
                    up.nama_unit AS nama_unit,
                    t.nama_tahun
               FROM user_opd_assignments uoa
               JOIN users u ON u.id = uoa.user_id
               JOIN opd o ON o.id = uoa.opd_id
               LEFT JOIN unit_pengolah up ON up.id = uoa.up_id
               LEFT JOIN tahun t ON t.id = uoa.tahun_id
               {$where}
              ORDER BY o.nama_opd ASC, u.nama_lengkap ASC",
            $params
        );
    }

    /**
     * @return array<string,mixed>|null
     */
    public function find(int $id): ?array
    {
        return $this->db->selectOne(
            'SELECT id, user_id, opd_id, role_in_opd, up_id, tahun_id
               FROM user_opd_assignments
              WHERE id = ?
              LIMIT 1',
            [$id]
        );
    }

    /**
     * Buat penugasan baru. `upId` hanya relevan untuk penanggungjawab_up.
     *
     * @return int id baris baru
     */
    public function create(int $userId, int $opdId, string $role, ?int $upId, int $tahunId): int
    {
        return $this->db->insert(
            'INSERT INTO user_opd_assignments (user_id, opd_id, role_in_opd, up_id, tahun_id)
                  VALUES (?, ?, ?, ?, ?)',
            [$userId, $opdId, $role, $upId, $tahunId]
        );
    }

    public function delete(int $id): int
    {
        return $this->db->execute(
            'DELETE FROM user_opd_assignments WHERE id = ?',
            [$id]
        );
    }

    /**
     * Apakah sudah ada penugasan dengan kombinasi user+opd+role+tahun.
     */
    public function exists(int $userId, int $opdId, string $role, int $tahunId): bool
    {
        $row = $this->db->selectOne(
            'SELECT id
               FROM user_opd_assignments
              WHERE user_id = ? AND opd_id = ? AND role_in_opd = ? AND tahun_id = ?
              LIMIT 1',
            [$userId, $opdId, $role, $tahunId]
        );

        return $row !== null;
    }

    /**
     * Selaras dengan UNIQUE KEY (user_id, opd_id, tahun_id): cek apakah user
     * sudah punya penugasan apa pun untuk OPD + tahun tsb. (mencegah error
     * duplikat dari DB sebelum INSERT).
     */
    public function existsForUserOpdTahun(int $userId, int $opdId, int $tahunId): bool
    {
        $row = $this->db->selectOne(
            'SELECT id
               FROM user_opd_assignments
              WHERE user_id = ? AND opd_id = ? AND tahun_id = ?
              LIMIT 1',
            [$userId, $opdId, $tahunId]
        );

        return $row !== null;
    }

    // --- lookups untuk dropdown (read-only; tabel lain) -------------------

    /**
     * Daftar tahun untuk filter/dropdown.
     *
     * @return array<int,array<string,mixed>>
     */
    public function tahunOptions(): array
    {
        return $this->db->select(
            'SELECT id, nama_tahun, aktif FROM tahun ORDER BY nama_tahun DESC'
        );
    }

    /**
     * Daftar user aktif non-admin (kandidat penugasan). Admin (level_id = 1)
     * dikecualikan karena tidak ditugaskan lewat tabel ini.
     *
     * @return array<int,array<string,mixed>>
     */
    public function userOptions(): array
    {
        return $this->db->select(
            "SELECT id, nama_lengkap, username
               FROM users
              WHERE status = 'aktif' AND level_id <> 1
              ORDER BY nama_lengkap ASC"
        );
    }

    /**
     * @return array<int,array<string,mixed>>
     */
    public function opdOptions(): array
    {
        return $this->db->select(
            'SELECT id, nama_opd, singkatan FROM opd ORDER BY nama_opd ASC'
        );
    }

    /**
     * Daftar unit pengolah (untuk role penanggungjawab_up), dengan opd_id
     * agar bisa difilter/divalidasi terhadap OPD terpilih.
     *
     * @return array<int,array<string,mixed>>
     */
    public function unitPengolahOptions(): array
    {
        return $this->db->select(
            'SELECT id, opd_id, nama_unit FROM unit_pengolah ORDER BY nama_unit ASC'
        );
    }

    public function userExists(int $userId): bool
    {
        $row = $this->db->selectOne('SELECT id FROM users WHERE id = ? LIMIT 1', [$userId]);

        return $row !== null;
    }

    public function opdExists(int $opdId): bool
    {
        $row = $this->db->selectOne('SELECT id FROM opd WHERE id = ? LIMIT 1', [$opdId]);

        return $row !== null;
    }

    public function tahunExists(int $tahunId): bool
    {
        $row = $this->db->selectOne('SELECT id FROM tahun WHERE id = ? LIMIT 1', [$tahunId]);

        return $row !== null;
    }

    /**
     * Apakah unit pengolah `upId` benar-benar milik OPD `opdId`.
     */
    public function unitPengolahBelongsToOpd(int $upId, int $opdId): bool
    {
        $row = $this->db->selectOne(
            'SELECT id FROM unit_pengolah WHERE id = ? AND opd_id = ? LIMIT 1',
            [$upId, $opdId]
        );

        return $row !== null;
    }
}
