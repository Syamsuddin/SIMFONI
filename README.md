# SIMFONI ARSIP

**Sistem Informasi Monitoring Fungsi Kearsipan** — Dinas Perpustakaan dan Kearsipan
Kabupaten Hulu Sungai Selatan (Dispersip HSS).

This is the modern rewrite of SIMFONI: **PHP 8.2, no framework**, single front
controller, PSR-4 autoloading, and a hand-rolled core (Env, Config, Logger,
Router, View, Session, CSRF, Auth). The new code lives under `src/` and renders
through `templates/`, while the old code (`lib/`, `page/`, `inc/`) is kept only
as a visual/behavioural reference. **The original UI is preserved**: the same
navbar shell, banner, dashboard, announcement marquee, footer, message modal and
visual tokens are reproduced exactly — only the assets are tidied (inline
CSS/JS extracted, hardcoded `/simfoni/` paths removed, library versions pinned).

---

## Requirements

- **PHP 8.2+** (the project targets 8.2; do not rely on 8.3+ features)
- **MySQL** with a database named `simfoni` (import `SCHEMA.sql`, then `SEED.sql`)
- No runtime Composer dependencies — the app boots with **zero vendor packages**
  via the bundled PSR-4 autoloader. Composer is only needed for `phpunit`
  (dev/testing).

## Setup

1. Copy the environment file and adjust values for your machine:

   ```bash
   cp .env.example .env
   ```

   Defaults assume a local MAMP-style MySQL on port `8889` (`root`/`root`).
   Edit `DB_HOST`, `DB_PORT`, `DB_NAME`, `DB_USER`, `DB_PASS` as needed.

2. Create and load the database:

   ```bash
   mysql -u root -p -e "CREATE DATABASE IF NOT EXISTS simfoni CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
   mysql -u root -p simfoni < SCHEMA.sql
   mysql -u root -p simfoni < SEED.sql
   ```

3. (Optional) install dev tooling:

   ```bash
   composer install
   ```

4. Run the application using PHP's built-in server, with **`public/` as the
   document root** and `public/index.php` as the **router script** (the trailing
   `public/index.php` is required so every URL — including multi-segment paths
   like `/api/messaging/counts` and `/uploads/profile_photos/...` — is funnelled
   through the front controller; existing static files under `public/` are still
   served directly):

   ```bash
   php -S localhost:8000 -t public public/index.php
   ```

   Or via Composer script: `composer serve`.

5. Open <http://localhost:8000>.

> On a real web server (Apache/nginx) point the document root at `public/` and
> rewrite all non-file requests to `index.php` (the bundled `public/.htaccess`
> already does this for Apache). The dev-server router form above is only needed
> for PHP's built-in server.
>
> The database connection is **resilient at boot**: if MySQL is unavailable the
> application still starts and public pages still render — the failure is logged
> to `storage/logs/` rather than crashing the app.

## Document root

Only `public/` is web-accessible. It contains the single front controller
(`public/index.php`) and static assets (`public/assets/`). Everything else
(`src/`, `config/`, `storage/`, `templates/`, `.env`) lives **outside** the
document root and must never be served directly. The bundled `public/.htaccess`
routes all non-file requests to the front controller and denies direct access to
other `.php` files (for Apache deployments).

## Project structure

```
simfoni/
├── public/                 # Web root (only this is exposed)
│   ├── index.php           # Front controller (§1)
│   ├── .htaccess           # Front-controller rewrite + hardening
│   └── assets/             # css / js / img / vendor (tidied from old UI)
├── src/                    # App\ namespace (PSR-4)
│   ├── Core/               # Kernel, Env, Config, Logger, ErrorHandler,
│   │                       #   Router, Request, Response, View, Session, Csrf
│   ├── Auth/               # Role, UserContext, AuthService, Rbac
│   ├── Middleware/         # Auth / Role / Csrf middleware
│   ├── Repositories/       # Data access (prepared statements only)
│   ├── Services/           # e.g. UploadService
│   ├── Controllers/        # HTTP controllers (per module)
│   └── Support/            # helpers.php (global functions: e(), url(), …)
├── config/                 # app.php, database.php, routes.php, menu.php, rbac.php
├── templates/              # Views: layouts/, partials/, components/, pages/
├── storage/                # logs/, cache/, uploads/ (writable, git-ignored)
├── tests/                  # PHPUnit
├── SCHEMA.sql / SEED.sql   # Database schema and seed data
└── lib/ page/ inc/ img/    # Legacy app — REFERENCE ONLY (not used at runtime)
```

## How a request flows

1. `public/index.php` defines `BASE_PATH`, loads the autoloader
   (`vendor/autoload.php` if present, else `src/Core/autoload.php`), then
   `Kernel::boot(BASE_PATH)->run()`.
2. `Kernel::boot()` loads `.env` (custom `Env`), reads `config/*.php` (`Config`),
   sets the timezone, registers `Logger` + `ErrorHandler`, starts the `Session`,
   wires `Database` (resiliently), `Csrf`, `View`, the repositories and
   `AuthService`, and finally the `Router`.
3. `Router::dispatch()` matches the request, runs the middleware chain
   (CSRF → Auth → Role) and invokes the controller, which returns a `Response`.

## Security notes

- All dynamic output is escaped with `e()` (server) / `escapeHtml()` (client JS).
- Every state-changing route requires a CSRF token (`csrf_field()` / the
  `X-CSRF-Token` header).
- Database access uses prepared statements only; exceptions are logged and a
  generic message is shown to the client — internal details are never leaked.

## Composer scripts

| Script            | Action                                  |
|-------------------|-----------------------------------------|
| `composer serve`  | `php -S localhost:8000 -t public`       |
| `composer lint`   | `php -l` across `src/`, `public/`, `config/` |
| `composer test`   | Run PHPUnit                             |
