<?php

declare(strict_types=1);

namespace App\Controllers\Master;

use App\Core\Kernel;
use App\Core\Request;
use App\Core\Response;
use App\Repositories\SettingRepository;
use App\Repositories\TahunRepository;
use Throwable;

/**
 * Master Pengaturan — pengaturan aplikasi (ADMIN).
 *
 * Berbeda dari aplikasi lama yang menulis ke lib/config.php (lubang keamanan
 * H9), modul ini menyimpan pengaturan ke tabel key-value `app_settings`.
 * TIDAK ada berkas PHP yang ditulis. Hanya kunci yang masuk allow-list yang
 * boleh disimpan — kunci sembarang ditolak.
 *
 * Otorisasi ADMIN ditegakkan oleh RoleMiddleware; CSRF oleh CsrfMiddleware.
 */
final class PengaturanController
{
    private const BASE = '/master/pengaturan';

    /**
     * Kunci pengaturan yang boleh diedit beserta nilai default-nya.
     * Apa pun di luar daftar ini ditolak saat penyimpanan.
     *
     * @var array<string,string>
     */
    private const ALLOWED = [
        'app_name'        => '',
        'instansi'        => '',
        'marquee_default' => '',
    ];

    public function __construct(private readonly Kernel $k)
    {
    }

    public function index(Request $req, array $params = []): Response|string
    {
        $settings = self::ALLOWED;

        if ($this->k->db->isConnected()) {
            try {
                $stored = (new SettingRepository($this->k->db))->all();
                foreach (self::ALLOWED as $key => $default) {
                    if (array_key_exists($key, $stored) && $stored[$key] !== null) {
                        $settings[$key] = (string) $stored[$key];
                    }
                }
            } catch (Throwable $e) {
                $this->k->logger->error('Gagal memuat pengaturan aplikasi.', ['message' => $e->getMessage()]);
                $this->k->session->flash('error', 'Terjadi kesalahan saat memuat pengaturan.');
            }
        } else {
            $this->k->session->flash('error', 'Database tidak tersedia.');
        }

        // Nilai default app_name diturunkan dari config bila belum diatur.
        if ($settings['app_name'] === '') {
            $settings['app_name'] = (string) config('app.name', 'SIMFONI');
        }

        return $this->k->view->render('pages/master/pengaturan/index', [
            'title'    => 'Pengaturan',
            'settings' => $settings,
            'baseUrl'  => self::BASE,
            'system'   => $this->systemInfo(),
        ]);
    }

    public function update(Request $req, array $params = []): Response|string
    {
        if (!$this->k->db->isConnected()) {
            $this->k->session->flash('error', 'Database tidak tersedia, coba lagi nanti.');

            return redirect(self::BASE);
        }

        // Hanya kunci di allow-list yang diterima. Kunci sembarang diabaikan.
        $pairs = [];
        foreach (array_keys(self::ALLOWED) as $key) {
            $value = trim((string) $req->input($key, ''));
            $pairs[$key] = $value === '' ? null : $value;
        }

        // Batas panjang wajar untuk mencegah penyalahgunaan kolom TEXT.
        if (mb_strlen((string) $pairs['app_name']) > 100
            || mb_strlen((string) $pairs['instansi']) > 150
            || mb_strlen((string) $pairs['marquee_default']) > 500) {
            $this->k->session->flash('error', 'Nilai pengaturan melebihi batas panjang yang diizinkan.');
            $this->k->session->setOldInput($pairs);

            return redirect(self::BASE);
        }

        try {
            $ok = (new SettingRepository($this->k->db))->setMany($pairs);
            if ($ok) {
                $this->k->session->flash('success', 'Pengaturan berhasil disimpan.');
            } else {
                $this->k->session->flash('error', 'Pengaturan gagal disimpan. Pastikan migrasi basis data sudah dijalankan.');
            }
        } catch (Throwable $e) {
            $this->k->logger->error('Gagal menyimpan pengaturan.', ['message' => $e->getMessage()]);
            $this->k->session->flash('error', 'Terjadi kesalahan saat menyimpan pengaturan.');
        }

        return redirect(self::BASE);
    }

    // --- helpers ----------------------------------------------------------

    /**
     * Informasi sistem read-only untuk panel di halaman pengaturan.
     *
     * @return array<string,string>
     */
    private function systemInfo(): array
    {
        $tahunAktif = '—';
        if ($this->k->db->isConnected()) {
            try {
                $active = (new TahunRepository($this->k->db))->active();
                if ($active !== null) {
                    $tahunAktif = (string) ($active['nama_tahun'] ?? '—');
                }
            } catch (Throwable $e) {
                $this->k->logger->warning('Gagal memuat tahun aktif.', ['message' => $e->getMessage()]);
            }
        }

        return [
            'tahun_aktif' => $tahunAktif,
            'environment' => (string) config('app.env', 'production'),
            'php_version' => PHP_VERSION,
            'db_status'   => $this->k->db->isConnected() ? 'Terhubung' : 'Tidak terhubung',
        ];
    }
}
