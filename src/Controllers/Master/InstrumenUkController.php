<?php

declare(strict_types=1);

namespace App\Controllers\Master;

use App\Core\Kernel;
use App\Core\Request;
use App\Core\Response;
use App\Core\Validator;
use App\Repositories\InstrumenRepository;
use App\Repositories\PilihanJawabanRepository;
use App\Repositories\TahunRepository;
use Throwable;

/**
 * Master Instrumen UK — CRUD pernyataan instrumen Unit Kearsipan (ADMIN).
 *
 * Otorisasi ADMIN + CSRF ditegakkan oleh router/middleware. Controller fokus
 * pada validasi + orkestrasi, mengikuti pola modul referensi OpdController.
 *
 * `tipe` ditetapkan oleh controller (uk) lewat template-method tipe()/base();
 * InstrumenUpController memperluas kelas ini dan hanya menimpa kedua hook itu.
 */
class InstrumenUkController
{
    private const PER_PAGE = 20;

    public function __construct(protected readonly Kernel $k)
    {
    }

    /** Tipe instrumen yang dikelola controller ini. */
    protected function tipe(): string
    {
        return 'uk';
    }

    /** Prefix route dasar controller ini. */
    protected function base(): string
    {
        return '/master/instrumen-uk';
    }

    /** Label manusiawi untuk judul/pesan. */
    protected function label(): string
    {
        return 'Instrumen UK';
    }

    public function index(Request $req, array $params = []): Response|string
    {
        $search = trim((string) $req->get('q', ''));
        $page = max(1, (int) $req->get('page', 1));
        $offset = ($page - 1) * self::PER_PAGE;

        $rows = [];
        $total = 0;
        $tahun = null;
        $selectedId = (int) $req->get('instrumen', 0);
        $pilihan = [];
        $selected = null;

        if (!$this->k->db->isConnected()) {
            $this->k->session->flash('error', 'Database tidak tersedia.');
        } else {
            try {
                $tahun = (new TahunRepository($this->k->db))->active();
                if ($tahun === null) {
                    $this->k->session->flash('warning', 'Belum ada tahun aktif. Aktifkan tahun terlebih dahulu.');
                } else {
                    $tahunId = (int) $tahun['id'];
                    $repo = new InstrumenRepository($this->k->db);
                    $rows = $repo->byTipe($this->tipe(), $tahunId, $search, self::PER_PAGE, $offset);
                    $total = $repo->countByTipe($this->tipe(), $tahunId, $search);

                    if ($selectedId > 0) {
                        $candidate = $repo->find($selectedId);
                        // Hanya tampilkan pilihan bila instrumen milik tipe + tahun ini.
                        if ($candidate !== null
                            && $candidate['tipe'] === $this->tipe()
                            && (int) $candidate['tahun_id'] === $tahunId) {
                            $selected = $candidate;
                            $pilihan = (new PilihanJawabanRepository($this->k->db))->byInstrumen($selectedId);
                        }
                    }
                }
            } catch (Throwable $e) {
                $this->k->logger->error('Gagal memuat daftar ' . $this->label() . '.', ['message' => $e->getMessage()]);
                $this->k->session->flash('error', 'Terjadi kesalahan saat memuat data.');
            }
        }

        return $this->k->view->render('pages/master/instrumen/index', [
            'title'      => 'Master ' . $this->label(),
            'tipe'       => $this->tipe(),
            'labelTipe'  => $this->label(),
            'rows'       => $rows,
            'q'          => $search,
            'page'       => $page,
            'perPage'    => self::PER_PAGE,
            'total'      => $total,
            'totalPages' => (int) max(1, (int) ceil($total / self::PER_PAGE)),
            'baseUrl'    => $this->base(),
            'tahun'      => $tahun,
            'selected'   => $selected,
            'pilihan'    => $pilihan,
        ]);
    }

