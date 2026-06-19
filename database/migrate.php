<?php

declare(strict_types=1);

/**
 * SIMFONI — Database Migration Runner (Agent R).
 *
 * CLI-only tool that applies/rolls back SQL & PHP migrations and seeds.
 *
 * Migration files live in database/migrations/NNNN_name.{sql,php}.
 * Seed files     live in database/seeds/NNNN_name.{sql,php}.
 *
 * SQL files use two sections, each on its own introducer line:
 *     -- @UP
 *     ...statements...
 *     -- @DOWN
 *     ...statements...
 *
 * PHP files return ['up' => fn(PDO $pdo), 'down' => fn(PDO $pdo)] (seeds may
 * omit 'down').
 *
 * Applied state is tracked in:
 *   schema_migrations(version VARCHAR(255) PK, batch INT, applied_at DATETIME)
 *   schema_seeds(name VARCHAR(255) PK, applied_at DATETIME)
 *
 * Commands: status | up | down | baseline | seed | fresh | help
 *
 * NOTE: MySQL auto-commits DDL, so a migration that mixes several DDL
 * statements can leave the database partially migrated if one fails midway.
 * The runner reports exactly which statements/versions succeeded.
 */

define('BASE_PATH', dirname(__DIR__));

require BASE_PATH . '/src/Core/autoload.php';

\App\Core\Env::load(BASE_PATH . '/.env');

// ---------------------------------------------------------------------------
// CLI guard — refuse to run over the web.
// ---------------------------------------------------------------------------
if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit(1);
}

// ---------------------------------------------------------------------------
// Output helpers.
// ---------------------------------------------------------------------------

/** Write a line to STDOUT. */
function out(string $msg = ''): void
{
    fwrite(STDOUT, $msg . PHP_EOL);
}

/** Write a line to STDERR. */
function err(string $msg = ''): void
{
    fwrite(STDERR, $msg . PHP_EOL);
}

/** Print a fatal message and exit non-zero. */
function fail(string $msg): never
{
    err('ERROR: ' . $msg);
    exit(1);
}

// ---------------------------------------------------------------------------
// Directories.
// ---------------------------------------------------------------------------
const MIGRATIONS_DIR = BASE_PATH . '/database/migrations';
const SEEDS_DIR      = BASE_PATH . '/database/seeds';

// ---------------------------------------------------------------------------
// PDO connection (creds from env via the global env() helper).
// Never echo the password anywhere.
// ---------------------------------------------------------------------------

/** Build a configured PDO connection from environment values. */
function connect(): PDO
{
    $host    = (string) env('DB_HOST', '127.0.0.1');
    $port    = (int) env('DB_PORT', 8889);
    $name    = (string) env('DB_NAME', 'simfoni');
    $user    = (string) env('DB_USER', 'root');
    $pass    = (string) env('DB_PASS', '');
    $charset = 'utf8mb4';

    $dsn = sprintf('mysql:host=%s;port=%d;dbname=%s;charset=%s', $host, $port, $name, $charset);

    try {
        $pdo = new PDO($dsn, $user, $pass, [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_EMULATE_PREPARES   => false,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]);
    } catch (PDOException $e) {
        // Do NOT leak the password. PDO messages contain only host/db/user.
        fail(sprintf(
            "Tidak dapat terhubung ke database '%s' di %s:%d sebagai '%s'. (%s)",
            $name,
            $host,
            $port,
            $user,
            $e->getCode() ?: 'connection failed'
        ));
    }

    return $pdo;
}

// ---------------------------------------------------------------------------
// Bookkeeping tables.
// ---------------------------------------------------------------------------

/** Create schema_migrations / schema_seeds if they do not exist. */
function ensureBookkeeping(PDO $pdo): void
{
    $pdo->exec(
        'CREATE TABLE IF NOT EXISTS schema_migrations ('
        . ' version VARCHAR(255) NOT NULL PRIMARY KEY,'
        . ' batch INT NOT NULL,'
        . ' applied_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP'
        . ') ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci'
    );

    $pdo->exec(
        'CREATE TABLE IF NOT EXISTS schema_seeds ('
        . ' name VARCHAR(255) NOT NULL PRIMARY KEY,'
        . ' applied_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP'
        . ') ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci'
    );
}

