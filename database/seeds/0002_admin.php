<?php
/**
 * Seed: 0002_admin
 *
 * Ensures an initial administrator account exists.
 *
 * If NO user with level_id = 1 (admin) is present, this creates one with a
 * randomly generated password and prints the plaintext password ONCE so the
 * operator can record it and change it immediately. This is the only place in
 * the codebase where a credential is printed: it is a one-time setup secret,
 * never stored or logged in plaintext anywhere else.
 *
 * If an admin already exists, the seed is skipped and nothing sensitive is
 * printed. Idempotent and safe to re-run.
 *
 * Columns used match SCHEMA.sql `users`:
 *   id, username, password_hash, nama_lengkap, level_id, status.
 */

return [
    'up' => function (PDO $pdo): void {
        // Bail out (and print nothing sensitive) if any admin already exists.
        $exists = $pdo
            ->query('SELECT 1 FROM `users` WHERE `level_id` = 1 LIMIT 1')
            ->fetchColumn();

        if ($exists !== false) {
            echo "[seed 0002_admin] Admin user already exists; skipped.\n";
            return;
        }

        // Generate a random 12-hex-char plaintext password (6 random bytes).
        $plaintext = bin2hex(random_bytes(6));
        $hash      = password_hash($plaintext, PASSWORD_DEFAULT);

        $stmt = $pdo->prepare(
            'INSERT INTO `users` (`username`, `password_hash`, `nama_lengkap`, `level_id`, `status`) '
            . 'VALUES (:username, :password_hash, :nama_lengkap, :level_id, :status)'
        );
        $stmt->execute([
            ':username'      => 'admin',
            ':password_hash' => $hash,
            ':nama_lengkap'  => 'Administrator',
            ':level_id'      => 1,
            ':status'        => 'aktif',
        ]);

        // Print the one-time credential clearly. The operator MUST record this
        // now and change it on first login; it cannot be recovered later.
        $line = str_repeat('=', 60);
        echo "\n{$line}\n";
        echo "  INITIAL ADMIN ACCOUNT CREATED\n";
        echo "  ----------------------------------------------------------\n";
        echo "  username : admin\n";
        echo "  password : {$plaintext}\n";
        echo "  ----------------------------------------------------------\n";
        echo "  RECORD THIS PASSWORD NOW. It is shown only once and is not\n";
        echo "  stored in plaintext anywhere. Change it on first login.\n";
        echo "{$line}\n\n";
    },
];
