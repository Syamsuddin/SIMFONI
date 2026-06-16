<?php

namespace Tests\Feature\F7;

use App\Models\EvaluasiUnit;
use App\Models\JawabanPernyataan;
use App\Models\Opd;
use App\Models\PenugasanAuditor;
use App\Models\PeriodeEvaluasi;
use App\Models\User;
use App\StateMachines\PeriodeStateMachine;
use Database\Seeders\InstrumenAskiSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EvaluasiFinalTest extends TestCase
{
    use RefreshDatabase;

    private function advanceToPenilaianMandiri(): array
    {
        $this->seed(InstrumenAskiSeeder::class);

        $admin = User::factory()->create(['role' => 'super_admin']);
        $auditor = User::factory()->create(['role' => 'auditor']);
        $opd = Opd::create(['kode' => 'TEST', 'nama' => 'Test OPD']);
        $uk = $opd->units()->create(['jenis' => 'UK', 'nama' => 'Sekretariat']);
        $operator = User::factory()->create(['role' => 'operator_opd', 'opd_id' => $opd->id]);

        $periode = PeriodeEvaluasi::create(['tahun' => 2026, 'status' => 'PERSIAPAN']);
        PenugasanAuditor::create(['periode_id' => $periode->id, 'opd_id' => $opd->id, 'auditor_id' => $auditor->id]);

        $sm = new PeriodeStateMachine();
        $sm->advance($periode); // → EVALUASI_MANDIRI

        $evaluasi = EvaluasiUnit::where('unit_id', $uk->id)->first();
        $instrumen = $evaluasi->instrumen;

        foreach ($instrumen->aspeks as $aspek) {
            foreach ($aspek->subAspeks as $sa) {
                foreach ($sa->pernyataans as $p) {
                    JawabanPernyataan::create([
                        'evaluasi_unit_id' => $evaluasi->id,
                        'pernyataan_id' => $p->id,
                        'pilihan_mandiri_id' => $p->pilihans->where('level', 3)->first()->id,
                        'kondisi_faktual' => 'Test',
                    ]);
                }
            }
        }

        EvaluasiUnit::where('periode_id', $periode->id)->update(['status_pengisian' => 'mandiri_selesai']);
        $periode->refresh();
        $sm->advance($periode); // → PENILAIAN_MANDIRI

        return compact('admin', 'auditor', 'operator', 'opd', 'uk', 'periode', 'evaluasi');
    }

    private function advanceToEvaluasiFinal(array $ctx): array
    {
        $sm = new PeriodeStateMachine();
        $ctx['periode']->refresh();
        $sm->advance($ctx['periode']); // → EVALUASI_FINAL

        return $ctx;
    }

    private function advanceToPenilaianFinal(array $ctx): array
    {
        EvaluasiUnit::where('periode_id', $ctx['periode']->id)
            ->update(['status_pengisian' => 'final_selesai']);
        $ctx['periode']->refresh();

        $sm = new PeriodeStateMachine();
        $sm->advance($ctx['periode']); // → PENILAIAN_FINAL

        return $ctx;
    }

    public function test_advance_to_evaluasi_final(): void
    {
        $ctx = $this->advanceToPenilaianMandiri();
        $ctx = $this->advanceToEvaluasiFinal($ctx);

        $this->assertEquals('EVALUASI_FINAL', $ctx['periode']->fresh()->status);
    }

    public function test_operator_can_edit_jawaban_during_evaluasi_final(): void
    {
        $ctx = $this->advanceToPenilaianMandiri();
        $ctx = $this->advanceToEvaluasiFinal($ctx);

        $evaluasi = $ctx['evaluasi']->fresh();
        $jawaban = $evaluasi->jawabans->first();
        $pernyataan = $jawaban->pernyataan;
        $pilihan4 = $pernyataan->pilihans->where('level', 4)->first();

        $this->actingAs($ctx['operator'])
            ->post(route('evaluasi.save-jawaban', $evaluasi), [
                'jawaban' => [
                    $pernyataan->id => [
                        'pilihan_final_id' => $pilihan4->id,
                        'kondisi_faktual' => 'Updated after catatan',
                    ],
                ],
            ])
            ->assertRedirect(route('evaluasi.show', $evaluasi));

        $this->assertDatabaseHas('jawaban_pernyataan', [
            'id' => $jawaban->id,
            'pilihan_final_id' => $pilihan4->id,
        ]);
    }

    public function test_advance_to_penilaian_final(): void
    {
        $ctx = $this->advanceToPenilaianMandiri();
        $ctx = $this->advanceToEvaluasiFinal($ctx);

        EvaluasiUnit::where('periode_id', $ctx['periode']->id)
            ->update(['status_pengisian' => 'final_selesai']);

        // Fill pilihan_final_id for all
        $evaluasi = EvaluasiUnit::where('unit_id', $ctx['uk']->id)->first();
        foreach ($evaluasi->jawabans as $j) {
            $pilihan = $j->pernyataan->pilihans->where('level', 4)->first();
            $j->update(['pilihan_final_id' => $pilihan->id]);
        }

        $ctx = $this->advanceToPenilaianFinal($ctx);
        $this->assertEquals('PENILAIAN_FINAL', $ctx['periode']->fresh()->status);
    }

    public function test_auditor_can_save_final_nilai_with_rekomendasi(): void
    {
        $ctx = $this->advanceToPenilaianMandiri();
        $ctx = $this->advanceToEvaluasiFinal($ctx);
        $ctx = $this->advanceToPenilaianFinal($ctx);

        $evaluasi = $ctx['evaluasi']->fresh();
        $jawaban = $evaluasi->jawabans->first();
        $pernyataan = $jawaban->pernyataan;
        $pilihan5 = $pernyataan->pilihans->where('level', 5)->first();

        $this->actingAs($ctx['auditor'])
            ->post(route('penilaian.save-nilai', $evaluasi), [
                'jawaban' => [
                    $pernyataan->id => [
                        'pilihan_nilai_final_id' => $pilihan5->id,
                        'catatan_final' => 'Sudah memenuhi standar.',
                        'rekomendasi' => 'Pertahankan kualitas.',
                    ],
                ],
            ])
            ->assertRedirect(route('penilaian.show', $evaluasi));

        $this->assertDatabaseHas('jawaban_pernyataan', [
            'id' => $jawaban->id,
            'pilihan_nilai_final_id' => $pilihan5->id,
            'catatan_final' => 'Sudah memenuhi standar.',
            'rekomendasi' => 'Pertahankan kualitas.',
        ]);
    }

    public function test_rhas_final_pdf(): void
    {
        $ctx = $this->advanceToPenilaianMandiri();
        $ctx = $this->advanceToEvaluasiFinal($ctx);
        $ctx = $this->advanceToPenilaianFinal($ctx);

        $this->actingAs($ctx['auditor'])
            ->get(route('pdf.rhas-final', $ctx['evaluasi']))
            ->assertStatus(200)
            ->assertHeader('content-type', 'application/pdf');
    }

    public function test_rekapitulasi_pdf(): void
    {
        $ctx = $this->advanceToPenilaianMandiri();

        $this->actingAs($ctx['auditor'])
            ->get(route('pdf.rekapitulasi', $ctx['evaluasi']))
            ->assertStatus(200)
            ->assertHeader('content-type', 'application/pdf');
    }

    public function test_uraian_pdf(): void
    {
        $ctx = $this->advanceToPenilaianMandiri();

        $this->actingAs($ctx['auditor'])
            ->get(route('pdf.uraian', $ctx['evaluasi']))
            ->assertStatus(200)
            ->assertHeader('content-type', 'application/pdf');
    }

    public function test_guard_blocks_evaluasi_final_advance_if_not_done(): void
    {
        $ctx = $this->advanceToPenilaianMandiri();
        $ctx = $this->advanceToEvaluasiFinal($ctx);

        // Don't mark as final_selesai
        $this->actingAs($ctx['admin'])
            ->post(route('periode.advance', $ctx['periode']))
            ->assertSessionHas('error');

        $this->assertEquals('EVALUASI_FINAL', $ctx['periode']->fresh()->status);
    }
}
