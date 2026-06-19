<?php

declare(strict_types=1);

namespace App\Core {

    /**
     * Minimal .env loader (no vendor dependency).
     *
     * Parses simple KEY=VALUE lines, ignores blank lines and comments (#),
     * and publishes values to $_ENV, $_SERVER and putenv() so that env()
     * can read them regardless of variables_order configuration.
     */
    final class Env
    {
        /**
         * Load the given .env file into the environment.
         *
         * Safe to call when the file does not exist (no-op). Existing real
         * environment variables are NOT overwritten.
         */
        public static function load(string $path): void
        {
            if (!is_file($path) || !is_readable($path)) {
                return;
            }

            $lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
            if ($lines === false) {
                return;
            }

            foreach ($lines as $line) {
                $line = trim($line);

                // Skip blank lines and comments.
                if ($line === '' || $line[0] === '#') {
                    continue;
                }

                // Allow an optional leading "export ".
                if (str_starts_with($line, 'export ')) {
                    $line = ltrim(substr($line, 7));
                }

                $pos = strpos($line, '=');
                if ($pos === false) {
                    continue;
                }

                $key   = trim(substr($line, 0, $pos));
                $value = trim(substr($line, $pos + 1));

                if ($key === '') {
                    continue;
                }

                $value = self::normalizeValue($value);

                // Do not clobber a value already present in the real environment.
                if (array_key_exists($key, $_ENV) || array_key_exists($key, $_SERVER) || getenv($key) !== false) {
                    continue;
                }

                $_ENV[$key]    = $value;
                $_SERVER[$key] = $value;
                putenv($key . '=' . $value);
            }
        }

        /**
         * Strip surrounding quotes and decode common escape sequences.
         */
        private static function normalizeValue(string $value): string
        {
            if ($value === '') {
                return '';
            }

            $quote = $value[0];
            if (($quote === '"' || $quote === "'") && str_ends_with($value, $quote) && strlen($value) >= 2) {
                $value = substr($value, 1, -1);

                if ($quote === '"') {
                    $value = str_replace(['\\n', '\\r', '\\t', '\\"', '\\\\'], ["\n", "\r", "\t", '"', '\\'], $value);
                }

                return $value;
            }

            // Unquoted value: drop any trailing inline comment.
            $hashPos = strpos($value, ' #');
            if ($hashPos !== false) {
                $value = rtrim(substr($value, 0, $hashPos));
            }

            return $value;
        }
    }
}

namespace {

    if (!function_exists('env')) {
        /**
         * Read an environment value previously loaded by App\Core\Env::load().
         *
         * Looks in $_ENV, $_SERVER and getenv(), and coerces the common
         * literal strings true/false/null/empty to their native values.
         *
         * @param  string $key
         * @param  mixed  $default
         * @return mixed
         */
        function env(string $key, mixed $default = null): mixed
        {
            $value = $_ENV[$key] ?? $_SERVER[$key] ?? getenv($key);

            if ($value === false || $value === null) {
                return $default;
            }

            if (is_string($value)) {
                switch (strtolower($value)) {
                    case 'true':
                    case '(true)':
                        return true;
                    case 'false':
                    case '(false)':
                        return false;
                    case 'null':
                    case '(null)':
                        return null;
                    case 'empty':
                    case '(empty)':
                        return '';
                }
            }

            return $value;
        }
    }
}
