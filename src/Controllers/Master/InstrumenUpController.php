<?php

declare(strict_types=1);

namespace App\Controllers\Master;

/**
 * Master Instrumen UP — CRUD pernyataan instrumen Unit Pengolah (ADMIN).
 *
 * Identik dengan InstrumenUkController kecuali tipe/base/label; seluruh logika
 * validasi, CRUD instrumen, dan pengelolaan pilihan jawaban diwarisi.
 * `tipe` ditetapkan ke 'up' di sini sehingga input mentah tidak pernah
 * menentukan tipe instrumen.
 */
final class InstrumenUpController extends InstrumenUkController
{
    protected function tipe(): string
    {
        return 'up';
    }

    protected function base(): string
    {
        return '/master/instrumen-up';
    }

    protected function label(): string
    {
        return 'Instrumen UP';
    }
}
