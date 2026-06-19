<?php

declare(strict_types=1);

namespace App\Controllers\Master;

use App\Core\Kernel;
use App\Core\Request;
use App\Core\Response;
use App\Core\Validator;
use App\Repositories\OpdRepository;
use App\Repositories\UnitKearsipanRepository;
use App\Repositories\UnitPengolahRepository;
use Throwable;

/**
 * Master Organisasi — kelola Unit Kearsipan (UK) & Unit Pengolah (UP)
 * di bawah tiap OPD (ADMIN).
 *
 * Otorisasi ADMIN ditegakkan oleh RoleMiddleware (route meta roles=>['ADMIN']);
 * CSRF oleh CsrfMiddleware. Controller ini fokus pada validasi + orkestrasi.
 * Mengikuti pola modul referensi OpdController.
 */
final class OrganisasiController
{
    private const BASE = '/master/organisasi';

    public function __construct(private readonly Kernel $k)
    {
    }

    public function index(Request $req, array $params = []): Response|string
    {
        $opds = [];
        $ukByOpd = [];
        $upByOpd = [];

        if ($this->k->db->isConnected()) {
            try {
                $opdRepo = new OpdRepository($this->k->db);
                $ukRepo = new UnitKearsipanRepository($this->k->db);
                $upRepo = new UnitPengolahRepository($this->k->db);

                $opds = $opdRepo->all();

                foreach ($ukRepo->allWithOpd() as $uk) {
                    $ukByOpd[(int) $uk['opd_id']][] = $uk;
                }
                foreach ($upRepo->allWithOpd() as $up) {
                    $upByOpd[(int) $up['opd_id']][] = $up;
                }
            } catch (Throwable $e) {
                $this->k->logger->error('Gagal memuat data organisasi.', ['message' => $e->getMessage()]);
                $this->k->session->flash('error', 'Terjadi kesalahan saat memuat data.');
            }
        } else {
            $this->k->session->flash('error', 'Database tidak tersedia.');
        }

        return $this->k->view->render('pages/master/organisasi/index', [
            'title'   => 'Master Organisasi',
            'opds'    => $opds,
            'ukByOpd' => $ukByOpd,
            'upByOpd' => $upByOpd,
            'baseUrl' => self::BASE,
        ]);
    }

    // --- Unit Kearsipan ---------------------------------------------------

    public function storeUk(Request $req, array $params = []): Response|string
    {
        return $this->store($req, 'uk');
    }

    public function updateUk(Request $req, array $params = []): Response|string
    {
        return $this->updateUnit($req, $params, 'uk');
    }

    public function destroyUk(Request $req, array $params = []): Response|string
    {
        return $this->destroyUnit($params, 'uk');
    }

    // --- Unit Pengolah ----------------------------------------------------

    public function storeUp(Request $req, array $params = []): Response|string
    {
        return $this->store($req, 'up');
    }

    public function updateUp(Request $req, array $params = []): Response|string
    {
        return $this->updateUnit($req, $params, 'up');
    }

    public function destroyUp(Request $req, array $params = []): Response|string
    {
        return $this->destroyUnit($params, 'up');
    }

    // --- shared orchestration --------------------------------------------

    private function store(Request $req, string $type): Response
    {
        $data = $this->input($req);
        $error = $this->validate($data);
        if ($error !== null) {
            $this->k->session->flash('error', $error);
            $this->k->session->setOldInput($data);

            return redirect(self::BASE);
        }

        try {
            $repo = $this->repo($type);
            $repo->create(
                $data['opd_id'],
                $data['nama_unit'],
                $data['penanggung_jawab'],
                $data['kontak'],
                $data['alamat'],
                $data['aktif']
            );
            $this->k->session->flash('success', $this->label($type) . ' berhasil ditambahkan.');
        } catch (Throwable $e) {
            $this->fail('menambah ' . $this->label($type), $e);
        }

        return redirect(self::BASE);
    }