// ---------------------------------------------------------------------------
// File discovery.
// ---------------------------------------------------------------------------

/**
 * Return the version (numeric prefix + name) of a migration/seed file.
 * e.g. "0002_referential_integrity.sql" => "0002_referential_integrity".
 */
function versionOf(string $filename): string
{
    return preg_replace('/\.(sql|php)$/i', '', $filename) ?? $filename;
}

/**
 * Scan a directory for migration/seed files, sorted ascending by filename.
 *
 * @return array<int,array{path:string,file:string,version:string,ext:string}>
 */
function discover(string $dir): array
{
    if (!is_dir($dir)) {
        return [];
    }

    $files = [];
    foreach (scandir($dir) ?: [] as $entry) {
        if ($entry === '.' || $entry === '..') {
            continue;
        }
        if (!preg_match('/^\d+_.+\.(sql|php)$/i', $entry, $m)) {
            continue;
        }
        $files[] = [
            'path'    => $dir . '/' . $entry,
            'file'    => $entry,
            'version' => versionOf($entry),
            'ext'     => strtolower($m[1]),
        ];
    }

    usort($files, static fn (array $a, array $b): int => strcmp($a['file'], $b['file']));

    return $files;
}

/** @return array<string,int> map of applied migration version => batch */
function appliedMigrations(PDO $pdo): array
{
    $rows = $pdo->query('SELECT version, batch FROM schema_migrations')->fetchAll();
    $map  = [];
    foreach ($rows as $row) {
        $map[(string) $row['version']] = (int) $row['batch'];
    }

    return $map;
}

/** @return array<int,string> list of applied seed names */
function appliedSeeds(PDO $pdo): array
{
    $rows = $pdo->query('SELECT name FROM schema_seeds')->fetchAll();

    return array_map(static fn (array $r): string => (string) $r['name'], $rows);
}

// ---------------------------------------------------------------------------
// SQL statement splitter — a small state machine.
//
// Respects: single quotes, double quotes, backtick identifiers, '-- ' line
// comments, '#' line comments, and '/* ... */' block comments. Splits the
// remaining stream on ';' at statement level. Does NOT use naive explode(';').
// ---------------------------------------------------------------------------

/**
 * Split a SQL string into individual statements.
 *
 * @return array<int,string> non-empty trimmed statements (without trailing ';')
 */
