<?php

namespace App\Http\Controllers;

use App\Models\EvaluasiUnit;
use App\Services\RhasPdfService;
use App\Services\ScoringService;

class PdfController extends Controller
{
    public function rhasSementara(EvaluasiUnit $evaluasi, RhasPdfService $service)
    {
        $this->authorizeAccess($evaluasi);

        $filename = "RHAS_Sementara_{$evaluasi->unit->opd->kode}_{$evaluasi->unit->jenis}_{$evaluasi->periode->tahun}.pdf";

        return $service->generateRhasSementara($evaluasi)->download($filename);
    }

    public function rhasFinal(EvaluasiUnit $evaluasi, RhasPdfService $service)
    {
        $this->authorizeAccess($evaluasi);

        $filename = "RHAS_Final_{$evaluasi->unit->opd->kode}_{$evaluasi->unit->jenis}_{$evaluasi->periode->tahun}.pdf";

        return $service->generateRhasFinal($evaluasi)->download($filename);
    }

    public function rekapitulasi(EvaluasiUnit $evaluasi, RhasPdfService $pdfService, ScoringService $scoring)
    {
        $this->authorizeAccess($evaluasi);

        $hasil = $scoring->hitung($evaluasi, 'final');
        $filename = "Rekapitulasi_{$evaluasi->unit->opd->kode}_{$evaluasi->unit->jenis}_{$evaluasi->periode->tahun}.pdf";

        return $pdfService->generateRekapitulasi($evaluasi, $hasil)->download($filename);
    }

    public function uraian(EvaluasiUnit $evaluasi, RhasPdfService $service)
    {
        $this->authorizeAccess($evaluasi);

        $filename = "Uraian_{$evaluasi->unit->opd->kode}_{$evaluasi->unit->jenis}_{$evaluasi->periode->tahun}.pdf";

        return $service->generateUraian($evaluasi)->download($filename);
    }

    private function authorizeAccess(EvaluasiUnit $evaluasi): void
    {
        $user = auth()->user();

        if ($user->isSuperAdmin() || $user->isViewer()) {
            return;
        }

        if ($user->isOperatorOpd() && $user->opd_id === $evaluasi->unit->opd_id) {
            return;
        }

        if ($user->isAuditor()) {
            $assigned = $evaluasi->periode->penugasanAuditor()
                ->where('opd_id', $evaluasi->unit->opd_id)
                ->where('auditor_id', $user->id)
                ->exists();
            if ($assigned) {
                return;
            }
        }

        abort(403);
    }
}
