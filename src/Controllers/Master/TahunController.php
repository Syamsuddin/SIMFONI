<?php

declare(strict_types=1);

namespace App\Controllers\Master;

use App\Core\Kernel;
use App\Core\Request;
use App\Core\Response;
use App\Core\Validator;
use App\Repositories\TahunRepository;
use Throwable;

/**
 * Master Tahun — CRUD periode tahun + aktivasi tahun aktif (ADMIN).
 *
 * Otorisasi ADMIN ditegakkan oleh RoleMiddleware (route meta roles=>['ADMIN']);
 * CSRF oleh CsrfMiddleware. Mengikuti pola CRUD referensi (OpdController).
 *
 * Invarian satu-tahun-aktif ditegakkan engine via kolom generated UNIQUE
 * (migrasi 0004): aktivasi dilakukan oleh TahunRepository::activate() yang
 * menonaktifkan semua tahun lebih dulu dalam satu transaksi.
 */
final class TahunController
{
    private const PER_PAGE = 20;
    private const BASE = '/master/tahun';

    public function __construct(private readonly Kernel $k)
    {
    }

    public function index(Request $req, array $params = []): Response|string
    {
        $page = max(1, (int) $req->get('page', 1));
        $offset = ($page - 1) * self::PER_PAGE;

        $rows = [];
        $total = 0;
        if ($this->k->db->isConnected()) {
            try {
                $repo = new TahunRepository($this->k->db);
                $rows = $repo->paginate(self::PER_PAGE, $offset);
                $total = $repo->count();
            } catch (Throwable $e) {
                $this->k->logger->error('Gagal memuat daftar tahun.', ['message' => $e->getMessage()]);
                $this->k->session->flash('error', 'Terjadi kesalahan saat memuat data.');
            }
        } else {
            $this->k->session->flash('error', 'Database tidak tersedia.');
        }

        return $this->k->view->render('pages/master/tahun/index', [
            'title'      => 'Master Tahun',
            'rows'       => $rows,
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
            $repo = new TahunRepository($this->k->db);
            $repo->create($data['nama_tahun']);
            $this->k->session->flash('success', 'Tahun berhasil ditambahkan.');
        } catch (Throwable $e) {
            $this->fail('menambah tahun', $e);
        }

        return redirect(self::BASE);
    }

    public function update(Request $req, array $params = []): Response|string
    {
        $id = (int) ($params['id'] ?? 0);
        $data = $this->input($req);
        $error = $this->validate($data, $id);
        if ($id <= 0) {
            $this->k->session->flash('error', 'ID tidak valid.');

            return redirect(self::BASE);
        }
        if ($error !== null) {
            $this->k->session->flash('error', $error);
            $this->k->session->setOldInput($data);

            return redirect(self::BASE);
        }

        try {
            $repo = new TahunRepository($this->k->db);
            if ($repo->find($id) === null) {
                $this->k->session->flash('error', 'Data tahun tidak ditemukan.');

                return redirect(self::BASE);
            }
            $repo->update($id, $data['nama_tahun']);
            $this->k->session->flash('success', 'Tahun berhasil diperbarui.');
        } catch (Throwable $e) {
            $this->fail('memperbarui tahun', $e);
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

        try {
            $repo = new TahunRepository($this->k->db);
            $row = $repo->find($id);
            if ($row === null) {
                $this->k->session->flash('error', 'Data tahun tidak ditemukan.');

                return redirect(self::BASE);
            }
            if ((int) ($row['aktif'] ?? 0) === 1) {
                $this->k->session->flash('error', 'Tahun aktif tidak dapat dihapus. Aktifkan tahun lain terlebih dahulu.');

                return redirect(self::BASE);
            }
            $repo->delete($id);
            $this->k->session->flash('success', 'Tahun berhasil dihapus.');
        } catch (Throwable $e) {
            // FK RESTRICT (mis. masih dipakai data tahun tsb.) → pesan ramah, detail di-log.
            $this->k->logger->warning('Gagal menghapus tahun.', ['id' => $id, 'message' => $e->getMessage()]);
            $this->k->session->flash('error', 'Tahun tidak dapat dihapus karena masih memiliki data/relasi terkait.');
        }

        return redirect(self::BASE);
    }

    public function activate(Request $req, array $params = []): Response|string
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
            $repo = new TahunRepository($this->k->db);
            $row = $repo->find($id);
            if ($row === null) {
                $this->k->session->flash('error', 'Data tahun tidak ditemukan.');

                return redirect(self::BASE);
            }
            $repo->activate($id);
            $this->k->session->flash('success', 'Tahun ' . $row['nama_tahun'] . ' berhasil diaktifkan. Tahun lain otomatis dinonaktifkan.');
        } catch (Throwable $e) {
            $this->fail('mengaktifkan tahun', $e);
        }

        return redirect(self::BASE);
    }

    // --- helpers ----------------------------------------------------------

    /**
     * @return array{nama_tahun:string}
     */
    private function input(Request $req): array
    {
        return [
            'nama_tahun' => trim((string) $req->input('nama_tahun', '')),
        ];
    }

    /**
     * @param array{nama_tahun:string} $data
     */
    private function validate(array $data, int $exceptId): ?string
    {
        if (!$this->k->db->isConnected()) {
            return 'Database tidak tersedia, coba lagi nanti.';
        }

        $validator = new Validator(
            ['nama_tahun' => $data['nama_tahun']],
            ['nama_tahun' => 'required']
        );
        if ($validator->fails() || preg_match('/^\d{4}$/', $data['nama_tahun']) !== 1) {
            return 'Tahun wajib diisi berupa 4 digit angka (mis. 2026).';
        }

        $repo = new TahunRepository($this->k->db);
        if ($repo->nameExists($data['nama_tahun'], $exceptId)) {
            return 'Tahun sudah terdaftar.';
        }

        return null;
    }

    private function fail(string $action, Throwable $e): void
    {
        $this->k->logger->error('Gagal ' . $action . '.', ['message' => $e->getMessage()]);
        $this->k->session->flash('error', 'Terjadi kesalahan saat ' . $action . '.');
    }
}