function splitSql(string $sql): array
{
    $statements = [];
    $buffer     = '';
    $len        = strlen($sql);

    // State flags.
    $inSingle = false;   // '...'
    $inDouble = false;   // "..."
    $inTick   = false;   // `...`
    $inLine   = false;   // -- ... or # ...  (until newline)
    $inBlock  = false;   // /* ... */

    for ($i = 0; $i < $len; $i++) {
        $ch   = $sql[$i];
        $next = $i + 1 < $len ? $sql[$i + 1] : '';

        // --- Inside a line comment: consume until newline (comment dropped). ---
        if ($inLine) {
            if ($ch === "\n") {
                $inLine = false;
                $buffer .= $ch; // preserve newline so following SQL stays separated
            }
            continue;
        }

        // --- Inside a block comment: consume until '*/' (comment dropped). ---
        if ($inBlock) {
            if ($ch === '*' && $next === '/') {
                $inBlock = false;
                $i++; // skip '/'
            }
            continue;
        }

        // --- Inside a single-quoted string. ---
        if ($inSingle) {
            $buffer .= $ch;
            if ($ch === '\\') {
                // Escaped char inside string: copy the next char verbatim.
                if ($next !== '') {
                    $buffer .= $next;
                    $i++;
                }
                continue;
            }
            if ($ch === "'") {
                // Doubled '' is an escaped quote, stay inside the string.
                if ($next === "'") {
                    $buffer .= $next;
                    $i++;
                    continue;
                }
                $inSingle = false;
            }
            continue;
        }

        // --- Inside a double-quoted string. ---
        if ($inDouble) {
            $buffer .= $ch;
            if ($ch === '\\') {
                if ($next !== '') {
                    $buffer .= $next;
                    $i++;
                }
                continue;
            }
            if ($ch === '"') {
                if ($next === '"') {
                    $buffer .= $next;
                    $i++;
                    continue;
                }
                $inDouble = false;
            }
            continue;
        }

        // --- Inside a backtick-quoted identifier. ---
        if ($inTick) {
            $buffer .= $ch;
            if ($ch === '`') {
                if ($next === '`') {
                    $buffer .= $next;
                    $i++;
                    continue;
                }
                $inTick = false;
            }
            continue;
        }

        // --- Default (statement) context: look for comment/string starts. ---

        // Line comment "-- " (requires a following space/tab/newline/EOL per SQL).
        if ($ch === '-' && $next === '-') {
            $after = $i + 2 < $len ? $sql[$i + 2] : "\n";
            if ($after === ' ' || $after === "\t" || $after === "\n" || $after === "\r") {
                $inLine = true;
                $i++; // skip second '-'
                continue;
            }
        }

        // Line comment "#".
        if ($ch === '#') {
            $inLine = true;
            continue;
        }

        // Block comment "/*".
        if ($ch === '/' && $next === '*') {
            $inBlock = true;
            $i++; // skip '*'
            continue;
        }

        // String / identifier openers.
        if ($ch === "'") {
            $inSingle = true;
            $buffer  .= $ch;
            continue;
        }
        if ($ch === '"') {
            $inDouble = true;
            $buffer  .= $ch;
            continue;
        }
        if ($ch === '`') {
            $inTick  = true;
            $buffer .= $ch;
            continue;
        }

        // Statement terminator at top level.
        if ($ch === ';') {
            $stmt = trim($buffer);
            if ($stmt !== '') {
                $statements[] = $stmt;
            }
            $buffer = '';
            continue;
        }

        $buffer .= $ch;
    }

    // Trailing statement without a closing ';'.
    $stmt = trim($buffer);
    if ($stmt !== '') {
        $statements[] = $stmt;
    }

    return $statements;
}

/**
 * Extract the @UP or @DOWN section from a SQL migration file body.
 *
 * Sections are introduced by their own line: "-- @UP" / "-- @DOWN".
 */
function extractSection(string $body, string $section): string
{
    // Normalise line endings.
    $body  = str_replace(["\r\n", "\r"], "\n", $body);
    $lines = explode("\n", $body);

    $current = null;
    $up      = [];
    $down    = [];

    foreach ($lines as $line) {
        $trimmed = trim($line);
        $bare    = strtoupper(ltrim($trimmed, '- '));

        if ($bare === '@UP') {
            $current = 'UP';
            continue;
        }
        if ($bare === '@DOWN') {
            $current = 'DOWN';
            continue;
        }

        if ($current === 'UP') {
            $up[] = $line;
        } elseif ($current === 'DOWN') {
            $down[] = $line;
        }
    }

    return $section === 'UP' ? implode("\n", $up) : implode("\n", $down);
}

/**
 * Load a PHP migration/seed file and return its ['up'=>..,'down'=>..] callbacks.
 *
 * @return array{up?:callable,down?:callable}
 */
function loadPhp(string $path): array
{
    $def = require $path;
    if (!is_array($def)) {
        fail(sprintf("File PHP '%s' harus mengembalikan array ['up'=>..,'down'=>..].", basename($path)));
    }

    return $def;
}

// ---------------------------------------------------------------------------
// Statement execution with friendly partial-failure reporting.
// ---------------------------------------------------------------------------

/**
 * Run a list of SQL statements in order. On failure, report which succeeded.
 *
 * @param array<int,string> $statements
 */
