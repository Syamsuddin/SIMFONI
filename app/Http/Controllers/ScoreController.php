<?php

namespace App\Http\Controllers;

use App\Models\EvaluasiUnit;
use App\Services\ScoringService;

class ScoreController extends Controller
{
    public function show(EvaluasiUnit $evaluasi, ScoringService $scoring)
    {
        $this->authorizeAccess($evaluasi);

        $evaluasi->load([
            'unit.opd',
            'instrumen.aspeks.subAspeks.pernyataans.pilihans',
        ]);

        $hasil = $scoring->hitung($evaluasi, 'mandiri');

        return view('score.show', compact('evaluasi', 'hasil'));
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
