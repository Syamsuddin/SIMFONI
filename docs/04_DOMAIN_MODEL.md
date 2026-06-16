# 04 — Domain Model

Pemilik bahasa & entitas **konseptual**. Skema fisik (tabel/kolom) ada di `docs/07_DATA_MODEL.md`.

## Glosarium

| Istilah | Makna |
|---|---|
| OPD | Organisasi Perangkat Daerah yang dievaluasi kearsipannya |
| UK | Unit Kearsipan — 1 per OPD, dikepalai Sekretaris OPD |
| UP | Unit Pengolah — banyak per OPD, dikepalai pejabat setingkat Eselon III |
| ASKI-UK | Instrumen Audit Sistem Kearsipan Internal untuk Unit Kearsipan |
| ASKI-UP | Instrumen untuk Unit Pengolah (memiliki level "Bagian" yang tak ada di ASKI-UK) |
| Aspek | Pengelompokan teratas instrumen (mis. Pengelolaan Arsip Dinamis; Sumber Daya Kearsipan) |
| Sub-Aspek | Bagian dari Aspek (mis. Penciptaan, Penggunaan, Pemeliharaan, Penyusutan) |
| Bagian | Pengelompokan opsional di ASKI-UP: Elektronik / Konvensional (NULL pada ASKI-UK) |
| Pernyataan | Butir yang dijawab OPD; tempat upload bukti dukung; memiliki LEVEL |
| Pilihan | Opsi jawaban berjenjang sebuah Pernyataan; membawa level, skor, keterangan, kriteria |
| Level | Tingkat 1–5 yang dipilih untuk sebuah Pernyataan |
| Skor | Nilai dari level terpilih; peta level→skor & kaskade bobot bersifat kanonik di `docs/06` |
| N/A | Pernyataan tidak dinilai (level "-"), dikecualikan dari perhitungan |
| Periode Evaluasi | Siklus audit satu tahun, memiliki status salah satu dari 6 tahap |
| Data Umum OPD | Data wajib OPD yang diisi sebelum/selama evaluasi |
| Penugasan Auditor | Penetapan auditor untuk satu OPD pada satu periode |
| RHAS | Risalah Hasil Audit (Sementara/Final) per unit |
| Rekapitulasi | Dokumen nilai berbobot + predikat per unit |
| Uraian / BAB II | Uraian Hasil Pengawasan per pernyataan + rekomendasi tahun berikutnya |
| Predikat | Kategori hasil (AA…D) dari nilai akhir 0–100 |

## Relasi Konseptual
- Satu **OPD** memiliki tepat satu **UK** dan banyak **UP** (keduanya jenis **Unit**).
- Satu **Periode** menugaskan satu **Auditor** ke satu **OPD**; auditor menilai seluruh unit OPD itu.
- Tiap **Unit** dievaluasi memakai **Instrumen** sesuai jenisnya (UK→ASKI-UK, UP→ASKI-UP) versi tahun periode.
- Satu **Instrumen** terdiri atas **Aspek → Sub-Aspek → [Bagian]? → Pernyataan → Pilihan**.
- Tiap **Pernyataan** untuk satu Unit pada satu Periode menghasilkan satu **Jawaban**, yang memuat pilihan tiap tahap + **Bukti Dukung** (banyak file).