function runStatements(PDO $pdo, array $statements, string $label): void
{
    $done = 0;
    foreach ($statements as $idx => $stmt) {
        try {
            $pdo->exec($stmt);
            $done++;
        } catch (PDOException $e) {
            $preview = preg_replace('/\s+/', ' ', substr($stmt, 0, 120));
            err('');
            err(sprintf("GAGAL pada %s — statement #%d.", $label, $idx + 1));
            err(sprintf('  Statement : %s%s', $preview, strlen($stmt) > 120 ? ' ...' : ''));
            err(sprintf('  DB error  : %s', $e->getMessage()));
            if ($done > 0) {
                err(sprintf(
                    '  CATATAN   : %d statement sudah berhasil dijalankan SEBELUM kegagalan ini.',
                    $done
                ));
                err('              MySQL meng-autocommit DDL, jadi database mungkin dalam keadaan migrasi sebagian.');
            }
            throw $e;
        }
    }
}

// ---------------------------------------------------------------------------
// Commands.
// ---------------------------------------------------------------------------

/** status: list applied vs pending migrations AND seeds. */
function cmdStatus(PDO $pdo): int
{
    ensureBookkeeping($pdo);

    $migrations = discover(MIGRATIONS_DIR);
    $applied    = appliedMigrations($pdo);

    out('== MIGRATIONS ==');
    if ($migrations === []) {
        out('  (tidak ada file migrasi di database/migrations)');
    } else {
        out(sprintf('  %-9s %-7s %s', 'STATUS', 'BATCH', 'VERSION'));
        out('  ' . str_repeat('-', 60));
        foreach ($migrations as $mig) {
            $isApplied = array_key_exists($mig['version'], $applied);
            out(sprintf(
                '  %-9s %-7s %s',
                $isApplied ? 'applied' : 'pending',
                $isApplied ? (string) $applied[$mig['version']] : '-',
                $mig['version']
            ));
        }
    }

    // Orphan rows: recorded as applied but file missing.
    $knownVersions = array_map(static fn (array $m): string => $m['version'], $migrations);
    foreach ($applied as $version => $batch) {
        if (!in_array($version, $knownVersions, true)) {
            out(sprintf('  %-9s %-7s %s', 'MISSING', (string) $batch, $version . '  (file tidak ditemukan)'));
        }
    }

    $pendingCount = count(array_filter(
        $migrations,
        static fn (array $m): bool => !array_key_exists($m['version'], $applied)
    ));
    out(sprintf('  Total: %d migrasi, %d pending.', count($migrations), $pendingCount));

    out('');
    out('== SEEDS ==');
    $seeds        = discover(SEEDS_DIR);
    $appliedSeeds = appliedSeeds($pdo);
    if ($seeds === []) {
        out('  (tidak ada file seed di database/seeds)');
    } else {
        out(sprintf('  %-9s %s', 'STATUS', 'NAME'));
        out('  ' . str_repeat('-', 60));
        foreach ($seeds as $seed) {
            $isApplied = in_array($seed['version'], $appliedSeeds, true);
            out(sprintf('  %-9s %s', $isApplied ? 'applied' : 'pending', $seed['version']));
        }
    }
    $pendingSeeds = count(array_filter(
        $seeds,
        static fn (array $s): bool => !in_array($s['version'], $appliedSeeds, true)
    ));
    out(sprintf('  Total: %d seed, %d pending.', count($seeds), $pendingSeeds));

    return 0;
}

