# 11 — Commands

Pemilik perintah. Dokumen lain MERUJUK ke sini.

| Tujuan | Perintah |
|---|---|
| Install PHP deps | `composer install` |
| Install JS deps | `npm install` |
| App key | `php artisan key:generate` |
| Migrasi | `php artisan migrate` |
| Migrasi + seed | `php artisan migrate --seed` |
| Migrasi dry-run (cek) | `php artisan migrate --pretend` |
| Rollback migrasi | `php artisan migrate:rollback` |
| Seeder instrumen ASKI | `php artisan db:seed --class=InstrumenAskiSeeder` |
| Symlink storage | `php artisan storage:link` |
| Build aset (dev) | `npm run dev` |
| Build aset (prod) | `npm run build` |
| Jalankan lokal | `php artisan serve` |
| Semua tes | `php artisan test` |
| Tes unit scoring | `php artisan test --filter=ScoringServiceTest` |
| Lint/format | `./vendor/bin/pint` |

> Perintah destruktif (`migrate:fresh`, `migrate:rollback` di data nyata) tunduk pada `docs/22_CHANGE_POLICY.md`.
