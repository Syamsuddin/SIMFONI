<?php

declare(strict_types=1);

namespace App\Core;

/**
 * Thin wrapper over PHP native sessions with idle-timeout enforcement,
 * flash data, and old-input support for validation redisplay.
 */
final class Session
{
    private const FLASH_KEY = '_flash';
    private const FLASH_NEW_KEY = '_flash_new';
    private const OLD_INPUT_KEY = '_old_input';
    private const LAST_ACTIVITY_KEY = '_last_activity';

    private bool $started = false;

    /**
     * @param array{lifetime?:int,secure?:bool,samesite?:string,name?:string} $cfg
     */
    public function start(array $cfg): void
    {
        if ($this->started || session_status() === PHP_SESSION_ACTIVE) {
            $this->started = true;
            $this->rotateFlash();

            return;
        }

        $lifetime = (int) ($cfg['lifetime'] ?? 3600);
        $secure = (bool) ($cfg['secure'] ?? false);
        $samesite = (string) ($cfg['samesite'] ?? 'Lax');
        $name = (string) ($cfg['name'] ?? 'simfoni_session');

        session_name($name);
        session_set_cookie_params([
            'lifetime' => 0,
            'path' => '/',
            'domain' => '',
            'secure' => $secure,
            'httponly' => true,
            'samesite' => $samesite,
        ]);

        session_start();
        $this->started = true;

        // Idle-timeout: if last activity is older than the lifetime, destroy
        // the session and start a fresh one before rotating flash data.
        $last = $_SESSION[self::LAST_ACTIVITY_KEY] ?? null;
        if (is_int($last) && (time() - $last) > $lifetime) {
            $this->destroy();
            session_start();
            $this->started = true;
        }

        $this->rotateFlash();

        // Keep authenticated sessions alive on each request.
        $this->touch();
    }

    /**
     * Promote "new" flash values to the active bucket and clear the new bucket,
     * so values set during the previous request are readable this request.
     */
    private function rotateFlash(): void
    {
        $_SESSION[self::FLASH_KEY] = $_SESSION[self::FLASH_NEW_KEY] ?? [];
        $_SESSION[self::FLASH_NEW_KEY] = [];
    }

    public function get(string $k, mixed $d = null): mixed
    {
        return $_SESSION[$k] ?? $d;
    }

    public function set(string $k, mixed $v): void
    {
        $_SESSION[$k] = $v;
    }

    public function has(string $k): bool
    {
        return isset($_SESSION[$k]);
    }

    public function remove(string $k): void
    {
        unset($_SESSION[$k]);
    }

    /**
     * @return array<string,mixed>
     */
    public function all(): array
    {
        return $_SESSION ?? [];
    }

    public function regenerate(bool $deleteOld = true): void
    {
        if (session_status() === PHP_SESSION_ACTIVE) {
            session_regenerate_id($deleteOld);
        }
    }

    /** Store a value for the next request. */
    public function flash(string $k, mixed $v): void
    {
        if (!isset($_SESSION[self::FLASH_NEW_KEY]) || !is_array($_SESSION[self::FLASH_NEW_KEY])) {
            $_SESSION[self::FLASH_NEW_KEY] = [];
        }
        $_SESSION[self::FLASH_NEW_KEY][$k] = $v;
    }

    /** Read & remove a flash value set on the previous request. */
    public function getFlash(string $k, mixed $d = null): mixed
    {
        $bucket = $_SESSION[self::FLASH_KEY] ?? [];
        if (is_array($bucket) && array_key_exists($k, $bucket)) {
            $value = $bucket[$k];
            unset($_SESSION[self::FLASH_KEY][$k]);

            return $value;
        }

        return $d;
    }

    /**
     * @param array<string,mixed> $data
     */
    public function setOldInput(array $data): void
    {
        $this->flash(self::OLD_INPUT_KEY, $data);
    }

    /**
     * @return array<string,mixed>
     */
    public function oldInput(): array
    {
        $bucket = $_SESSION[self::FLASH_KEY] ?? [];
        $old = is_array($bucket) ? ($bucket[self::OLD_INPUT_KEY] ?? []) : [];

        return is_array($old) ? $old : [];
    }

    public function touch(): void
    {
        $_SESSION[self::LAST_ACTIVITY_KEY] = time();
    }

    public function destroy(): void
    {
        $_SESSION = [];

        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(
                session_name(),
                '',
                [
                    'expires' => time() - 42000,
                    'path' => $params['path'] ?? '/',
                    'domain' => $params['domain'] ?? '',
                    'secure' => (bool) ($params['secure'] ?? false),
                    'httponly' => (bool) ($params['httponly'] ?? true),
                    'samesite' => $params['samesite'] ?? 'Lax',
                ]
            );
        }

        if (session_status() === PHP_SESSION_ACTIVE) {
            session_destroy();
        }
        $this->started = false;
    }
}
