<?php

namespace Tests\Feature\F5;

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

class PenilaianMandiriTest extends TestCase
{
    use RefreshDatabase;

    private function setupPenilaianMandiri(): array
    {
        $this->seed(InstrumenAskiSeeder::class);

        $admin = User::factory()->create(['role' => 'super_admin']);
        $auditor = User::factory()->create(['role' => 'auditor']);
        $opd = Opd::create(['kode' => 'TEST', 'nama' => 'Test OPD']);
        $uk = $opd->units()->create(['jenis' => 'UK', 'nama' => 'Sekretariat']);
        $operator = User::factory()->create(['role' => 'operator_opd', 'opd_id' => $opd->id]);

        $periode = PeriodeEvaluasi::create(['tahun' => 2026, 'status' => 'PERSIAPAN']);
        PenugasanAuditor::create([
            'periode_id' => $periode->id,
            'opd_id' => $opd->id,
            'auditor_id' => $auditor->id,
        ]);

        $sm = new PeriodeStateMachine();
        $sm->advance($periode); // → EVALUASI_MANDIRI

        // Fill all jawaban mandiri for UK
        $evaluasiUK = EvaluasiUnit::where('unit_id', $uk->id)->first();
        $instrumen = $evaluasiUK->instrumen;

        foreach ($instrumen->aspeks as $aspek) {
            foreach ($aspek->subAspeks as $sa) {
                foreach ($sa->pernyataans as $p) {
                    $pilihan = $p->pilihans->where('level', 3)->first();
                    JawabanPernyataan::create([
                        'evaluasi_unit_id' => $evaluasiUK->id,
                        'pernyataan_id' => $p->id,
                        'pilihan_mandiri_id' => $pilihan->id,
                        'kondisi_faktual' => 'Tersedia',
                    ]);
                }
            }
        }

        // Mark all evaluasi as mandiri_selesai
        EvaluasiUnit::where('periode_id', $periode->id)
            ->update(['status_pengisian' => 'mandiri_selesai']);

        // Advance to PENILAIAN_MANDIRI
        $periode->refresh();
        $sm->advance($periode);

        return compact('admin', 'auditor', 'operator', 'opd', 'uk', 'periode', 'evaluasiUK');
    }

    public function test_advance_to_penilaian_mandiri(): void
    {
        $ctx = $this->setupPenilaianMandiri();

        $this->assertEquals('PENILAIAN_MANDIRI', $ctx['periode']->fresh()->status);
    }

    public function test_auditor_can_view_penilaian_index(): void
    {
        $ctx = $this->setupPenilaianMandiri();

        $this->actingAs($ctx['auditor'])
            ->get(route('penilaian.index', $ctx['periode']))
            ->assertStatus(200)
            ->assertSee($ctx['opd']->nama);
    }

    public function test_auditor_can_view_penilaian_form(): void
    {
        $ctx = $this->setupPenilaianMandiri();

        $this->actingAs($ctx['auditor'])
            ->get(route('penilaian.show', $ctx['evaluasiUK']))
            ->assertStatus(200);
    }

    public function test_auditor_can_save_nilai(): void
    {
        $ctx = $this->setupPenilaianMandiri();
        $evaluasi = $ctx['evaluasiUK'];
        $jawaban = $evaluasi->jawabans->first();
        $pernyataan = $jawaban->pernyataan;
        $pilihan = $pernyataan->pilihans->where('level', 4)->first();

        $this->actingAs($ctx['auditor'])
            ->post(route('penilaian.save-nilai', $evaluasi), [
                'jawaban' => [
                    $pernyataan->id => [
                        'pilihan_nilai_mandiri_id' => $pilihan->id,
                        'catatan_mandiri' => 'Sudah sesuai standar.',
                    ],
                ],
            ])
            ->assertRedirect(route('penilaian.show', $evaluasi));

        $this->assertDatabaseHas('jawaban_pernyataan', [
            'id' => $jawaban->id,
            'pilihan_nilai_mandiri_id' => $pilihan->id,
            'catatan_mandiri' => 'Sudah sesuai standar.',
        ]);
    }

    public function test_operator_cannot_access_penilaian(): void
    {
        $ctx = $this->setupPenilaianMandiri();

        $this->actingAs($ctx['operator'])
            ->get(route('penilaian.show', $ctx['evaluasiUK']))
            ->assertStatus(403);
    }

    public function test_unassigned_auditor_cannot_access(): void
    {
        $ctx = $this->setupPenilaianMandiri();
        $otherAuditor = User::factory()->create(['role' => 'auditor']);

        $this->actingAs($otherAuditor)
            ->get(route('penilaian.show', $ctx['evaluasiUK']))
            ->assertStatus(403);
    }

    public function test_rhas_sementara_pdf_download(): void
    {
        $ctx = $this->setupPenilaianMandiri();

        $this->actingAs($ctx['auditor'])
            ->get(route('pdf.rhas-sementara', $ctx['evaluasiUK']))
            ->assertStatus(200)
            ->assertHeader('content-type', 'application/pdf');
    }

    public function test_guard_blocks_advance_if_evaluasi_not_done(): void
    {
        $this->seed(InstrumenAskiSeeder::class);

        $admin = User::factory()->create(['role' => 'super_admin']);
        $auditor = User::factory()->create(['role' => 'auditor']);
        $opd = Opd::create(['kode' => 'TEST', 'nama' => 'Test OPD']);
        $opd->units()->create(['jenis' => 'UK', 'nama' => 'Sekretariat']);

        $periode = PeriodeEvaluasi::create(['tahun' => 2026, 'status' => 'PERSIAPAN']);
        PenugasanAuditor::create([
            'periode_id' => $periode->id,
            'opd_id' => $opd->id,
            'auditor_id' => $auditor->id,
        ]);

        $sm = new PeriodeStateMachine();
        $sm->advance($periode); // → EVALUASI_MANDIRI

        // Try to advance without completing evaluasi mandiri
        $this->actingAs($admin)
            ->post(route('periode.advance', $periode))
            ->assertSessionHas('error');

        $this->assertEquals('EVALUASI_MANDIRI', $periode->fresh()->status);
    }
}
