<?php

declare(strict_types=1);

namespace App\Core;

use App\Auth\AuthService;
use App\Repositories\ActivityLogRepository;
use App\Repositories\AssignmentRepository;
use App\Repositories\LoginAttemptRepository;
use App\Repositories\LoginLogRepository;
use App\Repositories\TahunRepository;
use App\Repositories\UserRepository;
use Throwable;

/**
 * Application kernel — boots the framework, wires every core service, and
 * exposes a static facade used by the global helper functions.
 *
 * Boot is DB-resilient: a database connection failure is logged but never
 * fatals the application, so public pages keep rendering. Repositories and
 * AuthService that depend on the database are wired regardless; they only
 * touch the connection lazily when a request actually needs it.
 */
final class Kernel
{
    private static ?Kernel $instance = null;

    public readonly Router $router;

    /**
     * @param array<int, array<string, mixed>> $routes Raw route definitions
     *        (config/routes.php). The Router is built here so it can hold a
     *        reference to this fully-constructed kernel (the two are mutually
     *        dependent and Router only uses the kernel at dispatch time).
     */
    private function __construct(
        public readonly Config $config,
        public readonly Database $db,
        public readonly Session $session,
        public readonly Csrf $csrf,
        public readonly View $view,
        public readonly Logger $logger,
        public readonly AuthService $auth,
        array $routes = [],
    ) {
        $this->router = new Router($routes, $this);
    }

    public static function boot(string $basePath): self
    {
        $basePath = rtrim($basePath, '/');

        // 1. Environment.
        Env::load($basePath . '/.env');

        // 2. Configuration (config/*.php).
        $config = new Config($basePath . '/config');

        // 3. Timezone (WITA by default).
        $timezone = (string) $config->get('app.timezone', 'Asia/Makassar');
        if ($timezone !== '') {
            date_default_timezone_set($timezone);
        }

        // 4. Logger + global error handling.
        $logger = new Logger($basePath . '/storage/logs');
        $debug  = (bool) $config->get('app.debug', false);
        ErrorHandler::register($logger, $debug);

        // 5. Session (cookie params + idle timeout enforcement).
        $session = new Session();
        $session->start((array) $config->get('app.session', []));

        // 6. CSRF.
        $csrf = new Csrf($session);

        // 7. View (templates/).
        $view = new View($basePath . '/templates');

        // 8. Database — RESILIENT: never fatal the app on connect failure.
        $db = self::makeDatabase($config, $logger);

        // 9. Repositories (all __construct(Database $db)) — wired even if the
        //    DB is unhealthy; they only hit the connection on demand.
        $users       = new UserRepository($db);
        $assignments = new AssignmentRepository($db);
        $tahun       = new TahunRepository($db);
        $attempts    = new LoginAttemptRepository($db);
        $loginLogs   = new LoginLogRepository($db);
        $activity    = new ActivityLogRepository($db);

        // 10. Auth service (§5 signature, verbatim).
        $auth = new AuthService(
            $db,
            $session,
            $logger,
            (array) $config->all(),
            $users,
            $assignments,
            $tahun,
            $attempts,
            $loginLogs,
            $activity,
        );

        // 11. Routes (from config/routes.php). The constructor builds the
        //      Router against the new kernel instance.
        $routes = self::loadRoutes($basePath, $logger);

        $kernel = new self($config, $db, $session, $csrf, $view, $logger, $auth, $routes);
        self::$instance = $kernel;

        return $kernel;
    }

