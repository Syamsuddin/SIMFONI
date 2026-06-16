<?php

namespace Tests\Feature\F2;

use App\Models\Opd;
use App\Models\Unit;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UnitTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_add_up_to_opd(): void
    {
        $admin = User::factory()->create(['role' => 'super_admin']);
        $opd = Opd::create(['kode' => 'TEST', 'nama' => 'Test OPD']);

        $this->actingAs($admin)
            ->post(route('unit.store', $opd), [
                'jenis' => 'UP',
                'nama' => 'Bidang Keuangan',
            ])
            ->assertRedirect(route('opd.show', $opd));

        $this->assertDatabaseHas('unit', ['opd_id' => $opd->id, 'jenis' => 'UP', 'nama' => 'Bidang Keuangan']);
    }

    public function test_cannot_add_second_uk(): void
    {
        $admin = User::factory()->create(['role' => 'super_admin']);
        $opd = Opd::create(['kode' => 'TEST', 'nama' => 'Test OPD']);
        $opd->units()->create(['jenis' => 'UK', 'nama' => 'Sekretariat']);

        $this->actingAs($admin)
            ->post(route('unit.store', $opd), [
                'jenis' => 'UK',
                'nama' => 'Sekretariat 2',
            ])
            ->assertSessionHas('error');
    }

    public function test_admin_can_update_unit(): void
    {
        $admin = User::factory()->create(['role' => 'super_admin']);
        $opd = Opd::create(['kode' => 'TEST', 'nama' => 'Test OPD']);
        $unit = $opd->units()->create(['jenis' => 'UP', 'nama' => 'Bidang Lama']);

        $this->actingAs($admin)
            ->put(route('unit.update', [$opd, $unit]), [
                'nama' => 'Bidang Baru',
                'nama_kepala' => 'Ahmad',
                'jabatan_kepala' => 'Kabid',
            ])
            ->assertRedirect(route('opd.show', $opd));

        $this->assertDatabaseHas('unit', ['id' => $unit->id, 'nama' => 'Bidang Baru']);
    }

    public function test_uk_cannot_be_deleted(): void
    {
        $admin = User::factory()->create(['role' => 'super_admin']);
        $opd = Opd::create(['kode' => 'TEST', 'nama' => 'Test OPD']);
        $uk = $opd->units()->create(['jenis' => 'UK', 'nama' => 'Sekretariat']);

        $this->actingAs($admin)
            ->delete(route('unit.destroy', [$opd, $uk]))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('unit', ['id' => $uk->id]);
    }

    public function test_up_can_be_deleted(): void
    {
        $admin = User::factory()->create(['role' => 'super_admin']);
        $opd = Opd::create(['kode' => 'TEST', 'nama' => 'Test OPD']);
        $up = $opd->units()->create(['jenis' => 'UP', 'nama' => 'Bidang Hapus']);

        $this->actingAs($admin)
            ->delete(route('unit.destroy', [$opd, $up]))
            ->assertRedirect(route('opd.show', $opd));

        $this->assertSoftDeleted('unit', ['id' => $up->id]);
    }
}
