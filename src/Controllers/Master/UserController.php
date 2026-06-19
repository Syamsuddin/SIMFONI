<?php

declare(strict_types=1);

namespace App\Controllers\Master;

use App\Core\Kernel;
use App\Core\Request;
use App\Core\Response;
use App\Core\Validator;
use App\Repositories\LevelRepository;
use App\Repositories\UserRepository;
use Throwable;

/**
 * Master User — CRUD pengguna aplikasi (ADMIN).
 *
 * Otorisasi ADMIN ditegakkan oleh RoleMiddleware (route meta roles=>['ADMIN']);
 * CSRF oleh CsrfMiddleware. Controller fokus pada validasi + orkestrasi.
 * Mengikuti pola modul referensi OpdController.
 *
 * Catatan keamanan kata sandi:
 *  - TIDAK ada default password tetap. Password awal dibuat acak
 *    (bin2hex(random_bytes(6))) lalu di-hash dan ditampilkan SEKALI via flash.
 *  - Edit pengguna TIDAK mengubah password (gunakan Reset Password).
 */
final class UserController
{
    private const PER_PAGE = 20;
    private const BASE = '/master/user';

    /** @var array<int,string> */
    private const STATUSES = ['aktif', 'nonaktif'];

    public function __construct(private readonly Kernel $k)
    {
    }

    public function index(Request $req, array $params = []): Response|string
    {
        $search = trim((string) $req->get('q', ''));
        $page = max(1, (int) $req->get('page', 1));
        $offset = ($page - 1) * self::PER_PAGE;

        $rows = [];
        $levels = [];
        $total = 0;
        if ($this->k->db->isConnected()) {
            try {
                $repo = new UserRepository($this->k->db);
                $rows = $repo->paginate($search, self::PER_PAGE, $offset);
                $total = $repo->count($search);
                $levels = (new LevelRepository($this->k->db))->all();
            } catch (Throwable $e) {
                $this->k->logger->error('Gagal memuat daftar pengguna.', ['message' => $e->getMessage()]);
                $this->k->session->flash('error', 'Terjadi kesalahan saat memuat data.');
            }
        } else {
            $this->k->session->flash('error', 'Database tidak tersedia.');
        }

        return $this->k->view->render('pages/master/user/index', [
            'title'      => 'Master Pengguna',
            'rows'       => $rows,
            'levels'     => $levels,
            'q'          => $search,
            'page'       => $page,
            'perPage'    => self::PER_PAGE,
            'total'      => $total,
            'totalPages' => (int) max(1, (int) ceil($total / self::PER_PAGE)),
            'baseUrl'    => self::BASE,
        ]);
    }

    public function store(Request $req, array $params = []): Response|string
    {
        $data = $this->input($req);
        $error = $this->validate($data, 0);
        if ($error !== null) {
            $this->k->session->flash('error', $error);
            $this->k->session->setOldInput($data);

            return redirect(self::BASE);
        }

        try {
            $repo = new UserRepository($this->k->db);
            $plain = bin2hex(random_bytes(6));
            $hash = password_hash($plain, PASSWORD_DEFAULT);
            $repo->createUser($data['username'], $hash, $data['nama_lengkap'], $data['level_id'], $data['status']);
            $this->k->session->flash(
                'success',
                'User dibuat. Password sementara: ' . $plain . ' — catat & minta user menggantinya.'
            );
        } catch (Throwable $e) {
            $this->fail('menambah pengguna', $e);
        }

        return redirect(self::BASE);
    }

    public function update(Request $req, array $params = []): Response|string
    {
        $id = (int) ($params['id'] ?? 0);
        if ($id <= 0) {
            $this->k->session->flash('error', 'ID tidak valid.');

            return redirect(self::BASE);
        }

        $data = $this->input($req);
        $error = $this->validate($data, $id);
        if ($error !== null) {
            $this->k->session->flash('error', $error);
            $this->k->session->setOldInput($data);

            return redirect(self::BASE);
        }

        try {
            $repo = new UserRepository($this->k->db);
            if ($repo->findById($id) === null) {
                $this->k->session->flash('error', 'Data pengguna tidak ditemukan.');

                return redirect(self::BASE);
            }
            $repo->updateUser($id, $data['username'], $data['nama_lengkap'], $data['level_id'], $data['status']);
            $this->k->session->flash('success', 'Pengguna berhasil diperbarui.');
        } catch (Throwable $e) {
            $this->fail('memperbarui pengguna', $e);
        }

        return redirect(self::BASE);
    }

