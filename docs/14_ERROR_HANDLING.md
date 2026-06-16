# 14 — Error Handling

Pemilik pola penanganan error runtime.

## Klasifikasi
| Jenis | Penanganan |
|---|---|
| Validasi input | Kembalikan ke form dengan pesan field (Form Request) |
| Otorisasi gagal | 403 + pesan singkat; jangan ungkap data yang dilindungi |
| Transisi tahap ditolak (guard) | Pesan ramah menjelaskan syarat yang belum terpenuhi |
| Upload tidak valid | Pesan jelas (tipe/ukuran), tanpa menyimpan file |
| Error tak terduga | 500 + pesan generik ke pengguna; detail ke log |

## Aturan
- **Pesan ramah ke pengguna, detail teknis hanya ke log** (`docs/15`).
- **Jangan bocorkan stack trace** atau query ke pengguna (produksi `APP_DEBUG=false`).
- Operasi berisiko (transisi, finalisasi, hapus) dibungkus transaksi DB; gagal → rollback utuh.