/** up: apply all pending migrations under a NEW batch number. */
function cmdUp(PDO $pdo): int
{
    ensureBookkeeping($pdo);

    $migrations = discover(MIGRATIONS_DIR);
    $applied    = appliedMigrations($pdo);

    $pending = array_values(array_filter(
        $migrations,
        static fn (array $m): bool => !array_key_exists($m['version'], $applied)
    ));

    if ($pending === []) {
        out('Tidak ada migrasi pending. Database sudah mutakhir.');

        return 0;
    }

    $maxBatch = $applied === [] ? 0 : max($applied);
    $batch    = $maxBatch + 1;

    out(sprintf('Menerapkan %d migrasi (batch %d)...', count($pending), $batch));

    $record = $pdo->prepare(
        'INSERT INTO schema_migrations (version, batch, applied_at) VALUES (?, ?, NOW())'
    );

    $appliedNow = [];
    foreach ($pending as $mig) {
        try {
            if ($mig['ext'] === 'sql') {
                $body  = (string) file_get_contents($mig['path']);
                $upSql = extractSection($body, 'UP');
                $stmts = splitSql($upSql);
                if ($stmts === []) {
                    err(sprintf("Peringatan: %s tidak punya statement @UP.", $mig['version']));
                }
                runStatements($pdo, $stmts, $mig['version'] . ' (@UP)');
            } else {
                $def = loadPhp($mig['path']);
                if (!isset($def['up']) || !is_callable($def['up'])) {
                    fail(sprintf("Migrasi PHP '%s' tidak punya callback 'up'.", $mig['version']));
                }
                ($def['up'])($pdo);
            }

            $record->execute([$mig['version'], $batch]);
            $appliedNow[] = $mig['version'];
            out('  [OK] ' . $mig['version']);
        } catch (Throwable $e) {
            err('');
            err('Migrasi DIHENTIKAN karena kegagalan.');
            if ($appliedNow !== []) {
                err('Migrasi yang BERHASIL diterapkan pada batch ini:');
                foreach ($appliedNow as $v) {
                    err('  - ' . $v);
                }
            }
            err(sprintf('Migrasi yang GAGAL: %s', $mig['version']));

            return 1;
        }
    }

    out(sprintf('Selesai. %d migrasi diterapkan pada batch %d.', count($appliedNow), $batch));

    return 0;
}

/** down: roll back the most-recent batch in reverse version order. */
function cmdDown(PDO $pdo): int
{
    ensureBookkeeping($pdo);

    $applied = appliedMigrations($pdo);
    if ($applied === []) {
        out('Tidak ada migrasi yang tercatat. Tidak ada yang dirollback.');

        return 0;
    }

    $lastBatch = max($applied);
    if ($lastBatch <= 0) {
        out('Batch terakhir adalah baseline (batch 0). Tidak dirollback otomatis.');

        return 0;
    }

    // Versions in the most-recent batch, reverse order.
    $versions = array_keys(array_filter($applied, static fn (int $b): bool => $b === $lastBatch));
    rsort($versions, SORT_STRING);

    $migrations = discover(MIGRATIONS_DIR);
    $byVersion  = [];
    foreach ($migrations as $mig) {
        $byVersion[$mig['version']] = $mig;
    }

    out(sprintf('Merollback batch %d (%d migrasi)...', $lastBatch, count($versions)));

    $remove = $pdo->prepare('DELETE FROM schema_migrations WHERE version = ?');

    $rolledBack = [];
    foreach ($versions as $version) {
        if (!isset($byVersion[$version])) {
            err(sprintf(
                "Peringatan: file untuk '%s' tidak ditemukan; menghapus catatan saja.",
                $version
            ));
            $remove->execute([$version]);
            $rolledBack[] = $version;
            out('  [DEL] ' . $version . ' (record dihapus, file hilang)');
            continue;
        }

        $mig = $byVersion[$version];

        try {
            if ($mig['ext'] === 'sql') {
                $body    = (string) file_get_contents($mig['path']);
                $downSql = extractSection($body, 'DOWN');
                $stmts   = splitSql($downSql);
                if ($stmts === []) {
                    err(sprintf("Peringatan: %s tidak punya statement @DOWN.", $version));
                }
                runStatements($pdo, $stmts, $version . ' (@DOWN)');
            } else {
                $def = loadPhp($mig['path']);
                if (isset($def['down']) && is_callable($def['down'])) {
                    ($def['down'])($pdo);
                } else {
                    err(sprintf("Peringatan: migrasi PHP '%s' tidak punya callback 'down'.", $version));
                }
            }

            $remove->execute([$version]);
            $rolledBack[] = $version;
            out('  [OK] ' . $version);
        } catch (Throwable $e) {
            err('');
            err('Rollback DIHENTIKAN karena kegagalan.');
            if ($rolledBack !== []) {
                err('Migrasi yang BERHASIL dirollback:');
                foreach ($rolledBack as $v) {
                    err('  - ' . $v);
                }
            }
            err(sprintf('Migrasi yang GAGAL dirollback: %s', $version));

            return 1;
        }
    }

    out(sprintf('Selesai. %d migrasi dirollback dari batch %d.', count($rolledBack), $lastBatch));

    return 0;
}

