# 07 — Data Model

**Sumber kebenaran skema.** Dokumen lain MERUJUK ke sini, tidak menyalin. Istilah domain di `docs/04`; algoritma yang memakai data ini di `docs/06`.

Konvensi: tabel `snake_case` jamak, PK `id` (bigint unsigned), `created_at/updated_at`, soft delete (`deleted_at`) pada entitas ber-audit. FK `<entitas>_id`.

## Master & Organisasi
**users** — id, name, email (unique), password (hash), role enum(`super_admin`,`auditor`,`operator_opd`,`viewer`), opd_id (nullable, FK→opd; untuk operator), is_active, timestamps.
**opd** — id, kode (unique), nama, timestamps, soft delete.
**unit** — id, opd_id (FK), jenis enum(`UK`,`UP`), nama, nama_kepala, jabatan_kepala, timestamps, soft delete. Constraint: maksimum 1 baris `jenis=UK` per opd_id (validasi aplikasi + unique index parsial bila didukung).
**periode_evaluasi** — id, tahun (unique), status enum 6 tahap (default `PERSIAPAN`), tanggal_buka, tanggal_exit_meeting (nullable), locked_at (nullable), timestamps.
**penugasan_auditor** — id, periode_id (FK), opd_id (FK), auditor_id (FK→users), timestamps. Unique(periode_id, opd_id).
**data_umum_opd** — id, periode_id (FK), opd_id (FK), payload JSON (field data umum), timestamps. Unique(periode_id, opd_id).

## Instrumen (ber-versi)
**instrumen** — id, jenis enum(`ASKI-UK`,`ASKI-UP`), tahun, versi, is_active, timestamps. Unique(jenis, tahun, versi).
**aspek** — id, instrumen_id (FK), nomor, nama, bobot_aspek decimal(5,4), urutan.
**sub_aspek** — id, aspek_id (FK), nomor, nama, bobot_sub_aspek decimal(5,4), urutan.
**bagian** — id, sub_aspek_id (FK), kode enum(`A`,`B`), nama enum(`Elektronik`,`Konvensional`), urutan. **Nullable secara konseptual**: hanya ada untuk instrumen ASKI-UP.
**pernyataan** — id, sub_aspek_id (FK), bagian_id (nullable, FK→bagian), nomor, teks, urutan.
**pilihan** — id, pernyataan_id (FK), level tinyint(1–5), skor smallint(20/40/60/80/100), keterangan text, kriteria text, urutan. Unique(pernyataan_id, level).

> Invarian bobot: Σ bobot_sub_aspek per aspek = 1.0; Σ bobot_aspek per instrumen = 1.0. Ditegakkan saat simpan instrumen.

## Evaluasi & Jawaban
**evaluasi_unit** — id, periode_id (FK), unit_id (FK), instrumen_id (FK), status_pengisian enum(`belum`,`mandiri_selesai`,`final_selesai`), timestamps. Unique(periode_id, unit_id).
**jawaban_pernyataan** — id, evaluasi_unit_id (FK), pernyataan_id (FK), is_na boolean default false,
  pilihan_mandiri_id (nullable, FK→pilihan), kondisi_faktual text (nullable),
  pilihan_nilai_mandiri_id (nullable, FK→pilihan), catatan_mandiri text (nullable),
  pilihan_final_id (nullable, FK→pilihan),
  pilihan_nilai_final_id (nullable, FK→pilihan), catatan_final text (nullable), rekomendasi text (nullable),
  timestamps. Unique(evaluasi_unit_id, pernyataan_id).
**bukti_dukung** — id, jawaban_pernyataan_id (FK), original_name, path, mime, size_bytes, uploaded_by (FK→users), timestamps. Validasi mime∈{pdf,jpg,png}, size ≤ 5 MB (lihat `docs/21`).

## Hasil (snapshot saat finalisasi)
**hasil_evaluasi** — id, evaluasi_unit_id (FK), nilai_total decimal(6,2), predikat_kode, predikat_label, rincian JSON (nilai per aspek/sub-aspek untuk Rekapitulasi), dibekukan_at, timestamps. Unique(evaluasi_unit_id).

## Catatan Relasi Kunci
- `pernyataan` boleh dimiliki langsung oleh `sub_aspek` (ASKI-UK) atau lewat `bagian` (ASKI-UP) — `bagian_id` nullable membedakannya.
- Empat kolom `pilihan_*_id` pada `jawaban_pernyataan` merekam 4 titik sentuh tahap (mandiri OPD, nilai mandiri auditor, final OPD, nilai final auditor) tanpa kehilangan jejak.
