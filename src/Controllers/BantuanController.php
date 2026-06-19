<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Kernel;
use App\Core\Request;
use App\Core\Response;

/**
 * Static help pages (ARCH_CONTRACTS §10).
 *
 *  - manual    : the user manual ("Manual Book").
 *  - peraturan : archival regulations / legislation reference.
 *
 * Both are public, static pages rendered through the app layout.
 */
final class BantuanController
{
    public function __construct(private readonly Kernel $k)
    {
    }

    public function manual(Request $req, array $params = []): Response|string
    {
        return $this->k->view->render('pages/bantuan/manual', [
            'title' => 'Manual Book',
        ]);
    }

    public function peraturan(Request $req, array $params = []): Response|string
    {
        return $this->k->view->render('pages/bantuan/peraturan', [
            'title' => 'Peraturan/Perundangan Kearsipan',
        ]);
    }
}
