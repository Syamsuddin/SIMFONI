<?php

namespace Tests\Feature\F2;

use App\Models\Opd;
use App\Models\PenugasanAuditor;
use App\Models\PeriodeEvaluasi;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PeriodeTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_list_periodes(): void
    {
        $admin = User::factory()->create(['role' => 'super_admin']);
        PeriodeEvaluasi::create(['tahun' => 2026, 'status' => 'PERSIAPAN']);

        $this->actingAs($admin)
            ->get(route('periode.index'))
            ->assertStatus(200)
            ->assertSee('2026');
    }

    public function test_admin_can_create_periode(): void
    {
        $admin = User::factory()->create(['role' => 'super_admin']);

        $this->actingAs($admin)
            ->post(route('periode.store'), ['tahun' => 2026])
            ->assertRedirect(route('periode.index'));

        $this->assertDatabaseHas('periode_evaluasi', ['tahun' => 2026, 'status' => 'PERSIAPAN']);
    }

    public function test_duplicate_tahun_rejected(): void
    {
        $admin = User::factory()->create(['role' => 'super_admin']);
        PeriodeEvaluasi::create(['tahun' => 2026, 'status' => 'PERSIAPAN']);

        $this->actingAs($admin)
            ->post(route('periode.store'), ['tahun' => 2026])
            ->assertSessionHasErrors('tahun');
    }

    public function test_non_admin_cannot_access_periode(): void
    {
        $viewer = User::factory()->create(['role' => 'viewer']);

        $this->actingAs($viewer)
            ->get(route('periode.index'))
            ->assertStatus(403);
    }

    public function test_only_persiapan_can_be_deleted(): void
    {
        $admin = User::factory()->create(['role' => 'super_admin']);
        $periode = PeriodeEvaluasi::create(['tahun' => 2026, 'status' => 'EVALUASI_MANDIRI']);

        $this->actingAs($admin)
            ->delete(route('periode.destroy', $periode))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('periode_evaluasi', ['id' => $periode->id]);
    }

    public function test_advance_fails_without_penugasan(): void
    {
        $admin = User::factory()->create(['role' => 'super_admin']);
        Opd::create(['kode' => 'TEST', 'nama' => 'Test OPD']);
        $periode = PeriodeEvaluasi::create(['tahun' => 2026, 'status' => 'PERSIAPAN']);

        $this->actingAs($admin)
            ->post(route('periode.advance', $periode))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('periode_evaluasi', ['id' => $periode->id, 'status' => 'PERSIAPAN']);
    }

    public function test_advance_succeeds_with_penugasan(): void
    {
        $this->seed(\Database\Seeders\InstrumenAskiSeeder::class);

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

        $this->actingAs($admin)
            ->post(route('periode.advance', $periode))
            ->assertRedirect(route('periode.show', $periode));

        $this->assertDatabaseHas('periode_evaluasi', ['id' => $periode->id, 'status' => 'EVALUASI_MANDIRI']);
    }
}
