<?php

namespace Tests\Feature\F8;

use App\Models\EvaluasiUnit;
use App\Models\HasilEvaluasi;
use App\Models\JawabanPernyataan;
use App\Models\Opd;
use App\Models\PenugasanAuditor;
use App\Models\PeriodeEvaluasi;
use App\Models\User;
use App\StateMachines\PeriodeStateMachine;
use Database\Seeders\InstrumenAskiSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FinalisasiTest extends TestCase
{
    use RefreshDatabase;

    private function advanceToSelesai(): array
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

        foreach ($evaluasi->instrumen->aspeks as $aspek) {
            foreach ($aspek->subAspeks as $sa) {
                foreach ($sa->pernyataans as $p) {
                    $pilihan3 = $p->pilihans->where('level', 3)->first();
                    $pilihan4 = $p->pilihans->where('level', 4)->first();
                    JawabanPernyataan::create([
                        'evaluasi_unit_id' => $evaluasi->id,
                        'pernyataan_id' => $p->id,
                        'pilihan_mandiri_id' => $pilihan3->id,
                        'kondisi_faktual' => 'Tersedia',
                        'pilihan_nilai_mandiri_id' => $pilihan3->id,
                        'catatan_mandiri' => 'OK',
                        'pilihan_final_id' => $pilihan4->id,
                        'pilihan_nilai_final_id' => $pilihan4->id,
                        'catatan_final' => 'Baik',
                        'rekomendasi' => 'Pertahankan',
                    ]);
                }
            }
        }

        EvaluasiUnit::where('periode_id', $periode->id)->update(['status_pengisian' => 'mandiri_selesai']);
        $periode->refresh();
        $sm->advance($periode); // → PENILAIAN_MANDIRI
        $sm->advance($periode); // → EVALUASI_FINAL

        EvaluasiUnit::where('periode_id', $periode->id)->update(['status_pengisian' => 'final_selesai']);
        $periode->refresh();
        $sm->advance($periode); // → PENILAIAN_FINAL

        return compact('admin', 'auditor', 'operator', 'opd', 'uk', 'periode', 'evaluasi');
    }

    public function test_finalize_locks_periode_and_creates_hasil(): void
    {
        $ctx = $this->advanceToSelesai();
        $this->assertEquals('PENILAIAN_FINAL', $ctx['periode']->fresh()->status);

        $sm = new PeriodeStateMachine();
        $sm->advance($ctx['periode']); // → SELESAI

        $periode = $ctx['periode']->fresh();
        $this->assertEquals('SELESAI', $periode->status);
        $this->assertNotNull($periode->locked_at);

        $hasil = HasilEvaluasi::where('evaluasi_unit_id', $ctx['evaluasi']->id)->first();
        $this->assertNotNull($hasil);
        $this->assertNotNull($hasil->dibekukan_at);
        $this->assertNotEmpty($hasil->rincian);
        $this->assertGreaterThan(0, $hasil->nilai_total);
        $this->assertNotEmpty($hasil->predikat_kode);
    }

    public function test_locked_periode_cannot_be_edited(): void
    {
        $ctx = $this->advanceToSelesai();
        $sm = new PeriodeStateMachine();
        $sm->advance($ctx['periode']); // → SELESAI

        $this->actingAs($ctx['admin'])
            ->put(route('periode.update', $ctx['periode']), [
                'tanggal_buka' => '2026-01-01',
            ])
            ->assertSessionHas('error');
    }

    public function test_locked_periode_cannot_advance(): void
    {
        $ctx = $this->advanceToSelesai();
        $sm = new PeriodeStateMachine();
        $sm->advance($ctx['periode']); // → SELESAI

        $this->expectException(\InvalidArgumentException::class);
        $sm->advance($ctx['periode']);
    }

    public function test_dashboard_shows_rekap_for_completed_periode(): void
    {
        $ctx = $this->advanceToSelesai();
        $sm = new PeriodeStateMachine();
        $sm->advance($ctx['periode']); // → SELESAI

        $this->actingAs($ctx['admin'])
            ->get(route('dashboard'))
            ->assertStatus(200)
            ->assertSee('Rekap Hasil Evaluasi')
            ->assertSee($ctx['opd']->nama);
    }

    public function test_dashboard_shows_progress_for_active_periode(): void
    {
        $ctx = $this->advanceToSelesai();

        // Periode masih PENILAIAN_FINAL (belum di-advance ke SELESAI)
        // Buat periode baru yang aktif
        $periode2 = PeriodeEvaluasi::create(['tahun' => 2025, 'status' => 'EVALUASI_MANDIRI']);

        $this->actingAs($ctx['admin'])
            ->get(route('dashboard'))
            ->assertStatus(200)
            ->assertSee('Progres Periode');
    }

    public function test_operator_dashboard_scoped_to_own_opd(): void
    {
        $ctx = $this->advanceToSelesai();
        $sm = new PeriodeStateMachine();
        $sm->advance($ctx['periode']); // → SELESAI

        $this->actingAs($ctx['operator'])
            ->get(route('dashboard'))
            ->assertStatus(200)
            ->assertSee($ctx['opd']->nama);
    }

    public function test_guard_blocks_finalize_without_penilaian_final(): void
    {
        $this->seed(InstrumenAskiSeeder::class);

        $admin = User::factory()->create(['role' => 'super_admin']);
        $auditor = User::factory()->create(['role' => 'auditor']);
        $opd = Opd::create(['kode' => 'TEST', 'nama' => 'Test OPD']);
        $opd->units()->create(['jenis' => 'UK', 'nama' => 'Sekretariat']);

        $periode = PeriodeEvaluasi::create(['tahun' => 2026, 'status' => 'PENILAIAN_FINAL']);

        EvaluasiUnit::create([
            'periode_id' => $periode->id,
            'unit_id' => $opd->units->first()->id,
            'instrumen_id' => \App\Models\Instrumen::first()->id,
            'status_pengisian' => 'final_selesai',
        ]);

        // No pilihan_nilai_final_id set → guard should block
        $this->actingAs($admin)
            ->post(route('periode.advance', $periode))
            ->assertSessionHas('error');

        $this->assertEquals('PENILAIAN_FINAL', $periode->fresh()->status);
    }
}
