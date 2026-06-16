<?php

namespace Tests\Feature\F2;

use App\Models\Opd;
use App\Models\PeriodeEvaluasi;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DataUmumTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_view_data_umum_form(): void
    {
        $admin = User::factory()->create(['role' => 'super_admin']);
        $opd = Opd::create(['kode' => 'TEST', 'nama' => 'Test OPD']);
        $periode = PeriodeEvaluasi::create(['tahun' => 2026, 'status' => 'PERSIAPAN']);

        $this->actingAs($admin)
            ->get(route('data-umum.edit', [$periode, $opd]))
            ->assertStatus(200)
            ->assertSee('Data Umum OPD');
    }

    public function test_admin_can_save_data_umum(): void
    {
        $admin = User::factory()->create(['role' => 'super_admin']);
        $opd = Opd::create(['kode' => 'TEST', 'nama' => 'Test OPD']);
        $periode = PeriodeEvaluasi::create(['tahun' => 2026, 'status' => 'PERSIAPAN']);

        $this->actingAs($admin)
            ->put(route('data-umum.update', [$periode, $opd]), [
                'alamat' => 'Jl. Merdeka No. 1',
                'telepon' => '0511-123456',
                'nama_kepala_opd' => 'Dr. Ahmad',
                'jumlah_pegawai' => 50,
                'jumlah_arsiparis' => 3,
            ])
            ->assertRedirect(route('periode.show', $periode));

        $this->assertDatabaseHas('data_umum_opd', [
            'periode_id' => $periode->id,
            'opd_id' => $opd->id,
        ]);
    }

    public function test_operator_can_access_own_opd_data_umum(): void
    {
        $opd = Opd::create(['kode' => 'TEST', 'nama' => 'Test OPD']);
        $operator = User::factory()->create(['role' => 'operator_opd', 'opd_id' => $opd->id]);
        $periode = PeriodeEvaluasi::create(['tahun' => 2026, 'status' => 'PERSIAPAN']);

        $this->actingAs($operator)
            ->get(route('data-umum.edit', [$periode, $opd]))
            ->assertStatus(200);
    }

    public function test_operator_cannot_access_other_opd_data_umum(): void
    {
        $opd1 = Opd::create(['kode' => 'OPD1', 'nama' => 'OPD Satu']);
        $opd2 = Opd::create(['kode' => 'OPD2', 'nama' => 'OPD Dua']);
        $operator = User::factory()->create(['role' => 'operator_opd', 'opd_id' => $opd1->id]);
        $periode = PeriodeEvaluasi::create(['tahun' => 2026, 'status' => 'PERSIAPAN']);

        $this->actingAs($operator)
            ->get(route('data-umum.edit', [$periode, $opd2]))
            ->assertStatus(403);
    }
}
