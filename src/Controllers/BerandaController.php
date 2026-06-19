<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Kernel;
use App\Core\Request;
use App\Core\Response;
use App\Repositories\TahunRepository;
use Throwable;

/**
 * Home / dashboard (ARCH_CONTRACTS §10).
 *
 * Renders both the public and the authenticated variants of beranda/index.
 * Every database read is guarded by Kernel::db()->isConnected(); when the
 * database is unavailable the page still renders in a degraded state
 * ("database tidak tersedia") exactly like the old beranda, never fataling.
 */
final class BerandaController
{
    public function __construct(private readonly Kernel $k)
    {
    }

    public function index(Request $req, array $params = []): Response|string
    {
        $user = $this->k->auth->user();
        $isAuthenticated = $user !== null;

        $dbAvailable = $this->k->db->isConnected();

        $tahunAktif = null;
        if ($dbAvailable) {
            try {
                $tahun = new TahunRepository($this->k->db);
                $tahunAktif = $tahun->active(); // ['id','nama_tahun','aktif'] | null
            } catch (Throwable $e) {
                // Never leak internals or fatal the home page; degrade quietly.
                $this->k->logger->warning('Gagal memuat tahun aktif untuk beranda.', [
                    'message' => $e->getMessage(),
                ]);
                $dbAvailable = false;
            }
        }

        // TODO: source the tahapan (evaluation phase) from DB once the schedule
        // module exists. For now it is derived from the active tahun row if a
        // 'tahapan' column is ever present, else left null (rendered as "-").
        $tahapanAktif = is_array($tahunAktif) && isset($tahunAktif['tahapan'])
            ? (string) $tahunAktif['tahapan']
            : null;

        // TODO: replace these example ranking tables with DB-sourced rankings
        // when the reporting module lands. Mirrors the static sample data shown
        // on the old public beranda page.
        $peringkatUk = $this->examplePeringkatUk();
        $peringkatUp = $this->examplePeringkatUp();

        $sessionRemaining = $this->sessionRemaining($isAuthenticated);

        $html = $this->k->view->render('pages/beranda/index', [
            'title'             => 'Beranda',
            'is_authenticated'  => $isAuthenticated,
            'user'              => $user,
            'db_available'      => $dbAvailable,
            'tahun_aktif'       => $tahunAktif,
            'tahapan_aktif'     => $tahapanAktif,
            'peringkat_uk'      => $peringkatUk,
            'peringkat_up'      => $peringkatUp,
            'session_remaining' => $sessionRemaining,
        ]);

        return Response::html($html);
    }

    /**
     * Seconds remaining before the idle session expires (authenticated only).
     */
    private function sessionRemaining(bool $isAuthenticated): int
    {
        if (!$isAuthenticated) {
            return 0;
        }

        $lifetime = (int) $this->k->config->get('app.session.lifetime', 3600);
        $last = $this->k->session->get('_last_activity');
        if (!is_int($last)) {
            return $lifetime;
        }

        $remaining = $lifetime - (time() - $last);

        return $remaining > 0 ? $remaining : 0;
    }

    /**
     * TODO: example UK ranking data — replace with DB-sourced rankings later.
     *
     * @return array<int,array{peringkat:int,nama_opd:string,nilai:float,kategori:string}>
     */
    private function examplePeringkatUk(): array
    {
        return [
            ['peringkat' => 1, 'nama_opd' => 'Dinas Pendidikan',   'nilai' => 92.5, 'kategori' => 'Sangat Baik'],
            ['peringkat' => 2, 'nama_opd' => 'Dinas Kesehatan',    'nilai' => 88.0, 'kategori' => 'Sangat Baik'],
            ['peringkat' => 3, 'nama_opd' => 'Badan Kepegawaian',  'nilai' => 81.3, 'kategori' => 'Baik'],
            ['peringkat' => 4, 'nama_opd' => 'Dinas PUPR',         'nilai' => 76.7, 'kategori' => 'Baik'],
            ['peringkat' => 5, 'nama_opd' => 'Sekretariat Daerah', 'nilai' => 70.1, 'kategori' => 'Cukup'],
        ];
    }

    /**
     * TODO: example UP ranking data — replace with DB-sourced rankings later.
     *
     * @return array<int,array{peringkat:int,nama_opd:string,nilai:float,kategori:string}>
     */
    private function examplePeringkatUp(): array
    {
        return [
            ['peringkat' => 1, 'nama_opd' => 'Dinas Komunikasi',  'nilai' => 90.0, 'kategori' => 'Sangat Baik'],
            ['peringkat' => 2, 'nama_opd' => 'Dinas Sosial',      'nilai' => 85.4, 'kategori' => 'Sangat Baik'],
            ['peringkat' => 3, 'nama_opd' => 'Dinas Pertanian',   'nilai' => 79.8, 'kategori' => 'Baik'],
            ['peringkat' => 4, 'nama_opd' => 'Dinas Perhubungan', 'nilai' => 74.2, 'kategori' => 'Baik'],
            ['peringkat' => 5, 'nama_opd' => 'Inspektorat',       'nilai' => 68.5, 'kategori' => 'Cukup'],
        ];
    }
}