/**
 * baseline: mark '0001_baseline_schema' as applied (batch 0) WITHOUT running it.
 */
function cmdBaseline(PDO $pdo): int
{
    ensureBookkeeping($pdo);

    $version = '0001_baseline_schema';

    $stmt = $pdo->prepare('SELECT 1 FROM schema_migrations WHERE version = ?');
    $stmt->execute([$version]);
    if ($stmt->fetchColumn() !== false) {
        fail(sprintf("Baseline ditolak: '%s' sudah tercatat di schema_migrations.", $version));
    }

    $insert = $pdo->prepare(
        'INSERT INTO schema_migrations (version, batch, applied_at) VALUES (?, 0, NOW())'
    );
    $insert->execute([$version]);

    out(sprintf("Baseline ditandai: '%s' tercatat sebagai applied (batch 0) tanpa dieksekusi.", $version));
    out('Gunakan ini untuk database lama yang skemanya sudah ada.');

    return 0;
}

/** seed: apply pending seeds in ascending order (idempotent), record them. */
function cmdSeed(PDO $pdo): int
{
    ensureBookkeeping($pdo);

    $seeds        = discover(SEEDS_DIR);
    $appliedSeeds = appliedSeeds($pdo);

    $pending = array_values(array_filter(
        $seeds,
        static fn (array $s): bool => !in_array($s['version'], $appliedSeeds, true)
    ));

    if ($pending === []) {
        out('Tidak ada seed pending.');

        return 0;
    }

    out(sprintf('Menjalankan %d seed...', count($pending)));

    $record = $pdo->prepare(
        'INSERT INTO schema_seeds (name, applied_at) VALUES (?, NOW())'
    );

    $appliedNow = [];
    foreach ($pending as $seed) {
        try {
            if ($seed['ext'] === 'sql') {
                $body = (string) file_get_contents($seed['path']);
                // Seeds may use @UP or be a plain SQL body. Prefer @UP if present.
                $upSql = extractSection($body, 'UP');
                if (trim($upSql) === '') {
                    $upSql = $body;
                }
                $stmts = splitSql($upSql);
                runStatements($pdo, $stmts, $seed['version'] . ' (seed)');
            } else {
                $def = loadPhp($seed['path']);
                if (!isset($def['up']) || !is_callable($def['up'])) {
                    fail(sprintf("Seed PHP '%s' tidak punya callback 'up'.", $seed['version']));
                }
                ($def['up'])($pdo);
            }

            $record->execute([$seed['version']]);
            $appliedNow[] = $seed['version'];
            out('  [OK] ' . $seed['version']);
        } catch (Throwable $e) {
            err('');
            err('Seeding DIHENTIKAN karena kegagalan.');
            if ($appliedNow !== []) {
                err('Seed yang BERHASIL dijalankan:');
                foreach ($appliedNow as $v) {
                    err('  - ' . $v);
                }
            }
            err(sprintf('Seed yang GAGAL: %s', $seed['version']));

            return 1;
        }
    }

    out(sprintf('Selesai. %d seed dijalankan.', count($appliedNow)));

    return 0;
}

/**
 * fresh: DROP all tables/views in the current DB, drop bookkeeping, then up+seed.
 *
 * Refused unless APP_ENV=development OR --force is present.
 *
 * @param array<int,string> $argv
 */
