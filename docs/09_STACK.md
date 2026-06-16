# 09 — Stack

Pemilik daftar teknologi & versi.

| Lapisan | Teknologi | Versi |
|---|---|---|
| Bahasa | PHP | 8.3 |
| Framework | Laravel | 12 |
| Database | MySQL | 8 |
| UI | Bootstrap | 5.3 |
| Template admin | AdminLTE | 4 |
| Interaktivitas | Vanilla JS (ES modules) | — |
| PDF | barryvdh/laravel-dompdf | terbaru kompatibel |
| Web server | Nginx | stabil |
| Runtime | PHP-FPM | 8.3 |
| OS | Ubuntu | LTS |

## Teknologi Terlarang (+ alasan)
- **jQuery** — preferensi proyek; gunakan Vanilla JS agar dependensi minimal.
- **Tailwind** — proyek memakai Bootstrap 5.3 + AdminLTE; mencampur dua sistem CSS dilarang.

Penambahan dependency baru wajib disertai alasan tercatat (lihat `docs/20_GUARDRAILS.md`).
