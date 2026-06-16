<?php

namespace App\Http\Controllers;

use App\Models\EvaluasiUnit;
use App\Models\JawabanPernyataan;
use App\Models\PeriodeEvaluasi;
use Illuminate\Http\Request;

class PenilaianController extends Controller
{
    public function index(PeriodeEvaluasi $periode)
    {
        $user = auth()->user();
        $query = EvaluasiUnit::with(['unit.opd', 'instrumen'])
            ->where('periode_id', $periode->id);

        if ($user->isAuditor()) {
            $assignedOpdIds = $periode->penugasanAuditor()
                ->where('auditor_id', $user->id)
                ->pluck('opd_id');
            $query->whereHas('unit', fn ($q) => $q->whereIn('opd_id', $assignedOpdIds));
        }

        $evaluasis = $query->get()->groupBy('unit.opd.nama');
        $isFinal = $periode->status === 'PENILAIAN_FINAL';

        return view('penilaian.index', compact('periode', 'evaluasis', 'isFinal'));
    }

    public function show(EvaluasiUnit $evaluasi)
    {
        $this->authorizeAuditorAccess($evaluasi);

        $evaluasi->load([
            'unit.opd',
            'instrumen.aspeks.subAspeks.pernyataans.pilihans',
            'instrumen.aspeks.subAspeks.bagians.pernyataans.pilihans',
        ]);

        $jawabans = $evaluasi->jawabans()
            ->with(['buktiDukungs', 'pilihanMandiri'])
            ->get()
            ->keyBy('pernyataan_id');

        $isFinal = $evaluasi->periode->status === 'PENILAIAN_FINAL';

        return view('penilaian.show', compact('evaluasi', 'jawabans', 'isFinal'));
    }

    public function saveNilai(Request $request, EvaluasiUnit $evaluasi)
    {
        $this->authorizeAuditorAccess($evaluasi);
        $this->authorizeWrite($evaluasi);

        $isFinal = $evaluasi->periode->status === 'PENILAIAN_FINAL';

        if ($isFinal) {
            $validated = $request->validate([
                'jawaban' => 'required|array',
                'jawaban.*.pilihan_nilai_final_id' => 'nullable|exists:pilihan,id',
                'jawaban.*.catatan_final' => 'nullable|string|max:2000',
                'jawaban.*.rekomendasi' => 'nullable|string|max:2000',
            ]);

            foreach ($validated['jawaban'] as $pernyataanId => $data) {
                JawabanPernyataan::where('evaluasi_unit_id', $evaluasi->id)
                    ->where('pernyataan_id', $pernyataanId)
                    ->update([
                        'pilihan_nilai_final_id' => $data['pilihan_nilai_final_id'] ?? null,
                        'catatan_final' => $data['catatan_final'] ?? null,
                        'rekomendasi' => $data['rekomendasi'] ?? null,
                    ]);
            }
        } else {
            $validated = $request->validate([
                'jawaban' => 'required|array',
                'jawaban.*.pilihan_nilai_mandiri_id' => 'nullable|exists:pilihan,id',
                'jawaban.*.catatan_mandiri' => 'nullable|string|max:2000',
            ]);

            foreach ($validated['jawaban'] as $pernyataanId => $data) {
                JawabanPernyataan::where('evaluasi_unit_id', $evaluasi->id)
                    ->where('pernyataan_id', $pernyataanId)
                    ->update([
                        'pilihan_nilai_mandiri_id' => $data['pilihan_nilai_mandiri_id'] ?? null,
                        'catatan_mandiri' => $data['catatan_mandiri'] ?? null,
                    ]);
            }
        }

        return redirect()->route('penilaian.show', $evaluasi)
            ->with('success', 'Penilaian berhasil disimpan.');
    }

    private function authorizeAuditorAccess(EvaluasiUnit $evaluasi): void
    {
        $user = auth()->user();

        if ($user->isSuperAdmin()) {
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

        abort(403, 'Anda tidak memiliki akses ke penilaian ini.');
    }

    private function authorizeWrite(EvaluasiUnit $evaluasi): void
    {
        $status = $evaluasi->periode->status;

        if ($status !== 'PENILAIAN_MANDIRI' && $status !== 'PENILAIAN_FINAL') {
            abort(403, 'Penilaian hanya bisa dilakukan saat tahap Penilaian.');
        }
    }
}
