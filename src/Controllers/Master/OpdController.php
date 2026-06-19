<?php

declare(strict_types=1);

namespace App\Controllers\Master;

use App\Core\Kernel;
use App\Core\Request;
use App\Core\Response;
use App\Core\Validator;
use App\Repositories\OpdRepository;
use Throwable;

/**
 * Master OPD — CRUD Organisasi Perangkat Daerah (ADMIN).
 *
 * Otorisasi ADMIN ditegakkan oleh RoleMiddleware (route meta roles=>['ADMIN']);
 * CSRF oleh CsrfMiddleware. Controller ini fokus pada validasi + orkestrasi.
 * Ini adalah MODUL REFERENSI pola CRUD F4 — modul lain mengikuti bentuk yang sama.
 */
final class OpdController
{
    private const PER_PAGE = 20;
    private const BASE = '/master/opd';

    public function __construct(private readonly Kernel $k)
    {
    }

    public function index(Request $req, array $params = []): Response|string
    {
        $search = trim((string) $req->get('q', ''));
        $page = max(1, (int) $req->get('page', 1));
        $offset = ($page - 1) * self::PER_PAGE;

        $rows = [];
        $total = 0;
        if ($this->k->db->isConnected()) {
            try {
                $repo = new OpdRepository($this->k->db);
                $rows = $repo->paginate($search, self::PER_PAGE, $offset);
                $total = $repo->count($search);
            } catch (Throwable $e) {
                $this->k->logger->error('Gagal memuat daftar OPD.', ['message' => $e->getMessage()]);
                $this->k->session->flash('error', 'Terjadi kesalahan saat memuat data.');
            }
        } else {
            $this->k->session->flash('error', 'Database tidak tersedia.');
        }

        return $this->k->view->render('pages/master/opd/index', [
            'title'      => 'Master OPD',
            'rows'       => $rows,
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
            $repo = new OpdRepository($this->k->db);
            $repo->create($data['nama_opd'], $data['singkatan'], $data['alamat']);
            $this->k->session->flash('success', 'OPD berhasil ditambahkan.');
        } catch (Throwable $e) {
            $this->fail('menambah OPD', $e);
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
            $repo = new OpdRepository($this->k->db);
            if ($repo->find($id) === null) {
                $this->k->session->flash('error', 'Data OPD tidak ditemukan.');

                return redirect(self::BASE);
            }
            $repo->update($id, $data['nama_opd'], $data['singkatan'], $data['alamat']);
            $this->k->session->flash('success', 'OPD berhasil diperbarui.');
        } catch (Throwable $e) {
            $this->fail('memperbarui OPD', $e);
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
            $repo = new OpdRepository($this->k->db);
            $repo->delete($id);
            $this->k->session->flash('success', 'OPD berhasil dihapus.');
        } catch (Throwable $e) {
            // FK RESTRICT (mis. masih punya unit) → pesan ramah, detail di-log.
            $this->k->logger->warning('Gagal menghapus OPD.', ['id' => $id, 'message' => $e->getMessage()]);
            $this->k->session->flash('error', 'OPD tidak dapat dihapus karena masih memiliki unit/relasi terkait.');
        }

        return redirect(self::BASE);
    }

    // --- helpers ----------------------------------------------------------

    /**
     * @return array{nama_opd:string,singkatan:?string,alamat:?string}
     */
    private function input(Request $req): array
    {
        $singkatan = trim((string) $req->input('singkatan', ''));
        $alamat = trim((string) $req->input('alamat', ''));

        return [
            'nama_opd'  => trim((string) $req->input('nama_opd', '')),
            'singkatan' => $singkatan === '' ? null : $singkatan,
            'alamat'    => $alamat === '' ? null : $alamat,
        ];
    }

    /**
     * @param array{nama_opd:string,singkatan:?string,alamat:?string} $data
     */
    private function validate(array $data, int $exceptId): ?string
    {
        if (!$this->k->db->isConnected()) {
            return 'Database tidak tersedia, coba lagi nanti.';
        }

        $validator = new Validator(
            ['nama_opd' => $data['nama_opd'], 'singkatan' => (string) $data['singkatan']],
            ['nama_opd' => 'required|min:2|max:100', 'singkatan' => 'max:20']
        );
        if ($validator->fails()) {
            return 'Nama OPD wajib diisi (2–100 karakter) dan singkatan maksimal 20 karakter.';
        }

        $repo = new OpdRepository($this->k->db);
        if ($repo->nameExists($data['nama_opd'], $exceptId)) {
            return 'Nama OPD sudah terdaftar.';
        }

        return null;
    }

    private function fail(string $action, Throwable $e): void
    {
        $this->k->logger->error('Gagal ' . $action . '.', ['message' => $e->getMessage()]);
        $this->k->session->flash('error', 'Terjadi kesalahan saat ' . $action . '.');
    }
}
