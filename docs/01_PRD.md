# 01 — Product Requirements (PRD)

Pemilik fitur & user story. Batas scope di `docs/02_SCOPE.md`; urutan rilis di `docs/03_ROADMAP.md`; kriteria terima di `docs/23_ACCEPTANCE_CRITERIA.md`.

## Daftar Fitur

| Kode | Fitur | Prioritas |
|---|---|---|
| F-AUTH | Autentikasi + RBAC 4 peran | MVP |
| F-MASTER | Master OPD, Unit (UK/UP), Periode Evaluasi, Penugasan Auditor, Data Umum OPD | MVP |
| F-INSTR | Instrumen ASKI-UK & ASKI-UP ber-versi tahun (aspek/sub-aspek/bagian/pernyataan/pilihan + bobot) | MVP |
| F-EM | Evaluasi Mandiri OPD: pilih level + upload bukti dukung | MVP |
| F-PM | Penilaian Mandiri auditor: ubah pilihan + catatan; terbit RHAS Sementara | MVP |
| F-EF | Evaluasi Final OPD: lengkapi bukti, naik-turun pilihan | MVP |
| F-PF | Penilaian Final auditor: pilihan akhir + catatan; terbit RHAS Final/Rekapitulasi/Uraian | MVP |
| F-SCORE | Scoring engine berbobot + predikat | MVP |
| F-LOCK | Finalisasi/penguncian periode (tahap SELESAI) | MVP |
| F-DASH | Dashboard rekapitulasi progres & nilai | MVP |
| F-PDF | Generator PDF: RHAS, Rekapitulasi, Uraian (BAB II) | MVP |
| F-USER | Manajemen pengguna | MVP |

## User Story (MVP)

- **F-AUTH** — Sebagai pengguna, saya login dan hanya melihat menu sesuai peran saya, agar akses terbatas dan aman.
- **F-MASTER** — Sebagai Super Admin, saya menyiapkan OPD beserta 1 UK dan beberapa UP, membuka periode tahun berjalan, dan menugaskan auditor per OPD, agar siklus siap dijalankan.
- **F-INSTR** — Sebagai Super Admin, saya mengelola instrumen ASKI per tahun berikut bobot aspek & sub-aspeknya, agar perhitungan mengikuti ketentuan tahun itu.
- **F-EM** — Sebagai Operator OPD, saya memilih level tiap pernyataan untuk UK dan tiap UP saya dan mengunggah bukti dukung, agar kondisi nyata terdokumentasi.
- **F-PM** — Sebagai Auditor, saya meninjau jawaban OPD yang ditugaskan, mengubah pilihan bila perlu, dan memberi catatan, agar penilaian objektif; sistem menerbitkan RHAS Sementara.
- **F-EF** — Sebagai Operator OPD, saya melengkapi bukti yang kurang dan menaik-turunkan pilihan berdasar catatan auditor, agar hasil akhir mencerminkan bukti optimal.
- **F-PF** — Sebagai Auditor, saya menetapkan pilihan akhir + catatan; sistem menerbitkan RHAS Final, Rekapitulasi Nilai, dan Uraian Hasil Pengawasan.
- **F-SCORE** — Sebagai sistem, saya menghitung nilai berbobot dua tingkat dan predikat tiap unit secara otomatis (algoritma kanonik di `docs/06_BUSINESS_PROCESS.md`).
- **F-DASH** — Sebagai Viewer/Pimpinan, saya melihat rekap progres tiap tahap dan nilai/predikat tiap OPD, agar bisa memantau capaian.

## Kebutuhan Non-Fungsional
Otorisasi per peran + per kepemilikan unit (`docs/21_SECURITY_RULES.md`). Bukti dukung tervalidasi tipe & ukuran. Perhitungan skor deterministik & teruji (`docs/13_TESTING.md`).
