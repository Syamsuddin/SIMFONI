<?php

declare(strict_types=1);

namespace App\Core;

use PDO;
use PDOStatement;
use RuntimeException;
use Throwable;

/**
 * Resilient PDO wrapper.
 *
 * CRITICAL: the constructor NEVER throws. If the connection fails it records
 * the failure (pdo=null, connected=false, lastError) so the application can
 * still boot and render error pages. Callers guard with isConnected(); the
 * query methods throw a RuntimeException with a GENERIC message if used while
 * disconnected. Query exceptions are never swallowed silently — they bubble
 * up to the ErrorHandler/Logger.
 */
final class Database
{
    private ?PDO $pdo = null;
    private bool $connected = false;
    private ?string $lastError = null;

    /**
     * @param array{host?:string,port?:int|string,name?:string,user?:string,pass?:string,charset?:string} $config
     */
    public function __construct(array $config)
    {
        $host = (string) ($config['host'] ?? '127.0.0.1');
        $port = (int) ($config['port'] ?? 3306);
        $name = (string) ($config['name'] ?? '');
        $user = (string) ($config['user'] ?? '');
        $pass = (string) ($config['pass'] ?? '');
        $charset = (string) ($config['charset'] ?? 'utf8mb4');

        $dsn = sprintf(
            'mysql:host=%s;port=%d;dbname=%s;charset=%s',
            $host,
            $port,
            $name,
            $charset
        );

        try {
            $this->pdo = new PDO($dsn, $user, $pass, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_EMULATE_PREPARES => false,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_STRINGIFY_FETCHES => false,
            ]);
            $this->connected = true;
        } catch (Throwable $e) {
            // Do NOT throw from the constructor. Record the failure so the app
            // can boot and callers can degrade gracefully via isConnected().
            $this->pdo = null;
            $this->connected = false;
            $this->lastError = $e->getMessage();
        }
    }

    public function isConnected(): bool
    {
        return $this->connected && $this->pdo instanceof PDO;
    }

    public function lastError(): ?string
    {
        return $this->lastError;
    }

    /**
     * Expose the underlying PDO for advanced repository needs.
     * Returns null when disconnected.
     */
    public function pdo(): ?PDO
    {
        return $this->pdo;
    }

    /**
     * Fetch all matching rows.
     *
     * @param array<int|string,mixed> $params
     * @return array<int,array<string,mixed>>
     */
    public function select(string $sql, array $params = []): array
    {
        $stmt = $this->run($sql, $params);
        $rows = $stmt->fetchAll();

        return is_array($rows) ? $rows : [];
    }

    /**
     * Fetch a single row or null.
     *
     * @param array<int|string,mixed> $params
     * @return array<string,mixed>|null
     */
    public function selectOne(string $sql, array $params = []): ?array
    {
        $stmt = $this->run($sql, $params);
        $row = $stmt->fetch();

        return is_array($row) ? $row : null;
    }

    /**
     * Run a non-select statement; returns affected row count.
     *
     * @param array<int|string,mixed> $params
     */
    public function execute(string $sql, array $params = []): int
    {
        return $this->run($sql, $params)->rowCount();
    }

    /**
     * Run an INSERT and return the last insert id.
     *
     * @param array<int|string,mixed> $params
     */
    public function insert(string $sql, array $params = []): int
    {
        $this->run($sql, $params);

        return (int) $this->requirePdo()->lastInsertId();
    }

    /**
     * Execute a callback within a transaction. The callback receives this
     * Database instance. Rolls back on any throwable and re-throws.
     *
     * @template T
     * @param callable(self):T $callback
     * @return T
     */
    public function transaction(callable $callback): mixed
    {
        $pdo = $this->requirePdo();
        $pdo->beginTransaction();
        try {
            $result = $callback($this);
            $pdo->commit();

            return $result;
        } catch (Throwable $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            throw $e;
        }
    }

    /**
     * Prepare + execute. Query exceptions bubble up (never swallowed).
     *
     * @param array<int|string,mixed> $params
     */
    private function run(string $sql, array $params): PDOStatement
    {
        $pdo = $this->requirePdo();
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params === [] ? null : $params);

        return $stmt;
    }

    private function requirePdo(): PDO
    {
        if (!$this->isConnected() || !$this->pdo instanceof PDO) {
            // Generic message — never leaks connection details to callers.
            throw new RuntimeException('Layanan basis data sedang tidak tersedia.');
        }

        return $this->pdo;
    }
}
