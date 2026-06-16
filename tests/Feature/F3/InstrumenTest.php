<?php

namespace Tests\Feature\F3;

use App\Models\Aspek;
use App\Models\Instrumen;
use App\Models\Pernyataan;
use App\Models\SubAspek;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class InstrumenTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->create(['role' => 'super_admin']);
    }

    public function test_admin_can_list_instrumen(): void
    {
        Instrumen::create(['jenis' => 'ASKI-UK', 'tahun' => 2026, 'versi' => '1.0']);

        $this->actingAs($this->admin())
            ->get(route('instrumen.index'))
            ->assertStatus(200)
            ->assertSee('ASKI-UK');
    }

    public function test_admin_can_create_instrumen(): void
    {
        $this->actingAs($this->admin())
            ->post(route('instrumen.store'), [
                'jenis' => 'ASKI-UK',
                'tahun' => 2026,
                'versi' => '1.0',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('instrumen', ['jenis' => 'ASKI-UK', 'tahun' => 2026]);
    }

    public function test_duplicate_instrumen_rejected(): void
    {
        Instrumen::create(['jenis' => 'ASKI-UK', 'tahun' => 2026, 'versi' => '1.0']);

        $this->actingAs($this->admin())
            ->post(route('instrumen.store'), [
                'jenis' => 'ASKI-UK',
                'tahun' => 2026,
                'versi' => '1.0',
            ])
            ->assertSessionHas('error');
    }

    public function test_admin_can_show_instrumen_hierarchy(): void
    {
        $instrumen = Instrumen::create(['jenis' => 'ASKI-UK', 'tahun' => 2026, 'versi' => '1.0']);
        $aspek = $instrumen->aspeks()->create(['nomor' => 'I', 'nama' => 'Test Aspek', 'bobot_aspek' => 1.0, 'urutan' => 1]);
        $sa = $aspek->subAspeks()->create(['nomor' => 'I.1', 'nama' => 'Test SA', 'bobot_sub_aspek' => 1.0, 'urutan' => 1]);
        $p = $sa->pernyataans()->create(['nomor' => '1', 'teks' => 'Test pernyataan', 'urutan' => 1]);

        $this->actingAs($this->admin())
            ->get(route('instrumen.show', $instrumen))
            ->assertStatus(200)
            ->assertSee('Test Aspek')
            ->assertSee('Test SA')
            ->assertSee('Test pernyataan');
    }

    public function test_admin_can_add_aspek(): void
    {
        $instrumen = Instrumen::create(['jenis' => 'ASKI-UK', 'tahun' => 2026, 'versi' => '1.0']);

        $this->actingAs($this->admin())
            ->post(route('aspek.store', $instrumen), [
                'nomor' => 'I',
                'nama' => 'Pengelolaan Arsip',
                'bobot_aspek' => 0.6,
            ])
            ->assertRedirect(route('instrumen.show', $instrumen));

        $this->assertDatabaseHas('aspek', ['instrumen_id' => $instrumen->id, 'nama' => 'Pengelolaan Arsip']);
    }

    public function test_admin_can_add_sub_aspek(): void
    {
        $instrumen = Instrumen::create(['jenis' => 'ASKI-UK', 'tahun' => 2026, 'versi' => '1.0']);
        $aspek = $instrumen->aspeks()->create(['nomor' => 'I', 'nama' => 'Test', 'bobot_aspek' => 1.0, 'urutan' => 1]);

        $this->actingAs($this->admin())
            ->post(route('sub-aspek.store', $aspek), [
                'nomor' => 'I.1',
                'nama' => 'Penciptaan',
                'bobot_sub_aspek' => 0.5,
            ])
            ->assertRedirect(route('instrumen.show', $instrumen));

        $this->assertDatabaseHas('sub_aspek', ['aspek_id' => $aspek->id, 'nama' => 'Penciptaan']);
    }

    public function test_admin_can_add_pernyataan_with_pilihan(): void
    {
        $instrumen = Instrumen::create(['jenis' => 'ASKI-UK', 'tahun' => 2026, 'versi' => '1.0']);
        $aspek = $instrumen->aspeks()->create(['nomor' => 'I', 'nama' => 'Test', 'bobot_aspek' => 1.0, 'urutan' => 1]);
        $sa = $aspek->subAspeks()->create(['nomor' => 'I.1', 'nama' => 'Test SA', 'bobot_sub_aspek' => 1.0, 'urutan' => 1]);

        $this->actingAs($this->admin())
            ->post(route('pernyataan.store', $sa), [
                'nomor' => '1',
                'teks' => 'Tersedia Tata Naskah Dinas',
            ])
            ->assertRedirect(route('instrumen.show', $instrumen));

        $pernyataan = Pernyataan::where('teks', 'Tersedia Tata Naskah Dinas')->first();
        $this->assertNotNull($pernyataan);
        $this->assertCount(5, $pernyataan->pilihans);
        $this->assertEquals([20, 40, 60, 80, 100], $pernyataan->pilihans->pluck('skor')->toArray());
    }

    public function test_cascade_delete_instrumen(): void
    {
        $instrumen = Instrumen::create(['jenis' => 'ASKI-UK', 'tahun' => 2026, 'versi' => '1.0']);
        $aspek = $instrumen->aspeks()->create(['nomor' => 'I', 'nama' => 'Test', 'bobot_aspek' => 1.0, 'urutan' => 1]);
        $sa = $aspek->subAspeks()->create(['nomor' => 'I.1', 'nama' => 'SA', 'bobot_sub_aspek' => 1.0, 'urutan' => 1]);
        $p = $sa->pernyataans()->create(['nomor' => '1', 'teks' => 'Test', 'urutan' => 1]);
        $p->pilihans()->create(['level' => 1, 'skor' => 20, 'urutan' => 1]);

        $this->actingAs($this->admin())
            ->delete(route('instrumen.destroy', $instrumen))
            ->assertRedirect(route('instrumen.index'));

        $this->assertDatabaseMissing('instrumen', ['id' => $instrumen->id]);
        $this->assertDatabaseMissing('aspek', ['id' => $aspek->id]);
        $this->assertDatabaseMissing('pernyataan', ['id' => $p->id]);
    }

    public function test_non_admin_cannot_access_instrumen(): void
    {
        $viewer = User::factory()->create(['role' => 'viewer']);

        $this->actingAs($viewer)
            ->get(route('instrumen.index'))
            ->assertStatus(403);
    }

    public function test_seeder_creates_valid_bobot(): void
    {
        $this->seed(\Database\Seeders\InstrumenAskiSeeder::class);

        $instrumens = Instrumen::with('aspeks.subAspeks')->get();

        foreach ($instrumens as $instrumen) {
            $totalBobotAspek = $instrumen->aspeks->sum('bobot_aspek');
            $this->assertEqualsWithDelta(1.0, $totalBobotAspek, 0.001,
                "Bobot aspek {$instrumen->jenis} tidak sama dengan 1.0");

            foreach ($instrumen->aspeks as $aspek) {
                $totalBobotSa = $aspek->subAspeks->sum('bobot_sub_aspek');
                $this->assertEqualsWithDelta(1.0, $totalBobotSa, 0.001,
                    "Bobot sub-aspek {$aspek->nama} tidak sama dengan 1.0");
            }
        }
    }
}
