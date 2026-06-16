# 03 — Roadmap

Pemilik urutan fase. Tiap fase = **vertical slice** yang bisa didemokan (DB → service → UI), bukan per-layer. Fitur dirujuk dari `docs/01_PRD.md`.

| Fase | Tujuan demoable | Fitur tercakup |
|---|---|---|
| **F1 Fondasi** | Login bekerja, menu beda per peran, CRUD user | F-AUTH, F-USER |
| **F2 Master & Persiapan** | Admin buat OPD + UK/UP, buka periode, tugaskan auditor, isi Data Umum OPD | F-MASTER |
| **F3 Instrumen ASKI** | Admin kelola instrumen UK/UP ber-versi + bobot; seeder data ASKI awal | F-INSTR |
| **F4 Evaluasi Mandiri** | Operator OPD memilih level + upload bukti untuk UK & UP; tahap EVALUASI_MANDIRI jalan | F-EM |
| **F5 Penilaian Mandiri + RHAS Sementara** | Auditor ubah pilihan + catatan; cetak RHAS Sementara | F-PM, F-PDF (sebagian) |
| **F6 Scoring + Predikat** | Mesin nilai berbobot + predikat tampil per unit; uji angka contoh | F-SCORE |
| **F7 Evaluasi & Penilaian Final + Dokumen** | Tahap EVALUASI_FINAL & PENILAIAN_FINAL; cetak RHAS Final, Rekapitulasi, Uraian | F-EF, F-PF, F-PDF (penuh) |
| **F8 Finalisasi + Dashboard + Hardening** | Penguncian periode (SELESAI), dashboard rekap, pengetatan keamanan & validasi | F-LOCK, F-DASH |

Urutan ini menempatkan **scoring (F6) sebelum dokumen final (F7)** karena RHAS Final & Rekapitulasi bergantung pada nilai yang benar. State machine 6 tahap dirilis bertahap mengikuti fase.
