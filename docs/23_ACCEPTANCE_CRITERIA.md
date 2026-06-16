# 23 — Acceptance Criteria

Diturunkan dari fitur (`docs/01`) + definisi terima. Verifikasi mengacu algoritma `docs/06` dan tes `docs/13`. Patokan "selesai" universal di `docs/24`.

## F-AUTH
- Given pengguna `viewer`, When login, Then hanya menu lihat yang muncul; akses route admin → 403.
- Verifikasi: `php artisan test --filter=AuthAccessTest` → lulus.

## F-MASTER
- Given Super Admin, When membuat OPD, Then hanya boleh 1 UK + boleh banyak UP; percobaan UK kedua ditolak.
- Verifikasi: feature test pembuatan unit lulus; constraint UK tunggal teruji.

## F-INSTR
- Given instrumen ASKI-UP, When disimpan, Then Σ bobot sub-aspek tiap aspek = 1 dan Σ bobot aspek = 1; jika tidak, simpan ditolak.
- Verifikasi: feature test invarian bobot lulus.

## F-EM / F-EF
- Given Operator OPD pada tahap `EVALUASI_MANDIRI`, When memilih level pernyataan tanpa bukti, Then sistem mewajibkan minimal 1 bukti (kecuali ditandai N/A).
- Verifikasi: feature test pengisian + upload lulus; upload non-pdf/jpg/png ditolak.

## F-PM / F-PF
- Given Auditor ditugaskan, When mengubah pilihan + menambah catatan pada tahap penilaian, Then perubahan tersimpan dan tercatat di log (`docs/15`).
- Then akhir tahap → RHAS (Sementara/Final) ter-generate.

## F-SCORE
- Given satu unit dengan jawaban lengkap, When skor dihitung, Then `nilai_total` sesuai kaskade `docs/06`, N/A dikecualikan, dan predikat sesuai ambang.
- Verifikasi: `php artisan test --filter=ScoringServiceTest` → lulus (kasus 90.01→AA, 70.0→B, 30.0→D).

## F-LOCK
- Given tahap `PENILAIAN_FINAL` tuntas, When Super Admin finalisasi, Then status → `SELESAI`, `hasil_evaluasi` dibekukan, seluruh data read-only.
- Verifikasi: feature test penguncian lulus; percobaan edit pasca-lock ditolak.

## F-DASH / F-PDF
- Given periode aktif, When membuka dashboard, Then progres tiap tahap & nilai/predikat per OPD tampil.
- Then RHAS/Rekapitulasi/Uraian dapat diunduh sebagai PDF dengan header & blok tanda tangan benar.
