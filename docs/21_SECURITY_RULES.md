# 21 — Security Rules

Pemilik keamanan. Peran dirujuk dari `docs/05`; skema dari `docs/07`.

## Auth & Otorisasi
- Semua route (selain login) butuh autentikasi.
- Otorisasi via **Policy**: per peran **dan** per kepemilikan.
  - `operator_opd` hanya unit/jawaban/bukti milik `users.opd_id`-nya.
  - `auditor` hanya OPD pada `penugasan_auditor` periode aktif.
- Akses tulis dibatasi tahap aktif (operator saat `EVALUASI_*`, auditor saat `PENILAIAN_*`).

## Input & Upload
- Semua input lewat Form Request; tolak yang tak tervalidasi.
- Bukti dukung: validasi **mime ∈ {pdf,jpg,png}** dan **ukuran ≤ 5 MB**; simpan di `storage/app/private/bukti`, sajikan lewat route ber-otorisasi (cegah akses lintas-OPD).

## Rahasia & Abuse
- Rahasia hanya di `.env` (jangan di repo).
- `APP_DEBUG=false` di produksi (`docs/14`).
- Rate limit pada endpoint login.
