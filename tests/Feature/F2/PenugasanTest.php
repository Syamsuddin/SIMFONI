<?php

namespace Tests\Feature\F2;

use App\Models\Opd;
use App\Models\PenugasanAuditor;
use App\Models\PeriodeEvaluasi;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PenugasanTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_assign_auditor(): void
    {
        $admin = User::factory()->create(['role' => 'super_admin']);
        $auditor = User::factory()->create(['role' => 'auditor']);
        $opd = Opd::create(['kode' => 'TEST', 'nama' => 'Test OPD']);
        $periode = PeriodeEvaluasi::create(['tahun' => 2026, 'status' => 'PERSIAPAN']);

        $this->actingAs($admin)
            ->post(route('penugasan.store', $periode), [
                'opd_id' => $opd->id,
                'auditor_id' => $auditor->id,
            ])
            ->assertRedirect(route('periode.show', $periode));

        $this->assertDatabaseHas('penugasan_auditor', [
            'periode_id' => $periode->id,
            'opd_id' => $opd->id,
            'auditor_id' => $auditor->id,
        ]);
    }

    public function test_duplicate_opd_assignment_rejected(): void
    {
        $admin = User::factory()->create(['role' => 'super_admin']);
        $auditor = User::factory()->create(['role' => 'auditor']);
        $opd = Opd::create(['kode' => 'TEST', 'nama' => 'Test OPD']);
        $periode = PeriodeEvaluasi::create(['tahun' => 2026, 'status' => 'PERSIAPAN']);

        PenugasanAuditor::create([
            'periode_id' => $periode->id,
            'opd_id' => $opd->id,
            'auditor_id' => $auditor->id,
        ]);

        $this->actingAs($admin)
            ->post(route('penugasan.store', $periode), [
                'opd_id' => $opd->id,
                'auditor_id' => $auditor->id,
            ])
            ->assertSessionHas('error');
    }

    public function test_non_auditor_user_cannot_be_assigned(): void
    {
        $admin = User::factory()->create(['role' => 'super_admin']);
        $viewer = User::factory()->create(['role' => 'viewer']);
        $opd = Opd::create(['kode' => 'TEST', 'nama' => 'Test OPD']);
        $periode = PeriodeEvaluasi::create(['tahun' => 2026, 'status' => 'PERSIAPAN']);

        $this->actingAs($admin)
            ->post(route('penugasan.store', $periode), [
                'opd_id' => $opd->id,
                'auditor_id' => $viewer->id,
            ])
            ->assertSessionHas('error');
    }

    public function test_penugasan_blocked_outside_persiapan(): void
    {
        $admin = User::factory()->create(['role' => 'super_admin']);
        $auditor = User::factory()->create(['role' => 'auditor']);
        $opd = Opd::create(['kode' => 'TEST', 'nama' => 'Test OPD']);
        $periode = PeriodeEvaluasi::create(['tahun' => 2026, 'status' => 'EVALUASI_MANDIRI']);

        $this->actingAs($admin)
            ->post(route('penugasan.store', $periode), [
                'opd_id' => $opd->id,
                'auditor_id' => $auditor->id,
            ])
            ->assertSessionHas('error');
    }

    public function test_admin_can_delete_penugasan(): void
    {
        $admin = User::factory()->create(['role' => 'super_admin']);
        $auditor = User::factory()->create(['role' => 'auditor']);
        $opd = Opd::create(['kode' => 'TEST', 'nama' => 'Test OPD']);
        $periode = PeriodeEvaluasi::create(['tahun' => 2026, 'status' => 'PERSIAPAN']);

        $penugasan = PenugasanAuditor::create([
            'periode_id' => $periode->id,
            'opd_id' => $opd->id,
            'auditor_id' => $auditor->id,
        ]);

        $this->actingAs($admin)
            ->delete(route('penugasan.destroy', [$periode, $penugasan]))
            ->assertRedirect(route('periode.show', $periode));

        $this->assertDatabaseMissing('penugasan_auditor', ['id' => $penugasan->id]);
    }
}
