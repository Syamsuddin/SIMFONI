<?php

namespace App\Http\Controllers;

use App\Models\EvaluasiUnit;
use App\Models\HasilEvaluasi;
use App\Models\Opd;
use App\Models\PeriodeEvaluasi;
use App\Models\Unit;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        $periodeAktif = PeriodeEvaluasi::where('status', '!=', 'SELESAI')
            ->latest('tahun')
            ->first();

        $data = [
            'totalOpd' => Opd::count(),
            'totalUser' => User::where('is_active', true)->count(),
            'totalUnit' => Unit::count(),
            'periodeAktif' => $periodeAktif,
        ];

        if ($periodeAktif) {
            $evaluasiQuery = EvaluasiUnit::where('periode_id', $periodeAktif->id);

            if ($user->isOperatorOpd()) {
                $evaluasiQuery->whereHas('unit', fn ($q) => $q->where('opd_id', $user->opd_id));
            } elseif ($user->isAuditor()) {
                $assignedOpdIds = $periodeAktif->penugasanAuditor()
                    ->where('auditor_id', $user->id)
                    ->pluck('opd_id');
                $evaluasiQuery->whereHas('unit', fn ($q) => $q->whereIn('opd_id', $assignedOpdIds));
            }

            $data['totalEvaluasi'] = (clone $evaluasiQuery)->count();
            $data['evaluasiSelesai'] = (clone $evaluasiQuery)
                ->whereIn('status_pengisian', ['mandiri_selesai', 'final_selesai'])
                ->count();
        }

        $periodeSelesai = PeriodeEvaluasi::where('status', 'SELESAI')
            ->latest('tahun')
            ->first();

        if ($periodeSelesai) {
            $hasilQuery = HasilEvaluasi::whereHas('evaluasiUnit', fn ($q) => $q->where('periode_id', $periodeSelesai->id));

            if ($user->isOperatorOpd()) {
                $hasilQuery->whereHas('evaluasiUnit.unit', fn ($q) => $q->where('opd_id', $user->opd_id));
            }

            $data['periodeSelesai'] = $periodeSelesai;
            $data['hasilRekap'] = $hasilQuery->with('evaluasiUnit.unit.opd')->get();
        }

        return view('dashboard', $data);
    }
}
