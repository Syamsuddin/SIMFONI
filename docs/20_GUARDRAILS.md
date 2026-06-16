# 20 — Guardrails

Pemilik larangan operasional agen. Keamanan detail di `docs/21`; kebijakan perubahan di `docs/22`.

- **JANGAN** hard-code rahasia (kredensial DB, kunci) — gunakan `.env`.
- **JANGAN** menonaktifkan validasi, Policy, atau otorisasi demi "mempercepat".
- **JANGAN** menaruh logika bisnis/perhitungan di Controller.
- **JANGAN** menghitung skor di luar `ScoringService`.
- **JANGAN** mengubah `periode_evaluasi.status` selain lewat `PeriodeStateMachine`.
- **JANGAN** menaruh bukti dukung di `public/`; gunakan storage privat.
- **JANGAN** menambah dependency baru tanpa alasan tercatat.
- **JANGAN** memakai jQuery atau Tailwind (`docs/09`).
- **JANGAN** menjalankan perintah destruktif pada data nyata tanpa konfirmasi (`docs/22`).