    public function destroy(Request $req, array $params = []): Response|string
    {
        $id = (int) ($params['id'] ?? 0);
        if ($id <= 0) {
            $this->k->session->flash('error', 'ID tidak valid.');

            return redirect(self::BASE);
        }

        $self = $this->k->auth->user();
        if ($self !== null && $self->userId === $id) {
            $this->k->session->flash('error', 'Anda tidak dapat menghapus akun sendiri.');

            return redirect(self::BASE);
        }

        try {
            $repo = new UserRepository($this->k->db);
            $repo->deleteUser($id);
            $this->k->session->flash('success', 'Pengguna berhasil dihapus.');
        } catch (Throwable $e) {
            // FK RESTRICT (mis. masih punya relasi penugasan) → pesan ramah, detail di-log.
            $this->k->logger->warning('Gagal menghapus pengguna.', ['id' => $id, 'message' => $e->getMessage()]);
            $this->k->session->flash('error', 'Pengguna tidak dapat dihapus karena masih memiliki relasi terkait.');
        }

        return redirect(self::BASE);
    }

    public function resetPassword(Request $req, array $params = []): Response|string
    {
        $id = (int) ($params['id'] ?? 0);
        if ($id <= 0) {
            $this->k->session->flash('error', 'ID tidak valid.');

            return redirect(self::BASE);
        }

        if (!$this->k->db->isConnected()) {
            $this->k->session->flash('error', 'Database tidak tersedia, coba lagi nanti.');

            return redirect(self::BASE);
        }

        try {
            $repo = new UserRepository($this->k->db);
            if ($repo->findById($id) === null) {
                $this->k->session->flash('error', 'Data pengguna tidak ditemukan.');

                return redirect(self::BASE);
            }
            $plain = bin2hex(random_bytes(6));
            $repo->updatePassword($id, password_hash($plain, PASSWORD_DEFAULT));
            $this->k->session->flash(
                'success',
                'Password direset. Password sementara: ' . $plain . ' — catat & minta user menggantinya.'
            );
        } catch (Throwable $e) {
            $this->fail('mereset password', $e);
        }

        return redirect(self::BASE);
    }

    // --- helpers ----------------------------------------------------------

    /**
     * @return array{username:string,nama_lengkap:string,level_id:int,status:string}
     */
    private function input(Request $req): array
    {
        return [
            'username'     => trim((string) $req->input('username', '')),
            'nama_lengkap' => trim((string) $req->input('nama_lengkap', '')),
            'level_id'     => (int) $req->input('level_id', 0),
            'status'       => trim((string) $req->input('status', '')),
        ];
    }

    /**
     * @param array{username:string,nama_lengkap:string,level_id:int,status:string} $data
     */
    private function validate(array $data, int $exceptId): ?string
    {
        if (!$this->k->db->isConnected()) {
            return 'Database tidak tersedia, coba lagi nanti.';
        }

        $validator = new Validator(
            [
                'nama_lengkap' => $data['nama_lengkap'],
                'username'     => $data['username'],
                'status'       => $data['status'],
            ],
            [
                'nama_lengkap' => 'required|min:2|max:100',
                'username'     => 'required|min:3|max:50',
                'status'       => 'required|in:aktif,nonaktif',
            ]
        );
        if ($validator->fails()) {
            return 'Nama lengkap (2–100), username (3–50), dan status (aktif/nonaktif) wajib diisi dengan benar.';
        }

        if (!in_array($data['status'], self::STATUSES, true)) {
            return 'Status tidak valid.';
        }

        $levelRepo = new LevelRepository($this->k->db);
        if ($data['level_id'] <= 0 || $levelRepo->nameById($data['level_id']) === null) {
            return 'Level pengguna tidak valid.';
        }

        $userRepo = new UserRepository($this->k->db);
        if ($userRepo->usernameExists($data['username'], $exceptId)) {
            return 'Username sudah terdaftar.';
        }

        return null;
    }

    private function fail(string $action, Throwable $e): void
    {
        $this->k->logger->error('Gagal ' . $action . '.', ['message' => $e->getMessage()]);
        $this->k->session->flash('error', 'Terjadi kesalahan saat ' . $action . '.');
    }
}
