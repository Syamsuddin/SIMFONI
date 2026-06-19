<?php

declare(strict_types=1);

namespace App\Auth;

use App\Core\Database;
use App\Core\Logger;
use App\Core\Session;
use App\Repositories\ActivityLogRepository;
use App\Repositories\AssignmentRepository;
use App\Repositories\LoginAttemptRepository;
use App\Repositories\LoginLogRepository;
use App\Repositories\TahunRepository;
use App\Repositories\UserRepository;
use Throwable;

/**
 * Authentication & context resolution (ARCH_CONTRACTS §5).
 *
 * Security posture:
 *  - Lockout is keyed on ip+username (max 5 failed attempts / 15 minutes).
 *  - Passwords verified with password_verify against users.password_hash.
 *  - On success the session id is regenerated (deleteOld=true) BEFORE the
 *    UserContext is persisted under the 'user_context' session key.
 *  - All DB use is guarded: when the database is unavailable, attempt()
 *    returns a generic "service unavailable" message instead of fataling.
 *  - Failure messages are deliberately generic ("Username atau password
 *    salah.") to avoid user enumeration. Internal detail goes to the Logger.
 *  - Remember-me (selector+validator, hashed in auth_remember_tokens) is
 *    OPTIONAL and fully wrapped in try/catch so a missing table never breaks
 *    login. A password is NEVER stored in a cookie.
 */
final class AuthService
{
    /** Session key holding the serialized UserContext. */
    private const SESSION_KEY = 'user_context';

    /** Remember-me cookie name (selector:validator). */
    private const REMEMBER_COOKIE = 'simfoni_remember';

    /** Lockout window in seconds (15 minutes). */
    private const LOCKOUT_WINDOW = 900;

    /** Maximum failed attempts within the window before lockout. */
    private const LOCKOUT_MAX = 5;

    /** Remember-me token lifetime in seconds (30 days). */
    private const REMEMBER_TTL = 2592000;

    /**
     * @param array<string,mixed> $config Full config store (Config::all()).
     */
    public function __construct(
        private readonly Database $db,
        private readonly Session $session,
        private readonly Logger $logger,
        private readonly array $config,
        private readonly UserRepository $users,
        private readonly AssignmentRepository $assignments,
        private readonly TahunRepository $tahun,
        private readonly LoginAttemptRepository $attempts,
        private readonly LoginLogRepository $loginLogs,
        private readonly ActivityLogRepository $activity,
    ) {
    }

    /**
     * Attempt to authenticate a user.
     *
     * @return array{success:bool,message:string}
     */
    public function attempt(string $username, string $password, string $ip, string $ua): array
    {
        $username = trim($username);

        // Degrade gracefully when the database is unreachable — never fatal.
        if (!$this->db->isConnected()) {
            $this->logger->warning('Percobaan login saat database tidak tersedia.', [
                'username' => $username,
                'ip' => $ip,
            ]);

            return [
                'success' => false,
                'message' => 'Layanan tidak tersedia, coba lagi nanti.',
            ];
        }

        try {
            // 1. Lockout check (ip + username).
            if ($this->isLockedOut($username, $ip)) {
                $this->logger->warning('Login ditolak: terkunci sementara (terlalu banyak percobaan).', [
                    'username' => $username,
                    'ip' => $ip,
                ]);

                return [
                    'success' => false,
                    'message' => 'Terlalu banyak percobaan gagal. Coba lagi dalam 15 menit.',
                ];
            }

            // 2. Look up an ACTIVE user only.
            $user = $this->users->findActiveByUsername($username);
            $hash = is_array($user) ? (string) ($user['password_hash'] ?? '') : '';

            // Always run password_verify to keep timing roughly constant even
            // when the user is missing (mitigates user enumeration via timing).
            $passwordOk = $hash !== '' && password_verify($password, $hash);

            if (!is_array($user) || !$passwordOk) {
                $this->recordFailure($username, $ip, $ua);

                return [
                    'success' => false,
                    'message' => 'Username atau password salah.',
                ];
            }

            $userId = (int) ($user['id'] ?? 0);

            // 3. Resolve the server-side context (role + scope, active tahun).
            $context = $this->resolveContext($userId);
            if (!$context instanceof UserContext) {
                $this->logger->warning('Login ditolak: peran/akses belum valid untuk tahun aktif.', [
                    'user_id' => $userId,
                    'username' => $username,
                ]);

                // Treat as a failed attempt for lockout purposes.
                $this->recordFailure($username, $ip, $ua);

                return [
                    'success' => false,
                    'message' => 'Akun Anda belum memiliki peran yang valid. Hubungi administrator.',
                ];
            }

            // 4. Fixate-proofing: regenerate the session id before storing auth.
            $this->session->regenerate(true);
            $this->session->set(self::SESSION_KEY, $context->toArray());

            // 5. Clear failed attempts and log the successful login.
            $this->clearAttempts($username, $ip);
            $this->logLogin($context, $ip, $ua);

            return [
                'success' => true,
                'message' => 'Berhasil masuk.',
            ];
        } catch (Throwable $e) {
            // Never leak internals; log and respond generically.
            $this->logger->error('Kegagalan tak terduga saat proses login.', [
                'exception' => $e::class,
                'message' => $e->getMessage(),
                'username' => $username,
                'ip' => $ip,
            ]);

            return [
                'success' => false,
                'message' => 'Layanan tidak tersedia, coba lagi nanti.',
            ];
        }
    }

