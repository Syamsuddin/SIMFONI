# 25 — Release Checklist

Diturunkan dari kebijakan perubahan (`docs/22`). Jalankan **berurutan**; tiap langkah punya sinyal lulus.

1. **Tes hijau** — `php artisan test` exit 0 (`docs/11`).
2. **Migrasi tervalidasi** — `php artisan migrate --pretend` ditinjau; tidak ada operasi destruktif tak disengaja.
3. **Backup** — dump DB + arsip `storage/app/private` tersimpan & terverifikasi.
4. **Deploy** — pull rilis, `composer install --no-dev`, `php artisan migrate --force`, `npm run build`, `php artisan storage:link`, clear+cache config.
5. **Smoke test** — login tiap peran, buka dashboard, render satu RHAS PDF, hitung satu nilai unit — semua sukses.
6. **Rollback plan siap** — migrasi punya `down`; snapshot rilis sebelumnya tersedia (`docs/22`).

Penguncian periode (`SELESAI`) dan transisi mundur di produksi tetap menuntut konfirmasi manusia (`docs/22`).
