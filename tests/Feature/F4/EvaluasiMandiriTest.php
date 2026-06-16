<?php

namespace Tests\Feature\F4;

use App\Models\EvaluasiUnit;
use App\Models\Instrumen;
use App\Models\JawabanPernyataan;
use App\Models\Opd;
use App\Models\PenugasanAuditor;
use App\Models\PeriodeEvaluasi;
use App\Models\Unit;
use App\Models\User;
use App\StateMachines\PeriodeStateMachine;
use Database\Seeders\InstrumenAskiSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class EvaluasiMandiriTest extends TestCase
{
    use RefreshDatabase;

    private function setupPeriodeWithEvaluasi(): array
    {
        $this->seed(InstrumenAskiSeeder::class);

        $admin = User::factory()->create(['role' => 'super_admin']);
        $auditor = User::factory()->create(['role' => 'auditor']);
        $opd = Opd::create(['kode' => 'TEST', 'nama' => 'Test OPD']);
        $uk = $opd->units()->create(['jenis' => 'UK', 'nama' => 'Sekretariat']);
        $up = $opd->units()->create(['jenis' => 'UP', 'nama' => 'Bidang Teknis']);
        $operator = User::factory()->create(['role' => 'operator_opd', 'opd_id' => $opd->id]);

        $periode = PeriodeEvaluasi::create(['tahun' => 2026, 'status' => 'PERSIAPAN']);
        PenugasanAuditor::create([
            'periode_id' => $periode->id,
            'opd_id' => $opd->id,
            'auditor_id' => $auditor->id,
        ]);

        $sm = new PeriodeStateMachine();
        $sm->advance($periode);

        return compact('admin', 'auditor', 'operator', 'opd', 'uk', 'up', 'periode');
    }

    public function test_advance_creates_evaluasi_units(): void
    {
        $ctx = $this->setupPeriodeWithEvaluasi();

        $this->assertEquals('EVALUASI_MANDIRI', $ctx['periode']->fresh()->status);

        $evaluasiUK = EvaluasiUnit::where('unit_id', $ctx['uk']->id)->first();
        $evaluasiUP = EvaluasiUnit::where('unit_id', $ctx['up']->id)->first();

        $this->assertNotNull($evaluasiUK);
        $this->assertNotNull($evaluasiUP);
        $this->assertEquals('ASKI-UK', $evaluasiUK->instrumen->jenis);
        $this->assertEquals('ASKI-UP', $evaluasiUP->instrumen->jenis);
    }

    public function test_operator_can_view_evaluasi_index(): void
    {
        $ctx = $this->setupPeriodeWithEvaluasi();

        $this->actingAs($ctx['operator'])
            ->get(route('evaluasi.index', $ctx['periode']))
            ->assertStatus(200)
            ->assertSee($ctx['opd']->nama);
    }

    public function test_operator_can_view_evaluasi_form(): void
    {
        $ctx = $this->setupPeriodeWithEvaluasi();
        $evaluasi = EvaluasiUnit::where('unit_id', $ctx['uk']->id)->first();

        $this->actingAs($ctx['operator'])
            ->get(route('evaluasi.show', $evaluasi))
            ->assertStatus(200);
    }

    public function test_operator_can_save_jawaban(): void
    {
        $ctx = $this->setupPeriodeWithEvaluasi();
        $evaluasi = EvaluasiUnit::where('unit_id', $ctx['uk']->id)->first();

        $instrumen = $evaluasi->instrumen;
        $pernyataan = $instrumen->aspeks->first()->subAspeks->first()->pernyataans->first();
        $pilihan = $pernyataan->pilihans->where('level', 3)->first();

        $this->actingAs($ctx['operator'])
            ->post(route('evaluasi.save-jawaban', $evaluasi), [
                'jawaban' => [
                    $pernyataan->id => [
                        'pilihan_mandiri_id' => $pilihan->id,
                        'kondisi_faktual' => 'Dokumen tersedia.',
                    ],
                ],
            ])
            ->assertRedirect(route('evaluasi.show', $evaluasi));

        $this->assertDatabaseHas('jawaban_pernyataan', [
            'evaluasi_unit_id' => $evaluasi->id,
            'pernyataan_id' => $pernyataan->id,
            'pilihan_mandiri_id' => $pilihan->id,
        ]);
    }

    public function test_operator_can_mark_na(): void
    {
        $ctx = $this->setupPeriodeWithEvaluasi();
        $evaluasi = EvaluasiUnit::where('unit_id', $ctx['uk']->id)->first();
        $pernyataan = $evaluasi->instrumen->aspeks->first()->subAspeks->first()->pernyataans->first();

        $this->actingAs($ctx['operator'])
            ->post(route('evaluasi.save-jawaban', $evaluasi), [
                'jawaban' => [
                    $pernyataan->id => [
                        'is_na' => 1,
                    ],
                ],
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('jawaban_pernyataan', [
            'evaluasi_unit_id' => $evaluasi->id,
            'pernyataan_id' => $pernyataan->id,
            'is_na' => true,
            'pilihan_mandiri_id' => null,
        ]);
    }

    public function test_other_opd_operator_cannot_access(): void
    {
        $ctx = $this->setupPeriodeWithEvaluasi();
        $otherOpd = Opd::create(['kode' => 'OTHER', 'nama' => 'OPD Lain']);
        $otherOperator = User::factory()->create(['role' => 'operator_opd', 'opd_id' => $otherOpd->id]);

        $evaluasi = EvaluasiUnit::where('unit_id', $ctx['uk']->id)->first();

        $this->actingAs($otherOperator)
            ->get(route('evaluasi.show', $evaluasi))
            ->assertStatus(403);
    }

    public function test_selesai_requires_all_answered(): void
    {
        $ctx = $this->setupPeriodeWithEvaluasi();
        $evaluasi = EvaluasiUnit::where('unit_id', $ctx['uk']->id)->first();

        $this->actingAs($ctx['operator'])
            ->post(route('evaluasi.selesai', $evaluasi))
            ->assertSessionHas('error');

        $this->assertEquals('belum', $evaluasi->fresh()->status_pengisian);
    }

    public function test_upload_bukti_dukung(): void
    {
        Storage::fake('local');

        $ctx = $this->setupPeriodeWithEvaluasi();
        $evaluasi = EvaluasiUnit::where('unit_id', $ctx['uk']->id)->first();
        $pernyataan = $evaluasi->instrumen->aspeks->first()->subAspeks->first()->pernyataans->first();
        $pilihan = $pernyataan->pilihans->first();

        $jawaban = JawabanPernyataan::create([
            'evaluasi_unit_id' => $evaluasi->id,
            'pernyataan_id' => $pernyataan->id,
            'pilihan_mandiri_id' => $pilihan->id,
        ]);

        $file = UploadedFile::fake()->create('bukti.pdf', 1024, 'application/pdf');

        $this->actingAs($ctx['operator'])
            ->post(route('bukti.store', $jawaban), ['file' => $file])
            ->assertRedirect();

        $this->assertDatabaseHas('bukti_dukung', [
            'jawaban_pernyataan_id' => $jawaban->id,
            'original_name' => 'bukti.pdf',
            'uploaded_by' => $ctx['operator']->id,
        ]);
    }

    public function test_reject_invalid_file_type(): void
    {
        Storage::fake('local');

        $ctx = $this->setupPeriodeWithEvaluasi();
        $evaluasi = EvaluasiUnit::where('unit_id', $ctx['uk']->id)->first();
        $pernyataan = $evaluasi->instrumen->aspeks->first()->subAspeks->first()->pernyataans->first();

        $jawaban = JawabanPernyataan::create([
            'evaluasi_unit_id' => $evaluasi->id,
            'pernyataan_id' => $pernyataan->id,
        ]);

        $file = UploadedFile::fake()->create('malware.exe', 1024);

        $this->actingAs($ctx['operator'])
            ->post(route('bukti.store', $jawaban), ['file' => $file])
            ->assertSessionHasErrors('file');
    }

    public function test_guard_requires_instrumen_for_advance(): void
    {
        $admin = User::factory()->create(['role' => 'super_admin']);
        $auditor = User::factory()->create(['role' => 'auditor']);
        $opd = Opd::create(['kode' => 'TEST', 'nama' => 'Test OPD']);

        $periode = PeriodeEvaluasi::create(['tahun' => 2025, 'status' => 'PERSIAPAN']);
        PenugasanAuditor::create([
            'periode_id' => $periode->id,
            'opd_id' => $opd->id,
            'auditor_id' => $auditor->id,
        ]);

        $this->actingAs($admin)
            ->post(route('periode.advance', $periode))
            ->assertSessionHas('error');

        $this->assertEquals('PERSIAPAN', $periode->fresh()->status);
    }
}
