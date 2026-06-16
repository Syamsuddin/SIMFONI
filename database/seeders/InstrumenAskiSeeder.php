<?php

namespace Database\Seeders;

use App\Models\Aspek;
use App\Models\Instrumen;
use App\Models\Pernyataan;
use App\Models\SubAspek;
use Illuminate\Database\Seeder;

class InstrumenAskiSeeder extends Seeder
{
    private const LEVEL_SKOR = [1 => 20, 2 => 40, 3 => 60, 4 => 80, 5 => 100];

    public function run(): void
    {
        $this->seedASKIUK();
        $this->seedASKIUP();
    }

    private function seedASKIUK(): void
    {
        $instrumen = Instrumen::create([
            'jenis' => 'ASKI-UK',
            'tahun' => 2026,
            'versi' => '1.0',
            'is_active' => true,
        ]);

        $aspeks = [
            [
                'nomor' => 'I',
                'nama' => 'Pengelolaan Arsip Dinamis',
                'bobot_aspek' => 0.6000,
                'urutan' => 1,
                'sub_aspeks' => [
                    [
                        'nomor' => 'I.1',
                        'nama' => 'Penciptaan Arsip',
                        'bobot_sub_aspek' => 0.2500,
                        'urutan' => 1,
                        'pernyataans' => [
                            ['nomor' => '1', 'teks' => 'Tersedia Tata Naskah Dinas yang ditetapkan oleh pimpinan OPD', 'urutan' => 1],
                            ['nomor' => '2', 'teks' => 'Tersedia Klasifikasi Arsip yang ditetapkan oleh pimpinan OPD', 'urutan' => 2],
                            ['nomor' => '3', 'teks' => 'Tersedia Sistem Klasifikasi Keamanan dan Akses Arsip yang ditetapkan', 'urutan' => 3],
                        ],
                    ],
                    [
                        'nomor' => 'I.2',
                        'nama' => 'Penggunaan Arsip',
                        'bobot_sub_aspek' => 0.2500,
                        'urutan' => 2,
                        'pernyataans' => [
                            ['nomor' => '4', 'teks' => 'Tersedia prosedur penggunaan arsip yang ditetapkan', 'urutan' => 1],
                            ['nomor' => '5', 'teks' => 'Tersedia sarana bantu penemuan kembali arsip (finding aids)', 'urutan' => 2],
                        ],
                    ],
                    [
                        'nomor' => 'I.3',
                        'nama' => 'Pemeliharaan Arsip',
                        'bobot_sub_aspek' => 0.2500,
                        'urutan' => 3,
                        'pernyataans' => [
                            ['nomor' => '6', 'teks' => 'Tersedia tempat penyimpanan arsip yang memadai (filing cabinet, rak arsip)', 'urutan' => 1],
                            ['nomor' => '7', 'teks' => 'Arsip dinamis tertata sesuai klasifikasi arsip', 'urutan' => 2],
                        ],
                    ],
                    [
                        'nomor' => 'I.4',
                        'nama' => 'Penyusutan Arsip',
                        'bobot_sub_aspek' => 0.2500,
                        'urutan' => 4,
                        'pernyataans' => [
                            ['nomor' => '8', 'teks' => 'Tersedia Jadwal Retensi Arsip (JRA) yang ditetapkan pimpinan OPD', 'urutan' => 1],
                            ['nomor' => '9', 'teks' => 'Penyusutan arsip dilaksanakan sesuai JRA', 'urutan' => 2],
                        ],
                    ],
                ],
            ],
            [
                'nomor' => 'II',
                'nama' => 'Sumber Daya Kearsipan',
                'bobot_aspek' => 0.4000,
                'urutan' => 2,
                'sub_aspeks' => [
                    [
                        'nomor' => 'II.1',
                        'nama' => 'SDM Kearsipan',
                        'bobot_sub_aspek' => 0.5000,
                        'urutan' => 1,
                        'pernyataans' => [
                            ['nomor' => '10', 'teks' => 'Tersedia arsiparis atau pengelola arsip yang kompeten', 'urutan' => 1],
                            ['nomor' => '11', 'teks' => 'Arsiparis/pengelola arsip mengikuti pembinaan kearsipan', 'urutan' => 2],
                        ],
                    ],
                    [
                        'nomor' => 'II.2',
                        'nama' => 'Prasarana dan Sarana',
                        'bobot_sub_aspek' => 0.5000,
                        'urutan' => 2,
                        'pernyataans' => [
                            ['nomor' => '12', 'teks' => 'Tersedia ruang penyimpanan arsip yang memenuhi standar', 'urutan' => 1],
                            ['nomor' => '13', 'teks' => 'Tersedia anggaran kearsipan yang memadai', 'urutan' => 2],
                        ],
                    ],
                ],
            ],
        ];

        $this->createHierarchy($instrumen, $aspeks);
    }

