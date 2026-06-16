# 00 — Executive Summary

**SIMFONI** — Sistem Informasi Monitoring dan Evaluasi Kearsipan Daerah.

## Masalah
Dinas Perpustakaan dan Kearsipan Daerah (leading sector) memantau audit kearsipan internal seluruh OPD secara manual (Excel terpisah per unit). Akibatnya: bukti dukung tercecer, perhitungan nilai berbobot rawan salah, dan progres tiap tahap evaluasi tidak terpantau terpusat.

## Solusi
Aplikasi web tunggal yang menjalankan **siklus audit kearsipan tahunan 6 tahap** dengan instrumen **ASKI** (ASKI-UK untuk Unit Kearsipan, ASKI-UP untuk Unit Pengolah). Setiap pernyataan dijawab dengan memilih level (1–5) dan **wajib disertai dokumen bukti dukung**. Auditor menilai, OPD memperbaiki, sistem menghitung nilai berbobot dan predikat, lalu menerbitkan dokumen resmi (RHAS, Rekapitulasi, Uraian).

## Nilai & Metrik Sukses
Metrik tunggal: **% OPD yang menuntaskan siklus evaluasi tahunan (sampai tahap SELESAI) tepat waktu.**

## Pengguna
Empat peran: Super Admin (Dinas), Auditor, Operator OPD, Viewer/Pimpinan. Detail di `docs/05_USER_ROLE.md`.

## Cakupan Tingkat Tinggi
Monitoring + evaluasi + penilaian berbobot + penerbitan dokumen, untuk satu kabupaten. Batas tegas (mis. tanpa integrasi SRIKANDI, tanpa mobile, tanpa TTE) di `docs/02_SCOPE.md`. Stack & arsitektur di `docs/09_STACK.md` dan `docs/08_ARCHITECTURE.md`.
