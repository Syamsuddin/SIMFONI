# 05 — User Roles & Access

Pemilik peran & matriks akses. Tahap (state machine) dirujuk dari `docs/06_BUSINESS_PROCESS.md`.

## Peran
| Peran (enum) | Lingkup |
|---|---|
| `super_admin` | Staf Dinas Perpustakaan & Kearsipan. Akses penuh; satu-satunya pemicu transisi tahap. |
| `auditor` | Hanya OPD yang ditugaskan pada periode aktif. Menilai (ubah pilihan + catatan). |
| `operator_opd` | Hanya unit (UK + UP) milik OPD-nya. Mengisi jawaban + upload bukti. |
| `viewer` | Lihat dashboard & laporan saja. Tanpa edit. |

## Matriks Akses (kapabilitas × peran)
| Kapabilitas | super_admin | auditor | operator_opd | viewer |
|---|---|---|---|---|
| Kelola user | ✓ | ✗ | ✗ | ✗ |
| Kelola master OPD/Unit/Periode | ✓ | ✗ | ✗ | ✗ |
| Tugaskan auditor | ✓ | ✗ | ✗ | ✗ |
| Kelola instrumen ASKI | ✓ | ✗ | ✗ | ✗ |
| Picu transisi tahap | ✓ | ✗ | ✗ | ✗ |
| Isi Data Umum OPD | ✓ | ✗ | ✓ (OPD sendiri) | ✗ |
| Isi pilihan + upload bukti (Evaluasi Mandiri/Final) | ✗ | ✗ | ✓ (unit sendiri) | ✗ |
| Ubah pilihan + catatan (Penilaian) | ✗ | ✓ (OPD ditugaskan) | ✗ | ✗ |
| Cetak RHAS/Rekap/Uraian | ✓ | ✓ (OPD ditugaskan) | ✓ (OPD sendiri) | ✓ (lihat) |
| Lihat dashboard | ✓ | ✓ | ✓ | ✓ |

## Aturan Kepemilikan (wajib ditegakkan, lihat `docs/21_SECURITY_RULES.md`)
- `operator_opd` **tidak boleh** mengakses unit/bukti OPD lain.
- `auditor` **tidak boleh** menilai OPD yang tidak ditugaskan kepadanya.
- Akses ditentukan oleh tahap aktif: operator hanya menulis saat `EVALUASI_MANDIRI`/`EVALUASI_FINAL`, auditor hanya saat `PENILAIAN_MANDIRI`/`PENILAIAN_FINAL`.
