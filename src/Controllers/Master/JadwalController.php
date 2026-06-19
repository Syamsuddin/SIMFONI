<?php

declare(strict_types=1);

namespace App\Controllers\Master;

use App\Core\Kernel;
use App\Core\Request;
use App\Core\Response;
use App\Core\Validator;
use App\Repositories\JadwalRepository;
use App\Repositories\TahapanRepository;
use Throwable;

/**
 * Master Jadwal Evaluasi — CRUD jadwal tahapan evaluasi per tahun (ADMIN).
 *
 * Otorisasi ADMIN ditegakkan oleh RoleMiddleware (route meta roles=>['ADMIN']);
 * CSRF oleh CsrfMiddleware. Controller fokus pada validasi + orkestrasi.
 * Mengikuti pola modul referensi OpdController.
 */
final class JadwalController
{
    private const PER_PAGE = 20;
    private const BASE = '/master/jadwal';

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
        $tahunList = [];
        $tahapanList = [];
        if ($this->k->db->isConnected()) {
            try {
                $repo = new JadwalRepository($this->k->db);
                $rows = $repo->paginate($search, self::PER_PAGE, $offset);
                $total = $repo->count($search);
                $tahunList = $repo->tahunOptions();
                $tahapanList = (new TahapanRepository($this->k->db))->all();
            } catch (Throwable $e) {
                $this->k->logger->error('Gagal memuat daftar jadwal.', ['message' => $e->getMessage()]);
                $this->k->session->flash('error', 'Terjadi kesalahan saat memuat data.');
            }
        } else {
            $this->k->session->flash('error', 'Database tidak tersedia.');
        }

        return $this->k->view->render('pages/master/jadwal/index', [
            'title'       => 'Master Jadwal Evaluasi',
            'rows'        => $rows,
            'tahunList'   => $tahunList,
            'tahapanList' => $tahapanList,
            'q'           => $search,
            'page'        => $page,
            'perPage'     => self::PER_PAGE,
            'total'       => $total,
            'totalPages'  => (int) max(1, (int) ceil($total / self::PER_PAGE)),
            'baseUrl'     => self::BASE,
        ]);
    }

    public function store(Request $req, array $params = []): Response|string
    {
        $data = $this->input($req);
        $error = $this->validate($data);
        if ($error !== null) {
            $this->k->session->flash('error', $error);
            $this->k->session->setOldInput($data);

            return redirect(self::BASE);
        }

        try {
            $repo = new JadwalRepository($this->k->db);
            $tahapanNama = $this->resolveTahapanNama($data['tahapan_id']);
            $repo->create(
                $data['tahun_id'],
                $data['tahapan_id'],
                $tahapanNama,
                $data['mulai'],
                $data['selesai'],
                $data['aktif']
            );
            $this->k->session->flash('success', 'Jadwal berhasil ditambahkan.');
        } catch (Throwable $e) {
            $this->fail('menambah jadwal', $e);
        }

        return redirect(self::BASE);
    }

    public function update(Request $req, array $params = []): Response|string
    {
        $id = (int) ($params['id'] ?? 0);
        $data = $this->input($req);
        $error = $this->validate($data);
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
            $repo = new JadwalRepository($this->k->db);
            if ($repo->find($id) === null) {
                $this->k->session->flash('error', 'Data jadwal tidak ditemukan.');

                return redirect(self::BASE);
            }
            $tahapanNama = $this->resolveTahapanNama($data['tahapan_id']);
            $repo->update(
                $id,
                $data['tahun_id'],
                $data['tahapan_id'],
                $tahapanNama,
                $data['mulai'],
                $data['selesai'],
                $data['aktif']
            );
            $this->k->session->flash('success', 'Jadwal berhasil diperbarui.');
        } catch (Throwable $e) {
            $this->fail('memperbarui jadwal', $e);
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
            $repo = new JadwalRepository($this->k->db);
            $repo->delete($id);
            $this->k->session->flash('success', 'Jadwal berhasil dihapus.');
        } catch (Throwable $e) {
            $this->k->logger->warning('Gagal menghapus jadwal.', ['id' => $id, 'message' => $e->getMessage()]);
            $this->k->session->flash('error', 'Jadwal tidak dapat dihapus karena masih memiliki relasi terkait.');
        }

        return redirect(self::BASE);
    }

    // --- helpers ----------------------------------------------------------

    /**
     * @return array{tahun_id:int,tahapan_id:?int,mulai:string,selesai:string,aktif:int}
     */
    private function input(Request $req): array
    {
        $tahapanId = (int) $req->input('tahapan_id', 0);

        return [
            'tahun_id'   => (int) $req->input('tahun_id', 0),
            'tahapan_id' => $tahapanId > 0 ? $tahapanId : null,
            'mulai'      => trim((string) $req->input('mulai', '')),
            'selesai'    => trim((string) $req->input('selesai', '')),
            'aktif'      => (int) $req->input('aktif', 0) === 1 ? 1 : 0,
        ];
    }

    /**
     * @param array{tahun_id:int,tahapan_id:?int,mulai:string,selesai:string,aktif:int} $data
     */
    private function validate(array $data): ?string
    {
        if (!$this->k->db->isConnected()) {
            return 'Database tidak tersedia, coba lagi nanti.';
        }

        $validator = new Validator(
            [
                'tahun_id'   => (string) $data['tahun_id'],
                'tahapan_id' => (string) ($data['tahapan_id'] ?? ''),
                'mulai'      => $data['mulai'],
                'selesai'    => $data['selesai'],
            ],
            [
                'tahun_id'   => 'required',
                'tahapan_id' => 'required',
                'mulai'      => 'required',
                'selesai'    => 'required',
            ]
        );
        if ($validator->fails()) {
            return 'Tahun, tahapan, tanggal mulai, dan tanggal selesai wajib diisi.';
        }

        if (!$this->isValidDate($data['mulai']) || !$this->isValidDate($data['selesai'])) {
            return 'Format tanggal tidak valid (gunakan YYYY-MM-DD).';
        }

        if ($data['mulai'] > $data['selesai']) {
            return 'Tanggal selesai tidak boleh lebih awal dari tanggal mulai.';
        }

        $repo = new JadwalRepository($this->k->db);
        if (!$repo->tahunExists($data['tahun_id'])) {
            return 'Tahun yang dipilih tidak ditemukan.';
        }

        if ($data['tahapan_id'] === null
            || !(new TahapanRepository($this->k->db))->exists($data['tahapan_id'])) {
            return 'Tahapan yang dipilih tidak ditemukan.';
        }

        return null;
    }

    /** Ambil nama_tahapan untuk disimpan denormalised pada kolom `tahapan`. */
    private function resolveTahapanNama(?int $tahapanId): string
    {
        if ($tahapanId === null) {
            return '';
        }
        $row = (new TahapanRepository($this->k->db))->find($tahapanId);

        return (string) ($row['nama_tahapan'] ?? '');
    }

    /** Validasi tanggal ketat dalam format YYYY-MM-DD. */
    private function isValidDate(string $value): bool
    {
        $d = \DateTimeImmutable::createFromFormat('Y-m-d', $value);

        return $d !== false && $d->format('Y-m-d') === $value;
    }

    private function fail(string $action, Throwable $e): void
    {
        $this->k->logger->error('Gagal ' . $action . '.', ['message' => $e->getMessage()]);
        $this->k->session->flash('error', 'Terjadi kesalahan saat ' . $action . '.');
    }
}