    private function seedASKIUP(): void
    {
        $instrumen = Instrumen::create([
            'jenis' => 'ASKI-UP',
            'tahun' => 2026,
            'versi' => '1.0',
            'is_active' => true,
        ]);

        $aspeks = [
            [
                'nomor' => 'I',
                'nama' => 'Pengelolaan Arsip Dinamis',
                'bobot_aspek' => 0.6000,
                'urutan' => 1,
                'sub_aspeks' => [
                    [
                        'nomor' => 'I.1',
                        'nama' => 'Penciptaan Arsip',
                        'bobot_sub_aspek' => 0.3333,
                        'urutan' => 1,
                        'bagians' => [
                            [
                                'kode' => 'A',
                                'nama' => 'Elektronik',
                                'urutan' => 1,
                                'pernyataans' => [
                                    ['nomor' => '1a', 'teks' => 'Penciptaan arsip elektronik menggunakan aplikasi resmi', 'urutan' => 1],
                                    ['nomor' => '2a', 'teks' => 'Arsip elektronik memiliki metadata yang lengkap', 'urutan' => 2],
                                ],
                            ],
                            [
                                'kode' => 'B',
                                'nama' => 'Konvensional',
                                'urutan' => 2,
                                'pernyataans' => [
                                    ['nomor' => '1b', 'teks' => 'Penciptaan arsip konvensional mengikuti tata naskah dinas', 'urutan' => 1],
                                    ['nomor' => '2b', 'teks' => 'Arsip konvensional diberi indeks klasifikasi', 'urutan' => 2],
                                ],
                            ],
                        ],
                    ],
                    [
                        'nomor' => 'I.2',
                        'nama' => 'Penggunaan Arsip',
                        'bobot_sub_aspek' => 0.3333,
                        'urutan' => 2,
                        'pernyataans' => [
                            ['nomor' => '3', 'teks' => 'Tersedia prosedur peminjaman dan pengembalian arsip', 'urutan' => 1],
                            ['nomor' => '4', 'teks' => 'Terdapat buku agenda atau pencatatan surat masuk/keluar', 'urutan' => 2],
                        ],
                    ],
                    [
                        'nomor' => 'I.3',
                        'nama' => 'Pemeliharaan dan Penyusutan',
                        'bobot_sub_aspek' => 0.3334,
                        'urutan' => 3,
                        'pernyataans' => [
                            ['nomor' => '5', 'teks' => 'Arsip aktif tersimpan di unit pengolah dengan penataan baik', 'urutan' => 1],
                            ['nomor' => '6', 'teks' => 'Arsip inaktif dipindahkan ke unit kearsipan sesuai JRA', 'urutan' => 2],
                        ],
                    ],
                ],
            ],
            [
                'nomor' => 'II',
                'nama' => 'Sumber Daya Kearsipan',
                'bobot_aspek' => 0.4000,
                'urutan' => 2,
                'sub_aspeks' => [
                    [
                        'nomor' => 'II.1',
                        'nama' => 'SDM Kearsipan',
                        'bobot_sub_aspek' => 0.5000,
                        'urutan' => 1,
                        'pernyataans' => [
                            ['nomor' => '7', 'teks' => 'Tersedia petugas pengelola arsip di unit pengolah', 'urutan' => 1],
                        ],
                    ],
                    [
                        'nomor' => 'II.2',
                        'nama' => 'Prasarana',
                        'bobot_sub_aspek' => 0.5000,
                        'urutan' => 2,
                        'pernyataans' => [
                            ['nomor' => '8', 'teks' => 'Tersedia sarana penyimpanan arsip di unit pengolah', 'urutan' => 1],
                        ],
                    ],
                ],
            ],
        ];

        $this->createHierarchy($instrumen, $aspeks);
    }

    private function createHierarchy(Instrumen $instrumen, array $aspeks): void
    {
        foreach ($aspeks as $aspekData) {
            $subAspeks = $aspekData['sub_aspeks'];
            unset($aspekData['sub_aspeks']);

            $aspek = $instrumen->aspeks()->create($aspekData);

            foreach ($subAspeks as $saData) {
                $pernyataans = $saData['pernyataans'] ?? [];
                $bagians = $saData['bagians'] ?? [];
                unset($saData['pernyataans'], $saData['bagians']);

                $subAspek = $aspek->subAspeks()->create($saData);

                foreach ($pernyataans as $pData) {
                    $pernyataan = $subAspek->pernyataans()->create($pData);
                    $this->createPilihan($pernyataan);
                }

                foreach ($bagians as $bagianData) {
                    $bagianPernyataans = $bagianData['pernyataans'] ?? [];
                    unset($bagianData['pernyataans']);

                    $bagian = $subAspek->bagians()->create($bagianData);

                    foreach ($bagianPernyataans as $pData) {
                        $pData['sub_aspek_id'] = $subAspek->id;
                        $pData['bagian_id'] = $bagian->id;
                        $pernyataan = Pernyataan::create($pData);
                        $this->createPilihan($pernyataan);
                    }
                }
            }
        }
    }

    private function createPilihan(Pernyataan $pernyataan): void
    {
        foreach (self::LEVEL_SKOR as $level => $skor) {
            $pernyataan->pilihans()->create([
                'level' => $level,
                'skor' => $skor,
                'keterangan' => "Level {$level}",
                'kriteria' => "Kriteria untuk level {$level}",
                'urutan' => $level,
            ]);
        }
    }
}