    public function store(Request $req, array $params = []): Response|string
    {
        $tahunId = $this->activeTahunId();
        if ($tahunId === null) {
            $this->k->session->flash('error', 'Belum ada tahun aktif.');

            return redirect($this->base());
        }

        $data = $this->input($req);
        $error = $this->validate($data, $tahunId, 0);
        if ($error !== null) {
            $this->k->session->flash('error', $error);
            $this->k->session->setOldInput($data);

            return redirect($this->base());
        }

        try {
            $repo = new InstrumenRepository($this->k->db);
            $repo->create($this->tipe(), $tahunId, $data);
            $this->k->session->flash('success', $this->label() . ' berhasil ditambahkan.');
        } catch (Throwable $e) {
            $this->fail('menambah ' . $this->label(), $e);
        }

        return redirect($this->base());
    }

    public function update(Request $req, array $params = []): Response|string
    {
        $id = (int) ($params['id'] ?? 0);
        if ($id <= 0) {
            $this->k->session->flash('error', 'ID tidak valid.');

            return redirect($this->base());
        }

        $tahunId = $this->activeTahunId();
        if ($tahunId === null) {
            $this->k->session->flash('error', 'Belum ada tahun aktif.');

            return redirect($this->base());
        }

        $data = $this->input($req);
        $error = $this->validate($data, $tahunId, $id);
        if ($error !== null) {
            $this->k->session->flash('error', $error);
            $this->k->session->setOldInput($data);

            return redirect($this->base());
        }

        try {
            $repo = new InstrumenRepository($this->k->db);
            $row = $repo->find($id);
            if ($row === null || $row['tipe'] !== $this->tipe()) {
                $this->k->session->flash('error', 'Data ' . $this->label() . ' tidak ditemukan.');

                return redirect($this->base());
            }
            $repo->update($id, $data);
            $this->k->session->flash('success', $this->label() . ' berhasil diperbarui.');
        } catch (Throwable $e) {
            $this->fail('memperbarui ' . $this->label(), $e);
        }

        return redirect($this->base());
    }

    public function destroy(Request $req, array $params = []): Response|string
    {
        $id = (int) ($params['id'] ?? 0);
        if ($id <= 0) {
            $this->k->session->flash('error', 'ID tidak valid.');

            return redirect($this->base());
        }

        try {
            $repo = new InstrumenRepository($this->k->db);
            $row = $repo->find($id);
            if ($row === null || $row['tipe'] !== $this->tipe()) {
                $this->k->session->flash('error', 'Data ' . $this->label() . ' tidak ditemukan.');

                return redirect($this->base());
            }
            $repo->delete($id);
            $this->k->session->flash('success', $this->label() . ' berhasil dihapus.');
        } catch (Throwable $e) {
            // FK RESTRICT (mis. masih dipakai jawaban evaluasi) → pesan ramah, detail di-log.
            $this->k->logger->warning('Gagal menghapus ' . $this->label() . '.', ['id' => $id, 'message' => $e->getMessage()]);
            $this->k->session->flash('error', $this->label() . ' tidak dapat dihapus karena masih memiliki data terkait.');
        }

        return redirect($this->base());
    }

    /** Tambah satu pilihan jawaban untuk sebuah instrumen. */
    public function storeOption(Request $req, array $params = []): Response|string
    {
        $instrumenId = (int) ($params['id'] ?? 0);
        if ($instrumenId <= 0) {
            $this->k->session->flash('error', 'ID instrumen tidak valid.');

            return redirect($this->base());
        }

        if (!$this->k->db->isConnected()) {
            $this->k->session->flash('error', 'Database tidak tersedia.');

            return redirect($this->base());
        }

        $instrRepo = new InstrumenRepository($this->k->db);
        $instrumen = $instrRepo->find($instrumenId);
        if ($instrumen === null || $instrumen['tipe'] !== $this->tipe()) {
            $this->k->session->flash('error', 'Instrumen tidak ditemukan.');

            return redirect($this->base());
        }

        $label = trim((string) $req->input('label', ''));
        $deskripsi = trim((string) $req->input('deskripsi', ''));
        $nilaiRaw = trim((string) $req->input('nilai', ''));

        $validator = new Validator(
            ['label' => $label, 'deskripsi' => $deskripsi, 'nilai' => $nilaiRaw],
            ['label' => 'required|max:1', 'deskripsi' => 'required|max:255', 'nilai' => 'required']
        );
        if ($validator->fails() || !is_numeric($nilaiRaw)) {
            $this->k->session->flash('error', 'Label (1 karakter), nilai (angka), dan deskripsi wajib diisi.');

            return $this->backToOptions($instrumenId);
        }

        try {
            $pjRepo = new PilihanJawabanRepository($this->k->db);
            if ($pjRepo->labelExists($instrumenId, $label)) {
                $this->k->session->flash('error', 'Label pilihan "' . $label . '" sudah ada untuk instrumen ini.');

                return $this->backToOptions($instrumenId);
            }
            $pjRepo->create($instrumenId, $label, (int) $nilaiRaw, $deskripsi);
            $this->k->session->flash('success', 'Pilihan jawaban berhasil ditambahkan.');
        } catch (Throwable $e) {
            $this->fail('menambah pilihan jawaban', $e);
        }

        return $this->backToOptions($instrumenId);
    }

