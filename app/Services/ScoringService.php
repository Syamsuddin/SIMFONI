<?php

namespace App\Services;

use App\Models\EvaluasiUnit;
use App\Models\JawabanPernyataan;

class ScoringService
{
    private const PREDIKAT = [
        ['min' => 90.01, 'kode' => 'AA', 'label' => 'Sangat Memuaskan'],
        ['min' => 80.01, 'kode' => 'A',  'label' => 'Memuaskan'],
        ['min' => 70.01, 'kode' => 'BB', 'label' => 'Sangat Baik'],
        ['min' => 60.01, 'kode' => 'B',  'label' => 'Baik'],
        ['min' => 50.01, 'kode' => 'CC', 'label' => 'Cukup'],
        ['min' => 30.01, 'kode' => 'C',  'label' => 'Kurang'],
        ['min' => 0,     'kode' => 'D',  'label' => 'Sangat Kurang'],
    ];

    /**
     * Hitung nilai total dan rincian per aspek/sub-aspek untuk satu evaluasi unit.
     *
     * @return array{nilai_total: float, predikat_kode: string, predikat_label: string, rincian: array}
     */
    public function hitung(EvaluasiUnit $evaluasi, string $tahap = 'mandiri'): array
    {
        $evaluasi->load([
            'instrumen.aspeks.subAspeks.pernyataans',
            'jawabans',
        ]);

        $pilihanColumn = match ($tahap) {
            'mandiri' => 'pilihan_nilai_mandiri_id',
            'final' => 'pilihan_nilai_final_id',
            default => 'pilihan_mandiri_id',
        };

        $jawabansMap = $evaluasi->jawabans->keyBy('pernyataan_id');

        $rincian = [];
        $nilaiTotal = 0;

        foreach ($evaluasi->instrumen->aspeks as $aspek) {
            $aspekRincian = [
                'nomor' => $aspek->nomor,
                'nama' => $aspek->nama,
                'bobot_aspek' => (float) $aspek->bobot_aspek,
                'sub_aspeks' => [],
                'nilai_aspek' => 0,
                'nilai_akhir_aspek' => 0,
            ];

            $nilaiAspek = 0;

            foreach ($aspek->subAspeks as $subAspek) {
                $result = $this->hitungSubAspek($subAspek, $jawabansMap, $pilihanColumn);

                $aspekRincian['sub_aspeks'][] = [
                    'nomor' => $subAspek->nomor,
                    'nama' => $subAspek->nama,
                    'bobot_sub_aspek' => (float) $subAspek->bobot_sub_aspek,
                    'jumlah_dinilai' => $result['jumlah_dinilai'],
                    'nilai_sub_aspek' => $result['nilai_sub_aspek'],
                    'standar_sub_aspek' => $result['standar_sub_aspek'],
                    'nilai_tertimbang' => $result['nilai_tertimbang'],
                ];

                $nilaiAspek += $result['nilai_tertimbang'];
            }

            $nilaiAkhirAspek = $nilaiAspek * (float) $aspek->bobot_aspek;
            $aspekRincian['nilai_aspek'] = round($nilaiAspek, 4);
            $aspekRincian['nilai_akhir_aspek'] = round($nilaiAkhirAspek, 4);

            $rincian[] = $aspekRincian;
            $nilaiTotal += $nilaiAkhirAspek;
        }

        $nilaiTotal = round($nilaiTotal, 2);
        $predikat = $this->tentukanPredikat($nilaiTotal);

        return [
            'nilai_total' => $nilaiTotal,
            'predikat_kode' => $predikat['kode'],
            'predikat_label' => $predikat['label'],
            'rincian' => $rincian,
        ];
    }

    public function tentukanPredikat(float $nilai): array
    {
        foreach (self::PREDIKAT as $p) {
            if ($nilai >= $p['min']) {
                return ['kode' => $p['kode'], 'label' => $p['label']];
            }
        }

        return ['kode' => 'D', 'label' => 'Sangat Kurang'];
    }

    private function hitungSubAspek($subAspek, $jawabansMap, string $pilihanColumn): array
    {
        $nilaiSubAspek = 0;
        $jumlahDinilai = 0;

        foreach ($subAspek->pernyataans as $pernyataan) {
            $jawaban = $jawabansMap[$pernyataan->id] ?? null;

            if (! $jawaban || $jawaban->is_na) {
                continue;
            }

            $pilihanId = $jawaban->{$pilihanColumn};

            if (! $pilihanId) {
                $pilihanId = $jawaban->pilihan_mandiri_id;
            }

            if (! $pilihanId) {
                continue;
            }

            $pilihan = $pernyataan->pilihans->firstWhere('id', $pilihanId);
            if ($pilihan) {
                $nilaiSubAspek += $pilihan->skor;
                $jumlahDinilai++;
            }
        }

        $standarSubAspek = $jumlahDinilai * 100;

        $nilaiTertimbang = 0;
        if ($standarSubAspek > 0) {
            $nilaiTertimbang = ($nilaiSubAspek / $standarSubAspek)
                * (float) $subAspek->bobot_sub_aspek
                * 100;
        }

        return [
            'jumlah_dinilai' => $jumlahDinilai,
            'nilai_sub_aspek' => $nilaiSubAspek,
            'standar_sub_aspek' => $standarSubAspek,
            'nilai_tertimbang' => round($nilaiTertimbang, 4),
        ];
    }
}
