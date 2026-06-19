<?php

declare(strict_types=1);

namespace App\Controllers\Master;

use App\Core\Kernel;
use App\Core\Request;
use App\Core\Response;
use App\Repositories\UserOpdAssignmentRepository;
use Throwable;

/**
 * Master Penugasan — kelola `user_opd_assignments` untuk SEMUA peran non-admin
 * (auditor, penanggungjawab_uk, penanggungjawab_up). (ADMIN only)
 *
 * Otorisasi ADMIN ditegakkan oleh RoleMiddleware (route meta roles=>['ADMIN']);
 * CSRF oleh CsrfMiddleware. Mengikuti pola CRUD F4 (lihat OpdController).
 * Tidak menyentuh AssignmentRepository (dipakai AuthService).
 */
final class AuditorController
{
    private const BASE = '/master/auditor';

    /** Label peran untuk tampilan. */
    private const ROLE_LABELS = [
        'auditor'            => 'Auditor',
        'penanggungjawab_uk' => 'Penanggung Jawab UK',
        'penanggungjawab_up' => 'Penanggung Jawab UP',
    ];

    public function __construct(private readonly Kernel $k)
    {
    }

    public function index(Request $req, array $params = []): Response|string
    {
        $rows = [];
        $users = [];
        $opd = [];
        $unitPengolah = [];
        $tahunList = [];
        $tahunId = 0;

        if ($this->k->db->isConnected()) {
            try {
                $repo = new UserOpdAssignmentRepository($this->k->db);

                $tahunList = $repo->tahunOptions();
                $tahunId = $this->resolveTahunId($req, $tahunList);

                $rows = $tahunId > 0 ? $repo->listWithNames($tahunId) : [];
                $users = $repo->userOptions();
                $opd = $repo->opdOptions();
                $unitPengolah = $repo->unitPengolahOptions();
            } catch (Throwable $e) {
                $this->k->logger->error('Gagal memuat daftar penugasan.', ['message' => $e->getMessage()]);
                $this->k->session->flash('error', 'Terjadi kesalahan saat memuat data.');
            }
        } else {
            $this->k->session->flash('error', 'Database tidak tersedia.');
        }

        return $this->k->view->render('pages/master/auditor/index', [
            'title'        => 'Manajemen Penugasan (Auditor & PJ)',
            'rows'         => $rows,
            'users'        => $users,
            'opd'          => $opd,
            'unitPengolah' => $unitPengolah,
            'tahunList'    => $tahunList,
            'tahunId'      => $tahunId,
            'roles'        => self::ROLE_LABELS,
            'baseUrl'      => self::BASE,
        ]);
    }

    public function store(Request $req, array $params = []): Response|string
    {
        if (!$this->k->db->isConnected()) {
            $this->k->session->flash('error', 'Database tidak tersedia, coba lagi nanti.');

            return redirect(self::BASE);
        }

        $userId = (int) $req->input('user_id', 0);
        $opdId = (int) $req->input('opd_id', 0);
        $role = trim((string) $req->input('role_in_opd', ''));
        $upId = (int) $req->input('up_id', 0);
        $tahunId = (int) $req->input('tahun_id', 0);

        $back = $tahunId > 0 ? self::BASE . '?tahun_id=' . $tahunId : self::BASE;

        try {
            $repo = new UserOpdAssignmentRepository($this->k->db);
            $error = $this->validate($repo, $userId, $opdId, $role, $upId, $tahunId);
            if ($error !== null) {
                $this->k->session->flash('error', $error);
                $this->k->session->setOldInput([
                    'user_id'     => $userId,
                    'opd_id'      => $opdId,
                    'role_in_opd' => $role,
                    'up_id'       => $upId,
                    'tahun_id'    => $tahunId,
                ]);

                return redirect($back);
            }

            // up_id hanya disimpan untuk peran penanggungjawab_up.
            $storedUpId = $role === 'penanggungjawab_up' ? $upId : null;
            $repo->create($userId, $opdId, $role, $storedUpId, $tahunId);
            $this->k->session->flash('success', 'Penugasan berhasil ditambahkan.');
        } catch (Throwable $e) {
            $this->k->logger->error('Gagal menambah penugasan.', ['message' => $e->getMessage()]);
            $this->k->session->flash('error', 'Terjadi kesalahan saat menambah penugasan.');
        }

        return redirect($back);
    }