    /** Hapus satu pilihan jawaban. */
    public function destroyOption(Request $req, array $params = []): Response|string
    {
        $pid = (int) ($params['pid'] ?? 0);
        if ($pid <= 0) {
            $this->k->session->flash('error', 'ID pilihan tidak valid.');

            return redirect($this->base());
        }

        if (!$this->k->db->isConnected()) {
            $this->k->session->flash('error', 'Database tidak tersedia.');

            return redirect($this->base());
        }

        $instrumenId = 0;
        try {
            $pjRepo = new PilihanJawabanRepository($this->k->db);
            $row = $pjRepo->find($pid);
            if ($row === null) {
                $this->k->session->flash('error', 'Pilihan jawaban tidak ditemukan.');

                return redirect($this->base());
            }
            $instrumenId = (int) $row['instrumen_id'];
            $pjRepo->delete($pid);
            $this->k->session->flash('success', 'Pilihan jawaban berhasil dihapus.');
        } catch (Throwable $e) {
            $this->fail('menghapus pilihan jawaban', $e);
        }

        return $instrumenId > 0 ? $this->backToOptions($instrumenId) : redirect($this->base());
    }

    // --- helpers ----------------------------------------------------------

    private function activeTahunId(): ?int
    {
        if (!$this->k->db->isConnected()) {
            return null;
        }

        return (new TahunRepository($this->k->db))->activeId();
    }

    private function backToOptions(int $instrumenId): Response
    {
        return redirect($this->base() . '?instrumen=' . $instrumenId);
    }

    /**
     * @return array{kode:string,aspek:?string,sub_aspek:?string,pernyataan:string,urutan:int,aktif:int,definisi:string}
     */
    private function input(Request $req): array
    {
        $aspek = trim((string) $req->input('aspek', ''));
        $subAspek = trim((string) $req->input('sub_aspek', ''));

        return [
            'kode'       => trim((string) $req->input('kode', '')),
            'aspek'      => $aspek === '' ? null : $aspek,
            'sub_aspek'  => $subAspek === '' ? null : $subAspek,
            'pernyataan' => trim((string) $req->input('pernyataan', '')),
            'urutan'     => (int) $req->input('urutan', 0),
            'aktif'      => $req->input('aktif') !== null ? 1 : 0,
            'definisi'   => trim((string) $req->input('definisi', '')),
        ];
    }

    /**
     * @param array{kode:string,aspek:?string,sub_aspek:?string,pernyataan:string,urutan:int,aktif:int,definisi:string} $data
     */
    private function validate(array $data, int $tahunId, int $exceptId): ?string
    {
        if (!$this->k->db->isConnected()) {
            return 'Database tidak tersedia, coba lagi nanti.';
        }

        $validator = new Validator(
            ['kode' => $data['kode'], 'pernyataan' => $data['pernyataan']],
            ['kode' => 'required|max:10', 'pernyataan' => 'required']
        );
        if ($validator->fails()) {
            return 'Kode (maks 10 karakter) dan pernyataan wajib diisi.';
        }

        $repo = new InstrumenRepository($this->k->db);
        if ($repo->kodeExists($data['kode'], $this->tipe(), $tahunId, $exceptId)) {
            return 'Kode instrumen sudah terdaftar untuk tahun ini.';
        }

        return null;
    }

    private function fail(string $action, Throwable $e): void
    {
        $this->k->logger->error('Gagal ' . $action . '.', ['message' => $e->getMessage()]);
        $this->k->session->flash('error', 'Terjadi kesalahan saat ' . $action . '.');
    }
}
