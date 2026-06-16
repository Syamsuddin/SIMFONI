<?php

namespace App\Services;

use App\Models\EvaluasiUnit;
use Barryvdh\DomPDF\Facade\Pdf;

class RhasPdfService
{
    public function generateRhasSementara(EvaluasiUnit $evaluasi): \Barryvdh\DomPDF\PDF
    {
        return $this->generateRhas($evaluasi, 'Sementara', 'pilihan_mandiri_id', 'catatan_mandiri');
    }

    public function generateRhasFinal(EvaluasiUnit $evaluasi): \Barryvdh\DomPDF\PDF
    {
        return $this->generateRhas($evaluasi, 'Final', 'pilihan_nilai_final_id', 'catatan_final');
    }

    public function generateRekapitulasi(EvaluasiUnit $evaluasi, array $hasil): \Barryvdh\DomPDF\PDF
    {
        $evaluasi->load(['unit.opd', 'instrumen']);
        $unitLabel = $evaluasi->unit->isUK() ? 'Unit Kearsipan' : 'Unit Pengolah';

        return Pdf::loadView('pdf.rekapitulasi', [
            'evaluasi' => $evaluasi,
            'hasil' => $hasil,
            'unitLabel' => $unitLabel,
        ])->setPaper('a4', 'portrait');
    }

    public function generateUraian(EvaluasiUnit $evaluasi): \Barryvdh\DomPDF\PDF
    {
        $evaluasi->load([
            'unit.opd',
            'instrumen.aspeks.subAspeks.pernyataans',
            'jawabans.pernyataan',
        ]);

        $jawabans = $evaluasi->jawabans->keyBy('pernyataan_id');
        $unitLabel = $evaluasi->unit->isUK() ? 'Unit Kearsipan' : 'Unit Pengolah';

        return Pdf::loadView('pdf.uraian', [
            'evaluasi' => $evaluasi,
            'jawabans' => $jawabans,
            'unitLabel' => $unitLabel,
        ])->setPaper('a4', 'portrait');
    }

    private function generateRhas(EvaluasiUnit $evaluasi, string $jenis, string $pilihanCol, string $catatanCol): \Barryvdh\DomPDF\PDF
    {
        $evaluasi->load([
            'unit.opd',
            'instrumen.aspeks.subAspeks.pernyataans.pilihans',
            'instrumen.aspeks.subAspeks.bagians.pernyataans.pilihans',
            'jawabans.pernyataan',
        ]);

        $jawabans = $evaluasi->jawabans->keyBy('pernyataan_id');
        $unitLabel = $evaluasi->unit->isUK() ? 'Unit Kearsipan' : 'Unit Pengolah';

        return Pdf::loadView('pdf.rhas', [
            'evaluasi' => $evaluasi,
            'jawabans' => $jawabans,
            'unitLabel' => $unitLabel,
            'jenis' => $jenis,
            'pilihanCol' => $pilihanCol,
            'catatanCol' => $catatanCol,
        ])->setPaper('a4', 'portrait');
    }
}
