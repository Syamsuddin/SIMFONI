<?php

declare(strict_types=1);

namespace App\Core;

/**
 * CSRF token management. The token is generated once per session and verified
 * with a timing-safe comparison.
 */
final class Csrf
{
    private const SESSION_KEY = '_csrf_token';

    public function __construct(private readonly Session $session)
    {
    }

    /** Return the session token, creating it on first use. */
    public function token(): string
    {
        $token = $this->session->get(self::SESSION_KEY);
        if (!is_string($token) || $token === '') {
            $token = bin2hex(random_bytes(32));
            $this->session->set(self::SESSION_KEY, $token);
        }

        return $token;
    }

    public function verify(?string $t): bool
    {
        if (!is_string($t) || $t === '') {
            return false;
        }

        $stored = $this->session->get(self::SESSION_KEY);
        if (!is_string($stored) || $stored === '') {
            return false;
        }

        return hash_equals($stored, $t);
    }

    public function field(): string
    {
        return '<input type="hidden" name="_token" value="'
            . htmlspecialchars($this->token(), ENT_QUOTES, 'UTF-8')
            . '">';
    }
}
