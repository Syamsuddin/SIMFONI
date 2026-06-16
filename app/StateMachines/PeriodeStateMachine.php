<?php

namespace App\StateMachines;

use App\Models\EvaluasiUnit;
use App\Models\HasilEvaluasi;
use App\Models\Instrumen;
use App\Models\Opd;
use App\Models\PeriodeEvaluasi;
use App\Models\Unit;
use App\Services\ScoringService;
use InvalidArgumentException;

class PeriodeStateMachine
{
    private const TRANSITIONS = [
        'PERSIAPAN' => 'EVALUASI_MANDIRI',
        'EVALUASI_MANDIRI' => 'PENILAIAN_MANDIRI',
        'PENILAIAN_MANDIRI' => 'EVALUASI_FINAL',
        'EVALUASI_FINAL' => 'PENILAIAN_FINAL',
        'PENILAIAN_FINAL' => 'SELESAI',
    ];

    public function canAdvance(PeriodeEvaluasi $periode): bool
    {
        return isset(self::TRANSITIONS[$periode->status])
            && $this->guardsSatisfied($periode) === null;
    }

    public function guardsSatisfied(PeriodeEvaluasi $periode): ?string
    {
        return match ($periode->status) {
            'PERSIAPAN' => $this->guardPersiapan($periode),
            'EVALUASI_MANDIRI' => $this->guardEvaluasiMandiri($periode),
            'EVALUASI_FINAL' => $this->guardEvaluasiFinal($periode),
            'PENILAIAN_FINAL' => $this->guardPenilaianFinal($periode),
            default => null,
        };
    }

    public function advance(PeriodeEvaluasi $periode): PeriodeEvaluasi
    {
        $nextStatus = self::TRANSITIONS[$periode->status] ?? null;

        if (! $nextStatus) {
            throw new InvalidArgumentException("Tidak dapat memajukan dari status {$periode->status}.");
        }

        $guardError = $this->guardsSatisfied($periode);
        if ($guardError) {
            throw new InvalidArgumentException($guardError);
        }

        $fromStatus = $periode->status;
        $periode->status = $nextStatus;

        if ($nextStatus === 'SELESAI') {
            $periode->locked_at = now();
        }

        $periode->save();

        if ($fromStatus === 'PERSIAPAN' && $nextStatus === 'EVALUASI_MANDIRI') {
            $this->createEvaluasiUnits($periode);
        }

        if ($nextStatus === 'SELESAI') {
            $this->freezeHasil($periode);
        }

        return $periode;
    }

    public function nextStatus(PeriodeEvaluasi $periode): ?string
    {
        return self::TRANSITIONS[$periode->status] ?? null;
    }

    private function guardPersiapan(PeriodeEvaluasi $periode): ?string
    {
        $totalOpd = Opd::count();

        if ($totalOpd === 0) {
            return 'Belum ada OPD terdaftar.';
        }

        $assignedCount = $periode->penugasanAuditor()->count();

        if ($assignedCount === 0) {
            return 'Belum ada auditor yang ditugaskan.';
        }

        $instrumenUK = Instrumen::where('jenis', 'ASKI-UK')
            ->where('tahun', $periode->tahun)
            ->where('is_active', true)
            ->first();

        $instrumenUP = Instrumen::where('jenis', 'ASKI-UP')
            ->where('tahun', $periode->tahun)
            ->where('is_active', true)
            ->first();

        if (! $instrumenUK || ! $instrumenUP) {
            return "Instrumen ASKI-UK dan ASKI-UP untuk tahun {$periode->tahun} harus tersedia dan aktif.";
        }

        return null;
    }

    private function guardEvaluasiMandiri(PeriodeEvaluasi $periode): ?string
    {
        $total = EvaluasiUnit::where('periode_id', $periode->id)->count();
        $selesai = EvaluasiUnit::where('periode_id', $periode->id)
            ->where('status_pengisian', 'mandiri_selesai')
            ->count();

        if ($total === 0) {
            return 'Belum ada evaluasi unit yang dibuat.';
        }

        if ($selesai < $total) {
            return "Evaluasi mandiri belum selesai semua ({$selesai}/{$total}).";
        }

        return null;
    }

    private function guardEvaluasiFinal(PeriodeEvaluasi $periode): ?string
    {
        $total = EvaluasiUnit::where('periode_id', $periode->id)->count();
        $selesai = EvaluasiUnit::where('periode_id', $periode->id)
            ->where('status_pengisian', 'final_selesai')
            ->count();

        if ($selesai < $total) {
            return "Evaluasi final belum selesai semua ({$selesai}/{$total}).";
        }

        return null;
    }

    private function createEvaluasiUnits(PeriodeEvaluasi $periode): void
    {
        $instrumenUK = Instrumen::where('jenis', 'ASKI-UK')
            ->where('tahun', $periode->tahun)
            ->where('is_active', true)
            ->firstOrFail();

        $instrumenUP = Instrumen::where('jenis', 'ASKI-UP')
            ->where('tahun', $periode->tahun)
            ->where('is_active', true)
            ->firstOrFail();

        $opdIds = $periode->penugasanAuditor()->pluck('opd_id');
        $units = Unit::whereIn('opd_id', $opdIds)->get();

        foreach ($units as $unit) {
            $instrumen = $unit->isUK() ? $instrumenUK : $instrumenUP;

            EvaluasiUnit::firstOrCreate(
                ['periode_id' => $periode->id, 'unit_id' => $unit->id],
                ['instrumen_id' => $instrumen->id, 'status_pengisian' => 'belum']
            );
        }
    }

    private function guardPenilaianFinal(PeriodeEvaluasi $periode): ?string
    {
        $total = EvaluasiUnit::where('periode_id', $periode->id)->count();
        $dinilai = EvaluasiUnit::where('periode_id', $periode->id)
            ->whereHas('jawabans', fn ($q) => $q->where('is_na', false)->whereNotNull('pilihan_nilai_final_id'))
            ->count();

        if ($dinilai < $total) {
            return "Penilaian final belum selesai semua ({$dinilai}/{$total}).";
        }

        return null;
    }

    private function freezeHasil(PeriodeEvaluasi $periode): void
    {
        $scoring = app(ScoringService::class);
        $evaluasis = EvaluasiUnit::where('periode_id', $periode->id)->get();

        foreach ($evaluasis as $evaluasi) {
            $hasil = $scoring->hitung($evaluasi, 'final');

            HasilEvaluasi::updateOrCreate(
                ['evaluasi_unit_id' => $evaluasi->id],
                [
                    'nilai_total' => $hasil['nilai_total'],
                    'predikat_kode' => $hasil['predikat_kode'],
                    'predikat_label' => $hasil['predikat_label'],
                    'rincian' => $hasil['rincian'],
                    'dibekukan_at' => now(),
                ]
            );
        }
    }
}
