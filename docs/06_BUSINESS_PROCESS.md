# 06 — Business Process & Scoring

Pemilik alur proses **dan algoritma penilaian** (sumber kebenaran skor). Peran dirujuk dari `docs/05`; skema penyimpanan dari `docs/07`.

## State Machine Periode (6 Tahap)

| # | Status (enum) | Aktor & aksi | Keluaran |
|---|---|---|---|
| 1 | `PERSIAPAN` | Super Admin: setup OPD, UK/UP, user, penugasan auditor, Data Umum OPD, buka periode | — |
| 2 | `EVALUASI_MANDIRI` | Operator OPD: pilih level + upload bukti tiap pernyataan (UK & tiap UP) | — |
| 3 | `PENILAIAN_MANDIRI` | Auditor: ubah pilihan bila perlu + catatan | **RHAS Sementara** |
| 4 | `EVALUASI_FINAL` | Operator OPD: lengkapi bukti, naik-turunkan pilihan berdasar catatan | — |
| 5 | `PENILAIAN_FINAL` | Auditor: tetapkan pilihan akhir + catatan + rekomendasi | **RHAS Final + Rekapitulasi + Uraian** |
| 6 | `SELESAI` | Super Admin: finalisasi & **kunci** periode | Hasil read-only (arsip) |

### Aturan Transisi
- **Hanya `super_admin`** yang memicu transisi **maju**.
- Transisi maju punya **guard** (syarat): 1→2 semua auditor & unit tertugaskan; 2→3 seluruh OPD submit (atau deadline); 3→4 seluruh auditor selesai penilaian mandiri; 4→5 seluruh OPD selesai perbaikan; 5→6 seluruh auditor selesai penilaian final.
- Transisi **mundur** & penguncian `SELESAI` bersifat **irreversibel** → wajib gerbang konfirmasi (lihat `docs/22_CHANGE_POLICY.md`).
- Penerbitan PDF terjadi **otomatis** di akhir tahap 3 dan 5; bukan tahap tersendiri.

## Algoritma Penilaian (KANONIK — jangan diduplikasi di dokumen lain)

### Peta Level → Skor (OTORITATIF, linear)
| Level | 1 | 2 | 3 | 4 | 5 |
|---|---|---|---|---|---|
| Skor | 20 | 40 | 60 | 80 | 100 |

> Catatan: tabel "REFERENSI NILAI DAN LEVEL" pada file Excel sumber (0–4 → 0/20/50/70/100) **dinyatakan usang**. Yang berlaku adalah tabel di atas.

### Kaskade Berbobot (per unit, per periode)
Misalkan untuk satu Sub-Aspek terdapat pernyataan yang **dinilai** (bukan N/A):

1. `skor_pernyataan` = skor dari level pilihan terpilih (20…100). N/A dikecualikan.
2. `nilai_sub_aspek` = Σ `skor_pernyataan` pada sub-aspek itu.
3. `standar_sub_aspek` = (jumlah pernyataan dinilai) × 100.
4. `nilai_tertimbang_sub_aspek` = (`nilai_sub_aspek` / `standar_sub_aspek`) × `bobot_sub_aspek` × 100.
5. `nilai_aspek` = Σ `nilai_tertimbang_sub_aspek` dalam aspek itu.
6. `nilai_akhir_aspek` = `nilai_aspek` × `bobot_aspek`.
7. `nilai_total` = Σ `nilai_akhir_aspek` (skala 0–100).

Invarian: Σ bobot sub-aspek dalam satu aspek = 1; Σ bobot aspek = 1; karenanya `nilai_total` maksimum = 100.

### Predikat (dari `nilai_total`)
| Nilai | Predikat |
|---|---|
| > 90 | AA (Sangat Memuaskan) |
| > 80 | A (Memuaskan) |
| > 70 | BB (Sangat Baik) |
| > 60 | B (Baik) |
| > 50 | CC (Cukup) |
| > 30 | C (Kurang) |
| ≥ 0 | D (Sangat Kurang) |

Bobot sub-aspek & aspek **berbeda antara ASKI-UK dan ASKI-UP** dan disimpan per instrumen per tahun (lihat `docs/07`). Mesin perhitungan diisolasi di `ScoringService` (lihat `docs/08`).

## Artefak Keluaran (PDF)
RHAS (per unit; kolom NO/ASPEK-PERNYATAAN/KONDISI FAKTUAL/LEVEL/CATATAN; blok tanda tangan), Rekapitulasi (tabel bobot + nilai akhir + predikat), Uraian/BAB II (per pernyataan + kolom REKOMENDASI). Header RHAS-UK memakai label "Unit Kearsipan", RHAS-UP memakai "Unit Pengolah".