function cmdFresh(PDO $pdo, array $argv): int
{
    $force  = in_array('--force', $argv, true);
    $isDev  = strtolower((string) env('APP_ENV', 'production')) === 'development';

    if (!$isDev && !$force) {
        fail(
            "Perintah 'fresh' ditolak. Ini akan MENGHAPUS seluruh tabel di database. "
            . "Jalankan hanya saat APP_ENV=development, atau tambahkan flag --force secara sadar."
        );
    }

    $dbName = (string) env('DB_NAME', 'simfoni');
    out(sprintf("PERINGATAN: mengosongkan SELURUH objek di database '%s'...", $dbName));

    // Discover base tables and views in the current schema.
    $tablesStmt = $pdo->query(
        "SELECT table_name, table_type FROM information_schema.tables WHERE table_schema = DATABASE()"
    );
    $rows = $tablesStmt->fetchAll();

    $baseTables = [];
    $views      = [];
    foreach ($rows as $row) {
        // information_schema column names can be upper or lower case depending on platform.
        $tname = (string) ($row['table_name'] ?? $row['TABLE_NAME'] ?? '');
        $ttype = (string) ($row['table_type'] ?? $row['TABLE_TYPE'] ?? '');
        if ($tname === '') {
            continue;
        }
        if (strtoupper($ttype) === 'VIEW') {
            $views[] = $tname;
        } else {
            $baseTables[] = $tname;
        }
    }

    $pdo->exec('SET FOREIGN_KEY_CHECKS=0');
    try {
        foreach ($views as $view) {
            $pdo->exec('DROP VIEW IF EXISTS `' . str_replace('`', '``', $view) . '`');
        }
        foreach ($baseTables as $table) {
            $pdo->exec('DROP TABLE IF EXISTS `' . str_replace('`', '``', $table) . '`');
        }
    } finally {
        $pdo->exec('SET FOREIGN_KEY_CHECKS=1');
    }

    // Explicitly drop bookkeeping (already covered above, but be defensive in
    // case they live in a different state).
    $pdo->exec('DROP TABLE IF EXISTS schema_migrations');
    $pdo->exec('DROP TABLE IF EXISTS schema_seeds');

    out(sprintf('Dihapus: %d tabel, %d view.', count($baseTables), count($views)));
    out('');

    $rc = cmdUp($pdo);
    if ($rc !== 0) {
        return $rc;
    }
    out('');

    return cmdSeed($pdo);
}

/** help / no-arg usage text. */
function cmdHelp(): int
{
    $script = 'php database/migrate.php';
    out('SIMFONI — Database Migration Runner');
    out('');
    out('Penggunaan:');
    out("  {$script} <perintah> [opsi]");
    out('');
    out('Perintah:');
    out('  status     Tampilkan migrasi & seed yang sudah/belum diterapkan.');
    out('  up         Terapkan semua migrasi pending (batch baru).');
    out('  down       Rollback migrasi pada batch terakhir (urutan terbalik).');
    out("  baseline   Tandai '0001_baseline_schema' sebagai applied TANPA mengeksekusi");
    out('             (untuk database lama yang skemanya sudah ada).');
    out('  seed       Jalankan seed pending (idempotent).');
    out('  fresh      DROP semua tabel/view lalu jalankan up + seed.');
    out('             Ditolak kecuali APP_ENV=development atau ada flag --force.');
    out('  help       Tampilkan bantuan ini.');
    out('');
    out('Contoh:');
    out("  {$script} status");
    out("  {$script} up");
    out("  {$script} fresh --force");

    return 0;
}

// ---------------------------------------------------------------------------
// Dispatch.
// ---------------------------------------------------------------------------

$argv    = $_SERVER['argv'] ?? [];
$command = $argv[1] ?? 'help';

$exitCode = 0;

switch ($command) {
    case 'status':
        $exitCode = cmdStatus(connect());
        break;
    case 'up':
    case 'migrate':
        $exitCode = cmdUp(connect());
        break;
    case 'down':
    case 'rollback':
        $exitCode = cmdDown(connect());
        break;
    case 'baseline':
        $exitCode = cmdBaseline(connect());
        break;
    case 'seed':
        $exitCode = cmdSeed(connect());
        break;
    case 'fresh':
        $exitCode = cmdFresh(connect(), $argv);
        break;
    case 'help':
    case '--help':
    case '-h':
    case '':
        $exitCode = cmdHelp();
        break;
    default:
        err(sprintf("Perintah tidak dikenal: '%s'", $command));
        err('');
        cmdHelp();
        $exitCode = 1;
        break;
}

exit($exitCode);
