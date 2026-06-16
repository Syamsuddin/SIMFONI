<?php

namespace App\Http\Controllers;

use App\Models\EvaluasiUnit;
use App\Models\JawabanPernyataan;
use App\Models\PeriodeEvaluasi;
use Illuminate\Http\Request;

class EvaluasiController extends Controller
{
    public function index(PeriodeEvaluasi $periode)
    {
        $user = auth()->user();
        $query = EvaluasiUnit::with(['unit.opd', 'instrumen'])
            ->where('periode_id', $periode->id);

        if ($user->isOperatorOpd()) {
            $query->whereHas('unit', fn ($q) => $q->where('opd_id', $user->opd_id));
        }

        $evaluasis = $query->get()->groupBy('unit.opd.nama');

        return view('evaluasi.index', compact('periode', 'evaluasis'));
    }

    public function show(EvaluasiUnit $evaluasi)
    {
        $this->authorizeAccess($evaluasi);

        $evaluasi->load([
            'unit.opd',
            'instrumen.aspeks.subAspeks.pernyataans.pilihans',
            'instrumen.aspeks.subAspeks.bagians.pernyataans.pilihans',
        ]);

        $jawabans = $evaluasi->jawabans()
            ->with(['buktiDukungs', 'pilihanMandiri'])
            ->get()
            ->keyBy('pernyataan_id');

        $isFinal = $evaluasi->periode->status === 'EVALUASI_FINAL';

        return view('evaluasi.show', compact('evaluasi', 'jawabans', 'isFinal'));
    }

    public function saveJawaban(Request $request, EvaluasiUnit $evaluasi)
    {
        $this->authorizeAccess($evaluasi);
        $this->authorizeWrite($evaluasi);

        $status = $evaluasi->periode->status;
        $isFinal = $status === 'EVALUASI_FINAL';

        if ($isFinal) {
            $validated = $request->validate([
                'jawaban' => 'required|array',
                'jawaban.*.pilihan_final_id' => 'nullable|exists:pilihan,id',
                'jawaban.*.kondisi_faktual' => 'nullable|string|max:2000',
                'jawaban.*.is_na' => 'nullable|boolean',
            ]);

            foreach ($validated['jawaban'] as $pernyataanId => $data) {
                JawabanPernyataan::where('evaluasi_unit_id', $evaluasi->id)
                    ->where('pernyataan_id', $pernyataanId)
                    ->update([
                        'is_na' => ! empty($data['is_na']),
                        'pilihan_final_id' => empty($data['is_na']) ? ($data['pilihan_final_id'] ?? null) : null,
                        'kondisi_faktual' => $data['kondisi_faktual'] ?? null,
                    ]);
            }
        } else {
            $validated = $request->validate([
                'jawaban' => 'required|array',
                'jawaban.*.pilihan_mandiri_id' => 'nullable|exists:pilihan,id',
                'jawaban.*.kondisi_faktual' => 'nullable|string|max:2000',
                'jawaban.*.is_na' => 'nullable|boolean',
            ]);

            foreach ($validated['jawaban'] as $pernyataanId => $data) {
                JawabanPernyataan::updateOrCreate(
                    [
                        'evaluasi_unit_id' => $evaluasi->id,
                        'pernyataan_id' => $pernyataanId,
                    ],
                    [
                        'is_na' => ! empty($data['is_na']),
                        'pilihan_mandiri_id' => empty($data['is_na']) ? ($data['pilihan_mandiri_id'] ?? null) : null,
                        'kondisi_faktual' => $data['kondisi_faktual'] ?? null,
                    ]
                );
            }
        }

        return redirect()->route('evaluasi.show', $evaluasi)
            ->with('success', 'Jawaban berhasil disimpan.');
    }

    public function selesai(EvaluasiUnit $evaluasi)
    {
        $this->authorizeAccess($evaluasi);
        $this->authorizeWrite($evaluasi);

        $status = $evaluasi->periode->status;
        $isFinal = $status === 'EVALUASI_FINAL';

        $totalPernyataan = $evaluasi->instrumen->totalPernyataan();

        if ($isFinal) {
            $totalJawaban = $evaluasi->jawabans()
                ->where(function ($q) {
                    $q->whereNotNull('pilihan_final_id')->orWhere('is_na', true);
                })
                ->count();
        } else {
            $totalJawaban = $evaluasi->jawabans()
                ->where(function ($q) {
                    $q->whereNotNull('pilihan_mandiri_id')->orWhere('is_na', true);
                })
                ->count();
        }

        if ($totalJawaban < $totalPernyataan) {
            return back()->with('error', "Belum semua pernyataan dijawab ({$totalJawaban}/{$totalPernyataan}).");
        }

        $newStatus = $isFinal ? 'final_selesai' : 'mandiri_selesai';
        $evaluasi->update(['status_pengisian' => $newStatus]);

        $label = $isFinal ? 'Evaluasi final' : 'Evaluasi mandiri';

        return redirect()->route('evaluasi.index', $evaluasi->periode_id)
            ->with('success', "{$label} {$evaluasi->unit->nama} selesai.");
    }

    private function authorizeAccess(EvaluasiUnit $evaluasi): void
    {
        $user = auth()->user();

        if ($user->isSuperAdmin()) {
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

        abort(403, 'Anda tidak memiliki akses ke evaluasi ini.');
    }

    private function authorizeWrite(EvaluasiUnit $evaluasi): void
    {
        $user = auth()->user();
        $status = $evaluasi->periode->status;

        if ($user->isOperatorOpd() && $status !== 'EVALUASI_MANDIRI' && $status !== 'EVALUASI_FINAL') {
            abort(403, 'Evaluasi hanya bisa diisi saat tahap Evaluasi Mandiri atau Evaluasi Final.');
        }

        if ($evaluasi->status_pengisian === 'mandiri_selesai' && $status === 'EVALUASI_MANDIRI') {
            abort(403, 'Evaluasi mandiri sudah diselesaikan.');
        }

        if ($evaluasi->status_pengisian === 'final_selesai' && $status === 'EVALUASI_FINAL') {
            abort(403, 'Evaluasi final sudah diselesaikan.');
        }
    }
}