    /**
     * Construct the Database resiliently.
     *
     * A database-connection failure must NEVER fatal the application — public
     * pages have to keep rendering. The Database object is expected to connect
     * lazily / degrade gracefully (constructor does not throw on a bad
     * connection); this wrapper additionally guards against ANY throwable so
     * that even an unexpected error during construction is logged and turned
     * into a degraded-but-usable Database rather than a fatal boot.
     */
    private static function makeDatabase(Config $config, Logger $logger): Database
    {
        $dbConfig = (array) $config->get('database', []);

        try {
            $db = new Database($dbConfig);
        } catch (Throwable $e) {
            // Defensive: the contract says the constructor should not throw,
            // but if it ever does we log and degrade instead of crashing.
            $logger->error('Konstruksi Database gagal saat boot; melanjutkan dalam mode degradasi.', [
                'exception' => $e::class,
                'message'   => $e->getMessage(),
            ]);

            // Re-attempt without the database name so the object at least
            // exists; if that also fails, swallow and return an object built
            // from an empty config (the app keeps booting for public pages).
            try {
                $db = new Database(['host' => $dbConfig['host'] ?? '127.0.0.1']);
            } catch (Throwable $inner) {
                $logger->error('Database tetap gagal diinisialisasi (degraded).', [
                    'message' => $inner->getMessage(),
                ]);
                $db = new Database([]);
            }
        }

        // Surface degraded connectivity without crashing the request.
        if (method_exists($db, 'isConnected') && !$db->isConnected()) {
            $logger->warning('Aplikasi boot tanpa koneksi database (mode publik / degradasi).', [
                'error' => method_exists($db, 'lastError') ? $db->lastError() : null,
            ]);
        }

        return $db;
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private static function loadRoutes(string $basePath, Logger $logger): array
    {
        $file = $basePath . '/config/routes.php';
        if (!is_file($file)) {
            $logger->warning('config/routes.php tidak ditemukan; tidak ada rute terdaftar.');
            return [];
        }

        $routes = require $file;
        return is_array($routes) ? $routes : [];
    }

    public function handle(Request $request): Response
    {
        try {
            return $this->router->dispatch($request);
        } catch (Throwable $e) {
            $this->logger->error('Kesalahan saat dispatch request.', [
                'exception' => $e::class,
                'message'   => $e->getMessage(),
                'uri'       => $request->uri(),
            ]);

            $debug = (bool) $this->config->get('app.debug', false);

            if ($request->isAjax()) {
                $payload = ['success' => false, 'error' => 'Terjadi kesalahan sistem.'];
                if ($debug) {
                    $payload['debug'] = $e->getMessage();
                }
                return Response::json($payload, 500);
            }

            $body = $this->renderErrorSafe('errors/500', $debug, $e);
            return Response::html($body, 500);
        }
    }

    public function run(): void
    {
        $this->handle(Request::capture())->send();
    }

    /**
     * Render an error template, falling back to plain text if the view layer
     * itself fails (so error handling never recurses into a fatal).
     */
    private function renderErrorSafe(string $template, bool $debug, Throwable $e): string
    {
        try {
            return $this->view->render($template, [], 'layouts/app');
        } catch (Throwable) {
            if ($debug) {
                return '<h1>500</h1><pre>'
                    . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8')
                    . '</pre>';
            }
            return '<!doctype html><meta charset="utf-8"><title>500</title>'
                . '<p>Terjadi kesalahan sistem.</p>';
        }
    }

    // ---- Static facade (used by global helpers) --------------------------

    public static function getInstance(): self
    {
        if (self::$instance === null) {
            throw new \RuntimeException('Kernel belum di-boot.');
        }

        return self::$instance;
    }

    public static function hasInstance(): bool
    {
        return self::$instance !== null;
    }

    public static function config(): Config
    {
        return self::getInstance()->config;
    }

    public static function db(): Database
    {
        return self::getInstance()->db;
    }

    public static function session(): Session
    {
        return self::getInstance()->session;
    }

    public static function csrf(): Csrf
    {
        return self::getInstance()->csrf;
    }

    public static function view(): View
    {
        return self::getInstance()->view;
    }

    public static function logger(): Logger
    {
        return self::getInstance()->logger;
    }

    public static function auth(): AuthService
    {
        return self::getInstance()->auth;
    }
}