    public function destroy(Request $req, array $params = []): Response|string
    {
        $id = (int) ($params['id'] ?? 0);
        $tahunId = (int) $req->input('tahun_id', 0);
        $back = $tahunId > 0 ? self::BASE . '?tahun_id=' . $tahunId : self::BASE;

        if ($id <= 0) {
            $this->k->session->flash('error', 'ID tidak valid.');

            return redirect($back);
        }

        try {
            $repo = new UserOpdAssignmentRepository($this->k->db);
            $repo->delete($id);
            $this->k->session->flash('success', 'Penugasan berhasil dihapus.');
        } catch (Throwable $e) {
            $this->k->logger->warning('Gagal menghapus penugasan.', ['id' => $id, 'message' => $e->getMessage()]);
            $this->k->session->flash('error', 'Terjadi kesalahan saat menghapus penugasan.');
        }

        return redirect($back);
    }

    // --- helpers ----------------------------------------------------------

    /**
     * Tentukan tahun terpilih: dari query `tahun_id` (bila valid & ada di daftar),
     * jika tidak pakai tahun aktif, jika tetap tidak ada pakai tahun pertama.
     *
     * @param array<int,array<string,mixed>> $tahunList
     */
    private function resolveTahunId(Request $req, array $tahunList): int
    {
        if ($tahunList === []) {
            return 0;
        }

        $valid = [];
        $active = 0;
        foreach ($tahunList as $row) {
            $id = (int) ($row['id'] ?? 0);
            if ($id > 0) {
                $valid[$id] = true;
                if ((int) ($row['aktif'] ?? 0) === 1 && $active === 0) {
                    $active = $id;
                }
            }
        }

        $requested = (int) $req->get('tahun_id', 0);
        if ($requested > 0 && isset($valid[$requested])) {
            return $requested;
        }
        if ($active > 0) {
            return $active;
        }

        return (int) ($tahunList[0]['id'] ?? 0);
    }

    /**
     * Validasi penugasan baru. Mengembalikan pesan error atau null bila valid.
     */
    private function validate(
        UserOpdAssignmentRepository $repo,
        int $userId,
        int $opdId,
        string $role,
        int $upId,
        int $tahunId
    ): ?string {
        if ($userId <= 0 || !$repo->userExists($userId)) {
            return 'User yang dipilih tidak valid.';
        }
        if ($opdId <= 0 || !$repo->opdExists($opdId)) {
            return 'OPD yang dipilih tidak valid.';
        }
        if (!in_array($role, UserOpdAssignmentRepository::ROLES, true)) {
            return 'Peran yang dipilih tidak valid.';
        }
        if ($tahunId <= 0 || !$repo->tahunExists($tahunId)) {
            return 'Tahun yang dipilih tidak valid.';
        }

        if ($role === 'penanggungjawab_up') {
            if ($upId <= 0) {
                return 'Unit Pengolah wajib dipilih untuk peran Penanggung Jawab UP.';
            }
            if (!$repo->unitPengolahBelongsToOpd($upId, $opdId)) {
                return 'Unit Pengolah yang dipilih bukan milik OPD tersebut.';
            }
        }

        if ($repo->exists($userId, $opdId, $role, $tahunId)) {
            return 'Penugasan dengan kombinasi user, OPD, peran, dan tahun tersebut sudah ada.';
        }
        // Selaras dengan UNIQUE KEY (user_id, opd_id, tahun_id) di DB.
        if ($repo->existsForUserOpdTahun($userId, $opdId, $tahunId)) {
            return 'User tersebut sudah memiliki penugasan untuk OPD dan tahun ini.';
        }

        return null;
    }
}
