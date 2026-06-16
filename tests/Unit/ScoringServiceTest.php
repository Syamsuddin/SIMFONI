<?php

namespace Tests\Unit;

use App\Models\EvaluasiUnit;
use App\Models\Instrumen;
use App\Models\JawabanPernyataan;
use App\Models\Opd;
use App\Models\PeriodeEvaluasi;
use App\Services\ScoringService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class ScoringServiceTest extends TestCase
{
    use RefreshDatabase;

    private ScoringService $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = new ScoringService();
    }

    private function createInstrumenWithData(array $aspekConfig): Instrumen
    {
        $instrumen = Instrumen::create([
            'jenis' => 'ASKI-UK', 'tahun' => 2026, 'versi' => '1.0',
        ]);

        $aspekUrutan = 1;
        foreach ($aspekConfig as $aspekData) {
            $aspek = $instrumen->aspeks()->create([
                'nomor' => "A{$aspekUrutan}",
                'nama' => "Aspek {$aspekUrutan}",
                'bobot_aspek' => $aspekData['bobot'],
                'urutan' => $aspekUrutan++,
            ]);

            $saUrutan = 1;
            foreach ($aspekData['sub_aspeks'] as $saData) {
                $sa = $aspek->subAspeks()->create([
                    'nomor' => "{$aspek->nomor}.{$saUrutan}",
                    'nama' => "SubAspek {$saUrutan}",
                    'bobot_sub_aspek' => $saData['bobot'],
                    'urutan' => $saUrutan++,
                ]);

                $pUrutan = 1;
                for ($i = 0; $i < $saData['pernyataan_count']; $i++) {
                    $p = $sa->pernyataans()->create([
                        'nomor' => (string) $pUrutan,
                        'teks' => "Pernyataan {$pUrutan}",
                        'urutan' => $pUrutan++,
                    ]);

                    foreach ([1 => 20, 2 => 40, 3 => 60, 4 => 80, 5 => 100] as $level => $skor) {
                        $p->pilihans()->create([
                            'level' => $level, 'skor' => $skor, 'urutan' => $level,
                        ]);
                    }
                }
            }
        }

        return $instrumen;
    }

    private function createEvaluasi(Instrumen $instrumen): EvaluasiUnit
    {
        $opd = Opd::create(['kode' => 'T', 'nama' => 'Test']);
        $unit = $opd->units()->create(['jenis' => 'UK', 'nama' => 'Sek']);
        $periode = PeriodeEvaluasi::create(['tahun' => 2026, 'status' => 'PENILAIAN_MANDIRI']);

        return EvaluasiUnit::create([
            'periode_id' => $periode->id,
            'unit_id' => $unit->id,
            'instrumen_id' => $instrumen->id,
            'status_pengisian' => 'mandiri_selesai',
        ]);
    }

    public function test_level_to_skor_mapping(): void
    {
        $expected = [1 => 20, 2 => 40, 3 => 60, 4 => 80, 5 => 100];

        foreach ($expected as $level => $skor) {
            $this->assertEquals($skor, $level * 20, "Level {$level} should map to skor {$skor}");
        }
    }

    public function test_all_level_5_gives_100(): void
    {
        // 1 aspek (bobot 1.0), 1 sub-aspek (bobot 1.0), 2 pernyataan
        $instrumen = $this->createInstrumenWithData([
            ['bobot' => 1.0, 'sub_aspeks' => [
                ['bobot' => 1.0, 'pernyataan_count' => 2],
            ]],
        ]);

        $evaluasi = $this->createEvaluasi($instrumen);
        $pernyataans = $instrumen->aspeks->first()->subAspeks->first()->pernyataans;

        foreach ($pernyataans as $p) {
            $pilihan5 = $p->pilihans->where('level', 5)->first();
            JawabanPernyataan::create([
                'evaluasi_unit_id' => $evaluasi->id,
                'pernyataan_id' => $p->id,
                'pilihan_mandiri_id' => $pilihan5->id,
            ]);
        }

        $hasil = $this->service->hitung($evaluasi, 'operator');

        $this->assertEquals(100.00, $hasil['nilai_total']);
        $this->assertEquals('AA', $hasil['predikat_kode']);
    }

    public function test_all_level_1_gives_20(): void
    {
        $instrumen = $this->createInstrumenWithData([
            ['bobot' => 1.0, 'sub_aspeks' => [
                ['bobot' => 1.0, 'pernyataan_count' => 2],
            ]],
        ]);

        $evaluasi = $this->createEvaluasi($instrumen);

        foreach ($instrumen->aspeks->first()->subAspeks->first()->pernyataans as $p) {
            $pilihan1 = $p->pilihans->where('level', 1)->first();
            JawabanPernyataan::create([
                'evaluasi_unit_id' => $evaluasi->id,
                'pernyataan_id' => $p->id,
                'pilihan_mandiri_id' => $pilihan1->id,
            ]);
        }

        $hasil = $this->service->hitung($evaluasi, 'operator');

        $this->assertEquals(20.00, $hasil['nilai_total']);
        $this->assertEquals('D', $hasil['predikat_kode']);
    }

    public function test_na_excluded_from_calculation(): void
    {
        $instrumen = $this->createInstrumenWithData([
            ['bobot' => 1.0, 'sub_aspeks' => [
                ['bobot' => 1.0, 'pernyataan_count' => 3],
            ]],
        ]);

        $evaluasi = $this->createEvaluasi($instrumen);
        $pernyataans = $instrumen->aspeks->first()->subAspeks->first()->pernyataans;

        // 2 answered level 5, 1 N/A
        $pilihan5 = $pernyataans[0]->pilihans->where('level', 5)->first();
        JawabanPernyataan::create([
            'evaluasi_unit_id' => $evaluasi->id,
            'pernyataan_id' => $pernyataans[0]->id,
            'pilihan_mandiri_id' => $pilihan5->id,
        ]);
        $pilihan5b = $pernyataans[1]->pilihans->where('level', 5)->first();
        JawabanPernyataan::create([
            'evaluasi_unit_id' => $evaluasi->id,
            'pernyataan_id' => $pernyataans[1]->id,
            'pilihan_mandiri_id' => $pilihan5b->id,
        ]);
        JawabanPernyataan::create([
            'evaluasi_unit_id' => $evaluasi->id,
            'pernyataan_id' => $pernyataans[2]->id,
            'is_na' => true,
        ]);

        $hasil = $this->service->hitung($evaluasi, 'operator');

        // 2 dinilai level 5 → skor 200, standar 200 → ratio 1.0 × bobot 1.0 × 100 = 100
        $this->assertEquals(100.00, $hasil['nilai_total']);
    }

    public function test_two_aspek_weighted_cascade(): void
    {
        // Aspek 1: bobot 0.6, 1 SA (bobot 1.0), 2 pernyataan level 5 → 100
        // Aspek 2: bobot 0.4, 1 SA (bobot 1.0), 2 pernyataan level 1 → 20
        // Expected: (100 × 0.6) + (20 × 0.4) = 60 + 8 = 68
        $instrumen = $this->createInstrumenWithData([
            ['bobot' => 0.6, 'sub_aspeks' => [
                ['bobot' => 1.0, 'pernyataan_count' => 2],
            ]],
            ['bobot' => 0.4, 'sub_aspeks' => [
                ['bobot' => 1.0, 'pernyataan_count' => 2],
            ]],
        ]);

        $evaluasi = $this->createEvaluasi($instrumen);
        $aspeks = $instrumen->aspeks;

        // Aspek 1: all level 5
        foreach ($aspeks[0]->subAspeks->first()->pernyataans as $p) {
            JawabanPernyataan::create([
                'evaluasi_unit_id' => $evaluasi->id,
                'pernyataan_id' => $p->id,
                'pilihan_mandiri_id' => $p->pilihans->where('level', 5)->first()->id,
            ]);
        }

        // Aspek 2: all level 1
        foreach ($aspeks[1]->subAspeks->first()->pernyataans as $p) {
            JawabanPernyataan::create([
                'evaluasi_unit_id' => $evaluasi->id,
                'pernyataan_id' => $p->id,
                'pilihan_mandiri_id' => $p->pilihans->where('level', 1)->first()->id,
            ]);
        }

        $hasil = $this->service->hitung($evaluasi, 'operator');

        $this->assertEquals(68.00, $hasil['nilai_total']);
        $this->assertEquals('B', $hasil['predikat_kode']);
    }

    public function test_two_sub_aspek_weighted(): void
    {
        // 1 Aspek (bobot 1.0), 2 SA: SA1 bobot 0.6 (1p level5), SA2 bobot 0.4 (1p level1)
        // SA1: (100/100) × 0.6 × 100 = 60
        // SA2: (20/100) × 0.4 × 100 = 8
        // nilai_aspek = 68, × bobot 1.0 = 68
        $instrumen = $this->createInstrumenWithData([
            ['bobot' => 1.0, 'sub_aspeks' => [
                ['bobot' => 0.6, 'pernyataan_count' => 1],
                ['bobot' => 0.4, 'pernyataan_count' => 1],
            ]],
        ]);

        $evaluasi = $this->createEvaluasi($instrumen);
        $sas = $instrumen->aspeks->first()->subAspeks;

        // SA1: level 5
        $p1 = $sas[0]->pernyataans->first();
        JawabanPernyataan::create([
            'evaluasi_unit_id' => $evaluasi->id,
            'pernyataan_id' => $p1->id,
            'pilihan_mandiri_id' => $p1->pilihans->where('level', 5)->first()->id,
        ]);

        // SA2: level 1
        $p2 = $sas[1]->pernyataans->first();
        JawabanPernyataan::create([
            'evaluasi_unit_id' => $evaluasi->id,
            'pernyataan_id' => $p2->id,
            'pilihan_mandiri_id' => $p2->pilihans->where('level', 1)->first()->id,
        ]);

        $hasil = $this->service->hitung($evaluasi, 'operator');

        $this->assertEquals(68.00, $hasil['nilai_total']);
    }

    public function test_nilai_total_max_100(): void
    {
        $instrumen = $this->createInstrumenWithData([
            ['bobot' => 0.5, 'sub_aspeks' => [
                ['bobot' => 0.5, 'pernyataan_count' => 1],
                ['bobot' => 0.5, 'pernyataan_count' => 1],
            ]],
            ['bobot' => 0.5, 'sub_aspeks' => [
                ['bobot' => 1.0, 'pernyataan_count' => 1],
            ]],
        ]);

        $evaluasi = $this->createEvaluasi($instrumen);

        // All level 5
        foreach ($instrumen->aspeks as $aspek) {
            foreach ($aspek->subAspeks as $sa) {
                foreach ($sa->pernyataans as $p) {
                    JawabanPernyataan::create([
                        'evaluasi_unit_id' => $evaluasi->id,
                        'pernyataan_id' => $p->id,
                        'pilihan_mandiri_id' => $p->pilihans->where('level', 5)->first()->id,
                    ]);
                }
            }
        }

        $hasil = $this->service->hitung($evaluasi, 'operator');
        $this->assertLessThanOrEqual(100, $hasil['nilai_total']);
        $this->assertEquals(100.00, $hasil['nilai_total']);
    }

    #[DataProvider('predikatProvider')]
    public function test_predikat_mapping(float $nilai, string $expectedKode): void
    {
        $result = $this->service->tentukanPredikat($nilai);
        $this->assertEquals($expectedKode, $result['kode']);
    }

    public static function predikatProvider(): array
    {
        return [
            'AA boundary' => [90.01, 'AA'],
            'AA 100' => [100.0, 'AA'],
            'A boundary' => [80.01, 'A'],
            'A at 90' => [90.0, 'A'],
            'BB boundary' => [70.01, 'BB'],
            'BB at 80' => [80.0, 'BB'],
            'B boundary' => [60.01, 'B'],
            'B at 70' => [70.0, 'B'],
            'CC boundary' => [50.01, 'CC'],
            'CC at 60' => [60.0, 'CC'],
            'C boundary' => [30.01, 'C'],
            'C at 50' => [50.0, 'C'],
            'D at 30' => [30.0, 'D'],
            'D at 0' => [0.0, 'D'],
            'D at 15' => [15.0, 'D'],
        ];
    }

    public function test_rincian_structure(): void
    {
        $instrumen = $this->createInstrumenWithData([
            ['bobot' => 1.0, 'sub_aspeks' => [
                ['bobot' => 1.0, 'pernyataan_count' => 1],
            ]],
        ]);

        $evaluasi = $this->createEvaluasi($instrumen);
        $p = $instrumen->aspeks->first()->subAspeks->first()->pernyataans->first();
        JawabanPernyataan::create([
            'evaluasi_unit_id' => $evaluasi->id,
            'pernyataan_id' => $p->id,
            'pilihan_mandiri_id' => $p->pilihans->where('level', 3)->first()->id,
        ]);

        $hasil = $this->service->hitung($evaluasi, 'operator');

        $this->assertArrayHasKey('nilai_total', $hasil);
        $this->assertArrayHasKey('predikat_kode', $hasil);
        $this->assertArrayHasKey('predikat_label', $hasil);
        $this->assertArrayHasKey('rincian', $hasil);
        $this->assertCount(1, $hasil['rincian']);
        $this->assertArrayHasKey('sub_aspeks', $hasil['rincian'][0]);
        $this->assertEquals(60.00, $hasil['nilai_total']);
        $this->assertEquals('CC', $hasil['predikat_kode']);
    }
}