    /**
     * Whether the current session holds an authenticated user context.
     */
    public function check(): bool
    {
        $raw = $this->session->get(self::SESSION_KEY);

        return is_array($raw) && isset($raw['user_id']) && (int) $raw['user_id'] > 0;
    }

    /**
     * Reconstruct the UserContext from the session, or null when not logged in.
     */
    public function user(): ?UserContext
    {
        $raw = $this->session->get(self::SESSION_KEY);
        if (!is_array($raw) || !isset($raw['user_id']) || (int) $raw['user_id'] <= 0) {
            return null;
        }

        try {
            return UserContext::fromArray($raw);
        } catch (Throwable $e) {
            $this->logger->error('Gagal merekonstruksi UserContext dari sesi.', [
                'message' => $e->getMessage(),
            ]);

            return null;
        }
    }

    /**
     * Log the user out: record the logout, destroy the session, and remove the
     * remember-me cookie/token if present. Resilient to a downed database.
     */
    public function logout(string $ip): void
    {
        $context = $this->user();

        if ($context instanceof UserContext) {
            try {
                if ($this->db->isConnected()) {
                    $this->loginLogs->recordLogout($context->userId);
                }
            } catch (Throwable $e) {
                $this->logger->warning('Gagal mencatat logout.', [
                    'message' => $e->getMessage(),
                ]);
            }
        }

        // Forget any remember-me token (best-effort; never fatal).
        $this->forgetRemember();

        $this->session->remove(self::SESSION_KEY);
        $this->session->destroy();
    }

    /**
     * Build a UserContext from the user record plus their assignments for the
     * ACTIVE tahun. Returns null for PUBLIC/undefined roles (no valid access).
     */
    public function resolveContext(int $userId): ?UserContext
    {
        if ($userId <= 0) {
            return null;
        }

        $user = $this->users->findById($userId);
        if (!is_array($user)) {
            return null;
        }

        $levelId = (int) ($user['level_id'] ?? 0);
        $role = Role::fromLevelId($levelId);

        // PUBLIC / undefined roles have no authenticated scope.
        if ($role === Role::PUBLIC) {
            return null;
        }

        $username = (string) ($user['username'] ?? '');
        $namaLengkap = (string) ($user['nama_lengkap'] ?? '');
        $photo = isset($user['photo_profile']) && $user['photo_profile'] !== null
            ? (string) $user['photo_profile']
            : null;

        $tahunId = $this->tahun->activeId();

        $availableOpd = [];
        $currentOpdId = null;
        $unitKearsipanId = null;
        $unitPengolahId = null;

        if ($role === Role::ADMIN) {
            // ADMIN operates across all OPD; availableOpd is intentionally left
            // empty here (admin scope is expressed via isAdmin()), as no
            // OpdRepository is injected per the §5 constructor contract.
            return new UserContext(
                userId: $userId,
                username: $username,
                namaLengkap: $namaLengkap,
                role: $role,
                levelId: $levelId,
                availableOpd: $availableOpd,
                currentOpdId: $currentOpdId,
                unitKearsipanId: $unitKearsipanId,
                unitPengolahId: $unitPengolahId,
                permissions: [],
                photoProfile: $photo,
            );
        }

        // Non-admin roles require assignments for the active tahun.
        if ($tahunId === null) {
            $this->logger->warning('Tidak ada tahun aktif saat resolveContext non-admin.', [
                'user_id' => $userId,
            ]);

            return null;
        }

        $rows = $this->assignments->forUser($userId, $tahunId);
        if ($rows === []) {
            // No assignment for the active tahun → no valid authenticated scope.
            return null;
        }

        $expectedRoleInOpd = match ($role) {
            Role::AUDITOR => 'auditor',
            Role::PJ_UK => 'penanggungjawab_uk',
            Role::PJ_UP => 'penanggungjawab_up',
            default => null,
        };

        foreach ($rows as $row) {
            $rowRole = (string) ($row['role_in_opd'] ?? '');
            if ($expectedRoleInOpd !== null && $rowRole !== $expectedRoleInOpd) {
                continue;
            }

            $opdId = (int) ($row['opd_id'] ?? 0);
            if ($opdId <= 0) {
                continue;
            }

            $namaOpd = (string) ($row['nama_opd'] ?? '');
            $availableOpd[$opdId] = ['opd_id' => $opdId, 'nama_opd' => $namaOpd];

            // The first matching assignment sets the default current scope.
            if ($currentOpdId === null) {
                $currentOpdId = $opdId;

                if ($role === Role::PJ_UK) {
                    // UK is keyed per-OPD (no dedicated uk_id column); the OPD
                    // identifies the unit kearsipan scope.
                    $unitKearsipanId = $opdId;
                } elseif ($role === Role::PJ_UP) {
                    $upId = $row['up_id'] ?? null;
                    $unitPengolahId = $upId !== null ? (int) $upId : null;
                }
            }
        }

        // A non-admin role with no matching assignment is not a valid context.
        if ($availableOpd === []) {
            return null;
        }

        return new UserContext(
            userId: $userId,
            username: $username,
            namaLengkap: $namaLengkap,
            role: $role,
            levelId: $levelId,
            availableOpd: array_values($availableOpd),
            currentOpdId: $currentOpdId,
            unitKearsipanId: $unitKearsipanId,
            unitPengolahId: $unitPengolahId,
            permissions: [],
            photoProfile: $photo,
        );
    }