    private function updateUnit(Request $req, array $params, string $type): Response
    {
        $id = (int) ($params['id'] ?? 0);
        if ($id <= 0) {
            $this->k->session->flash('error', 'ID tidak valid.');

            return redirect(self::BASE);
        }

        $data = $this->input($req);
        $error = $this->validate($data);
        if ($error !== null) {
            $this->k->session->flash('error', $error);
            $this->k->session->setOldInput($data);

            return redirect(self::BASE);
        }

        try {
            $repo = $this->repo($type);
            if ($repo->find($id) === null) {
                $this->k->session->flash('error', 'Data ' . $this->label($type) . ' tidak ditemukan.');

                return redirect(self::BASE);
            }
            $repo->update(
                $id,
                $data['opd_id'],
                $data['nama_unit'],
                $data['penanggung_jawab'],
                $data['kontak'],
                $data['alamat'],
                $data['aktif']
            );
            $this->k->session->flash('success', $this->label($type) . ' berhasil diperbarui.');
        } catch (Throwable $e) {
            $this->fail('memperbarui ' . $this->label($type), $e);
        }

        return redirect(self::BASE);
    }

    private function destroyUnit(array $params, string $type): Response
    {
        $id = (int) ($params['id'] ?? 0);
        if ($id <= 0) {
            $this->k->session->flash('error', 'ID tidak valid.');

            return redirect(self::BASE);
        }

        try {
            $this->repo($type)->delete($id);
            $this->k->session->flash('success', $this->label($type) . ' berhasil dihapus.');
        } catch (Throwable $e) {
            // FK RESTRICT (mis. masih dipakai assignment) → pesan ramah, detail di-log.
            $this->k->logger->warning('Gagal menghapus ' . $this->label($type) . '.', [
                'id'      => $id,
                'message' => $e->getMessage(),
            ]);
            $this->k->session->flash(
                'error',
                $this->label($type) . ' tidak dapat dihapus karena masih memiliki relasi terkait.'
            );
        }

        return redirect(self::BASE);
    }

    // --- helpers ----------------------------------------------------------

    private function repo(string $type): UnitKearsipanRepository|UnitPengolahRepository
    {
        return $type === 'uk'
            ? new UnitKearsipanRepository($this->k->db)
            : new UnitPengolahRepository($this->k->db);
    }

    private function label(string $type): string
    {
        return $type === 'uk' ? 'Unit Kearsipan' : 'Unit Pengolah';
    }

    /**
     * @return array{opd_id:int,nama_unit:string,penanggung_jawab:?string,kontak:?string,alamat:?string,aktif:int}
     */
    private function input(Request $req): array
    {
        $penanggungJawab = trim((string) $req->input('penanggung_jawab', ''));
        $kontak = trim((string) $req->input('kontak', ''));
        $alamat = trim((string) $req->input('alamat', ''));

        return [
            'opd_id'           => (int) $req->input('opd_id', 0),
            'nama_unit'        => trim((string) $req->input('nama_unit', '')),
            'penanggung_jawab' => $penanggungJawab === '' ? null : $penanggungJawab,
            'kontak'           => $kontak === '' ? null : $kontak,
            'alamat'           => $alamat === '' ? null : $alamat,
            'aktif'            => $req->input('aktif') !== null ? 1 : 0,
        ];
    }

    /**
     * @param array{opd_id:int,nama_unit:string,penanggung_jawab:?string,kontak:?string,alamat:?string,aktif:int} $data
     */
    private function validate(array $data): ?string
    {
        if (!$this->k->db->isConnected()) {
            return 'Database tidak tersedia, coba lagi nanti.';
        }

        $validator = new Validator(
            [
                'nama_unit'        => $data['nama_unit'],
                'penanggung_jawab' => (string) $data['penanggung_jawab'],
                'kontak'           => (string) $data['kontak'],
            ],
            [
                'nama_unit'        => 'required|min:2|max:100',
                'penanggung_jawab' => 'max:100',
                'kontak'           => 'max:50',
            ]
        );
        if ($validator->fails()) {
            return 'Nama unit wajib diisi (2–100 karakter); penanggung jawab maks 100 dan kontak maks 50 karakter.';
        }

        if ($data['opd_id'] <= 0) {
            return 'OPD wajib dipilih.';
        }
        $opdRepo = new OpdRepository($this->k->db);
        if ($opdRepo->find($data['opd_id']) === null) {
            return 'OPD yang dipilih tidak valid.';
        }

        return null;
    }

    private function fail(string $action, Throwable $e): void
    {
        $this->k->logger->error('Gagal ' . $action . '.', ['message' => $e->getMessage()]);
        $this->k->session->flash('error', 'Terjadi kesalahan saat ' . $action . '.');
    }
}
