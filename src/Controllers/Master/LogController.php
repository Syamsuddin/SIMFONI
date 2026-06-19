<?php

declare(strict_types=1);

namespace App\Controllers\Master;

use App\Core\Kernel;
use App\Core\Request;
use App\Core\Response;
use App\Repositories\ActivityLogRepository;
use App\Repositories\LoginLogRepository;
use App\Repositories\SecurityLogRepository;
use Throwable;

/**
 * Master Log — penampil log sistem READ-ONLY (ADMIN).
 *
 * Tiga tab: aktivitas (activity_logs), login (login_logs), keamanan
 * (security_logs). Hanya GET; tidak ada mutasi sehingga tidak perlu CSRF.
 * Otorisasi ADMIN ditegakkan oleh RoleMiddleware (route meta roles=>['ADMIN']).
 */
final class LogController
{
    private const PER_PAGE = 20;
    private const BASE = '/master/log';
    private const TABS = ['aktivitas', 'login', 'keamanan'];

    public function __construct(private readonly Kernel $k)
    {
    }

    public function index(Request $req, array $params = []): Response|string
    {
        $tab = in_array($req->get('tab'), self::TABS, true)
            ? (string) $req->get('tab')
            : 'aktivitas';
        $page = max(1, (int) $req->get('page', 1));
        $offset = ($page - 1) * self::PER_PAGE;

        $rows = [];
        $total = 0;
        if ($this->k->db->isConnected()) {
            try {
                [$rows, $total] = $this->load($tab, $offset);
            } catch (Throwable $e) {
                $this->k->logger->error('Gagal memuat log sistem.', [
                    'tab'     => $tab,
                    'message' => $e->getMessage(),
                ]);
                $this->k->session->flash('error', 'Terjadi kesalahan saat memuat log.');
            }
        } else {
            $this->k->session->flash('error', 'Database tidak tersedia.');
        }

        return $this->k->view->render('pages/master/log/index', [
            'title'      => 'Log Sistem',
            'tab'        => $tab,
            'rows'       => $rows,
            'page'       => $page,
            'perPage'    => self::PER_PAGE,
            'total'      => $total,
            'totalPages' => (int) max(1, (int) ceil($total / self::PER_PAGE)),
            'baseUrl'    => self::BASE,
        ]);
    }

    /**
     * Ambil satu halaman log sesuai tab beserta total barisnya.
     *
     * @return array{0:array<int,array<string,mixed>>,1:int}
     */
    private function load(string $tab, int $offset): array
    {
        $repo = match ($tab) {
            'login'    => new LoginLogRepository($this->k->db),
            'keamanan' => new SecurityLogRepository($this->k->db),
            default    => new ActivityLogRepository($this->k->db),
        };

        return [$repo->paginate(self::PER_PAGE, $offset), $repo->count()];
    }
}
