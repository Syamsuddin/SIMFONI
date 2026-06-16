# 22 — Change Policy

Pemilik kebijakan perubahan. **Friksi sebanding irreversibilitas.** Langkah rilis di `docs/25`.

## Git
- Branch per fitur; **dilarang commit langsung ke `main`**.
- Perubahan masuk lewat PR + review.

## Operasi Irreversibel (wajib gerbang konfirmasi manusia)
| Operasi | Pengaman |
|---|---|
| Migrasi destruktif (drop/ubah kolom berdata) | Dry-run (`--pretend`), backup, konfirmasi |
| **Transisi tahap mundur** | Konfirmasi eksplisit; catat alasan (`docs/15`) |
| Hapus `periode_evaluasi` | Konfirmasi; cek tidak ada hasil terkunci |
| **Finalisasi/penguncian (`SELESAI`)** | Konfirmasi; setelah ini hasil read-only |

## Rollback
Setiap perubahan berisiko menyertakan jalur balik (migrasi punya `down`; deploy punya rencana rollback `docs/25`). Operasi DB dibungkus transaksi (`docs/14`).