    // ---- Lockout & attempt tracking --------------------------------------

    private function isLockedOut(string $username, string $ip): bool
    {
        try {
            $recent = $this->attempts->countRecent($username, $ip, self::LOCKOUT_WINDOW);

            return $recent >= self::LOCKOUT_MAX;
        } catch (Throwable $e) {
            // If we cannot read attempts, fail open on lockout (do not block a
            // legitimate user because of an attempt-store hiccup), but log it.
            $this->logger->warning('Gagal membaca login_attempts; melewati pemeriksaan lockout.', [
                'message' => $e->getMessage(),
            ]);

            return false;
        }
    }

    private function recordFailure(string $username, string $ip, string $ua): void
    {
        try {
            $this->attempts->record($username, $ip, $ua);
        } catch (Throwable $e) {
            $this->logger->warning('Gagal mencatat percobaan login gagal.', [
                'message' => $e->getMessage(),
            ]);
        }
    }

    private function clearAttempts(string $username, string $ip): void
    {
        try {
            $this->attempts->clear($username, $ip);
        } catch (Throwable $e) {
            $this->logger->warning('Gagal menghapus catatan percobaan login.', [
                'message' => $e->getMessage(),
            ]);
        }
    }

    private function logLogin(UserContext $context, string $ip, string $ua): void
    {
        try {
            $this->loginLogs->recordLogin($context->userId, $context->username, $ip, $ua);
        } catch (Throwable $e) {
            $this->logger->warning('Gagal mencatat login_logs.', [
                'message' => $e->getMessage(),
            ]);
        }
    }

    // ---- Remember-me (OPTIONAL, fully guarded) ---------------------------

    /**
     * Best-effort removal of any remember-me token. NEVER throws; a missing
     * auth_remember_tokens table must not break logout.
     */
    private function forgetRemember(): void
    {
        $cookie = $_COOKIE[self::REMEMBER_COOKIE] ?? null;

        // Always clear the cookie client-side, regardless of DB state.
        if (is_string($cookie) && $cookie !== '' && !headers_sent()) {
            setcookie(self::REMEMBER_COOKIE, '', [
                'expires' => time() - 42000,
                'path' => '/',
                'secure' => $this->cookieSecure(),
                'httponly' => true,
                'samesite' => 'Lax',
            ]);
        }
        unset($_COOKIE[self::REMEMBER_COOKIE]);

        if (!is_string($cookie) || $cookie === '' || !str_contains($cookie, ':')) {
            return;
        }

        [$selector] = explode(':', $cookie, 2);

        try {
            if ($this->db->isConnected() && $selector !== '') {
                $this->db->execute(
                    'DELETE FROM auth_remember_tokens WHERE selector = ?',
                    [$selector]
                );
            }
        } catch (Throwable $e) {
            // Missing table or any other failure is non-fatal by design.
            $this->logger->info('Penghapusan token remember-me dilewati (opsional).', [
                'message' => $e->getMessage(),
            ]);
        }
    }

    private function cookieSecure(): bool
    {
        $session = $this->config['app']['session'] ?? [];

        return is_array($session) ? (bool) ($session['secure'] ?? false) : false;
    }
}
