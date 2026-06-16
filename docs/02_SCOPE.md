# 02 — Scope

Pemilik batas. Gerbang anti scope-creep: bila sebuah task menyentuh out-of-scope, **berhenti dan konfirmasi** ke pemilik produk.

## In-Scope (MVP)
- Siklus audit kearsipan internal **6 tahap** untuk satu kabupaten (daftar tahap kanonik di `docs/06_BUSINESS_PROCESS.md`).
- Dua instrumen: **ASKI-UK** dan **ASKI-UP**, ber-versi per tahun.
- Pengisian jawaban per pernyataan + **upload bukti dukung wajib**.
- Penilaian auditor (mandiri & final) + catatan.
- Scoring berbobot dua tingkat + predikat.
- Penerbitan PDF: RHAS Sementara/Final, Rekapitulasi Nilai, Uraian (BAB II).
- Dashboard, manajemen pengguna, RBAC 4 peran.

## Out-of-Scope (eksplisit)
1. **Integrasi SRIKANDI / SIKD / SIKN-ANRI** — tidak ada sinkronisasi otomatis ke sistem nasional.
2. **Mobile app (Android/iOS)** — hanya web responsif.
3. **Tanda Tangan Elektronik (TTE/e-sign)** — penandatanganan dokumen dilakukan di luar sistem.
4. **Multi-kabupaten / multi-tenant** — satu instansi/kabupaten saja.
5. **Notifikasi email otomatis antar-tahap** — ditunda (lihat `[TERBUKA]` di `docs/_MANIFEST.json`).

## Asumsi & Batasan
- N/A pada pernyataan dikecualikan dari perhitungan skor.
- Satu auditor menangani seluruh UK + UP dalam satu OPD.
- Bukti dukung disimpan lokal di server.
