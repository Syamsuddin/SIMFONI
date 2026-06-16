# 15 — Observability

Pemilik logging & metrik.

## Yang Dicatat (log terstruktur)
- Transisi tahap periode: dari→ke, pemicu (user), waktu, hasil guard.
- Perhitungan ulang skor: unit, nilai_total, predikat.
- Aksi auditor mengubah pilihan: jawaban_id, dari→ke level, oleh siapa.
- Upload/replace/hapus bukti dukung: jawaban_id, nama file, oleh siapa.
- Finalisasi/penguncian periode.

## Level
`info` (aksi normal penting di atas), `warning` (guard gagal, upload ditolak), `error` (exception). Konteks menyertakan user_id, periode_id, unit_id bila relevan.

## Catatan
Metrik/monitoring eksternal `[TERBUKA]` (ditunda pasca-MVP). Diagnosa memakai log ini: `docs/16`.
