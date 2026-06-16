# 10 — Development Environment

Pemilik setup lingkungan. Perintah aktual di `docs/11_COMMANDS.md`.

## Prasyarat
PHP 8.3 (+ ekstensi: pdo_mysql, mbstring, gd, fileinfo, zip), Composer, MySQL 8, Node.js (build aset AdminLTE/Bootstrap), Nginx (produksi).

## Langkah Setup Lokal
1. Clone repo, salin `.env.example` → `.env`.
2. Install dependency (PHP & JS), generate app key.
3. Buat database, isi kredensial di `.env`.
4. Migrasi + seeder (termasuk seeder instrumen ASKI awal).
5. Symlink storage, build aset, jalankan server lokal.

(Perintah konkret tiap langkah: `docs/11_COMMANDS.md`.)

## Variabel `.env` yang Dibutuhkan (nama saja)
`APP_KEY`, `APP_URL`, `DB_CONNECTION`, `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`, `FILESYSTEM_DISK`, `UPLOAD_MAX_MB` (default 5), `SESSION_DRIVER`.
Nilai rahasia tidak ditulis di repo (lihat `docs/21_SECURITY_RULES.md`).
