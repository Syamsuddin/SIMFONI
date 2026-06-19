<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Kernel;
use App\Core\Request;
use App\Core\Response;
use App\Repositories\MessageRepository;
use App\Repositories\NotificationRepository;
use Throwable;

/**
 * Messaging & notifications JSON API (ARCH_CONTRACTS §10).
 *
 *  GET  : notifications, messages, counts, users
 *  POST : send, markMessage, markNotification, markAllNotifications
 *
 * Security posture:
 *  - Every action is owner-scoped: the owner id comes from the authenticated
 *    UserContext, NEVER from request input. Repositories enforce
 *    WHERE recipient_id/user_id = ? so a user can only ever touch their own
 *    rows (mark/read cannot affect another user's data).
 *  - On send, subject/content are sanitized (trim + strip_tags).
 *  - When the database is disconnected, every action returns
 *    ['success'=>false,'error'=>'Layanan tidak tersedia'] — never a fatal.
 *  - Internal errors are logged; clients only ever see generic messages.
 */
final class MessagingController
{
    private const SERVICE_UNAVAILABLE = 'Layanan tidak tersedia';

    public function __construct(private readonly Kernel $k)
    {
    }

    // ---- GET endpoints ---------------------------------------------------

    public function notifications(Request $req, array $params = []): Response
    {
        $uid = $this->ownerId();
        if ($uid === null) {
            return $this->unauthenticated();
        }
        if (!$this->k->db->isConnected()) {
            return $this->unavailable();
        }

        try {
            $repo = new NotificationRepository($this->k->db);

            return Response::json([
                'success' => true,
                'data'    => $repo->recent($uid, 20),
            ]);
        } catch (Throwable $e) {
            return $this->failure('memuat notifikasi', $e);
        }
    }

    public function messages(Request $req, array $params = []): Response
    {
        $uid = $this->ownerId();
        if ($uid === null) {
            return $this->unauthenticated();
        }
        if (!$this->k->db->isConnected()) {
            return $this->unavailable();
        }

        try {
            $repo = new MessageRepository($this->k->db);

            return Response::json([
                'success' => true,
                'data'    => $repo->inbox($uid, 20),
            ]);
        } catch (Throwable $e) {
            return $this->failure('memuat pesan', $e);
        }
    }

    public function counts(Request $req, array $params = []): Response
    {
        $uid = $this->ownerId();
        if ($uid === null) {
            return $this->unauthenticated();
        }
        if (!$this->k->db->isConnected()) {
            return $this->unavailable();
        }

        try {
            $messages      = new MessageRepository($this->k->db);
            $notifications = new NotificationRepository($this->k->db);

            return Response::json([
                'success'             => true,
                'messages'            => $messages->unreadCount($uid),
                'notifications'       => $notifications->unreadCount($uid),
            ]);
        } catch (Throwable $e) {
            return $this->failure('memuat jumlah notifikasi', $e);
        }
    }

    public function users(Request $req, array $params = []): Response
    {
        $uid = $this->ownerId();
        if ($uid === null) {
            return $this->unauthenticated();
        }
        if (!$this->k->db->isConnected()) {
            return $this->unavailable();
        }

        try {
            // Active recipients (excluding self), grouped by role for the
            // compose dropdown. Prepared statement; the only bound value is the
            // current user's own id from UserContext.
            $rows = $this->k->db->select(
                "SELECT u.id, u.username, u.nama_lengkap, u.level_id, l.nama_level
                   FROM users u
                   LEFT JOIN levels l ON l.id = u.level_id
                  WHERE u.status = 'aktif'
                    AND u.id <> ?
                  ORDER BY u.level_id ASC, u.nama_lengkap ASC",
                [$uid]
            );

            // Bentuk grup yang dikonsumsi assets/js/messaging.js (updateUsersDropdown):
            //   { personal: [...], role_based: { admins, auditors, pj_uk, pj_up } }
            $data = [
                'personal'   => [],
                'role_based' => [
                    'admins'   => [],
                    'auditors' => [],
                    'pj_uk'    => [],
                    'pj_up'    => [],
                ],
            ];

            foreach ($rows as $row) {
                $user = [
                    'id'           => (int) ($row['id'] ?? 0),
                    'username'     => (string) ($row['username'] ?? ''),
                    'nama_lengkap' => (string) ($row['nama_lengkap'] ?? ''),
                    'level_id'     => (int) ($row['level_id'] ?? 0),
                    'role_name'    => (string) ($row['nama_level'] ?? ''),
                ];

                // Semua pengguna aktif tersedia untuk pesan personal.
                $data['personal'][] = $user;

                // Pengelompokan berbasis level untuk bagian "Pesan Berdasarkan Role".
                $bucket = match ($user['level_id']) {
                    1 => 'admins',
                    2 => 'auditors',
                    3 => 'pj_uk',
                    4 => 'pj_up',
                    default => null,
                };
                if ($bucket !== null) {
                    $data['role_based'][$bucket][] = $user;
                }
            }

            return Response::json([
                'success' => true,
                'data'    => $data,
            ]);
        } catch (Throwable $e) {
            return $this->failure('memuat daftar pengguna', $e);
        }
    }

    // ---- POST endpoints --------------------------------------------------

    public function send(Request $req, array $params = []): Response
    {
        $uid = $this->ownerId();
        if ($uid === null) {
            return $this->unauthenticated();
        }
        if (!$this->k->db->isConnected()) {
            return $this->unavailable();
        }

        $recipientId = (int) $req->input('recipient_id', 0);
        $subject = $this->sanitize((string) $req->input('subject', ''));
        $content = $this->sanitize((string) $req->input('content', ''));

        if ($recipientId <= 0 || $recipientId === $uid || $subject === '' || $content === '') {
            return Response::json([
                'success' => false,
                'error'   => 'Penerima, subjek, dan isi pesan wajib diisi dengan benar.',
            ], 422);
        }

        try {
            $messages = new MessageRepository($this->k->db);
            $messageId = $messages->send($uid, $recipientId, $subject, $content);

            return Response::json([
                'success'    => true,
                'message_id' => $messageId,
            ]);
        } catch (Throwable $e) {
            return $this->failure('mengirim pesan', $e);
        }
    }

    public function markMessage(Request $req, array $params = []): Response
    {
        $uid = $this->ownerId();
        if ($uid === null) {
            return $this->unauthenticated();
        }
        if (!$this->k->db->isConnected()) {
            return $this->unavailable();
        }

        $messageId = (int) $req->input('message_id', 0);
        if ($messageId <= 0) {
            return Response::json(['success' => false, 'error' => 'message_id tidak valid.'], 422);
        }

        try {
            $messages = new MessageRepository($this->k->db);
            $affected = $messages->markRead($messageId, $uid);

            return Response::json([
                'success'  => true,
                'affected' => $affected,
            ]);
        } catch (Throwable $e) {
            return $this->failure('menandai pesan', $e);
        }
    }

    public function markNotification(Request $req, array $params = []): Response
    {
        $uid = $this->ownerId();
        if ($uid === null) {
            return $this->unauthenticated();
        }
        if (!$this->k->db->isConnected()) {
            return $this->unavailable();
        }

        $notificationId = (int) $req->input('notification_id', 0);
        if ($notificationId <= 0) {
            return Response::json(['success' => false, 'error' => 'notification_id tidak valid.'], 422);
        }

        try {
            $notifications = new NotificationRepository($this->k->db);
            $affected = $notifications->markRead($notificationId, $uid);

            return Response::json([
                'success'  => true,
                'affected' => $affected,
            ]);
        } catch (Throwable $e) {
            return $this->failure('menandai notifikasi', $e);
        }
    }

    public function markAllNotifications(Request $req, array $params = []): Response
    {
        $uid = $this->ownerId();
        if ($uid === null) {
            return $this->unauthenticated();
        }
        if (!$this->k->db->isConnected()) {
            return $this->unavailable();
        }

        try {
            $notifications = new NotificationRepository($this->k->db);
            $affected = $notifications->markAllRead($uid);

            return Response::json([
                'success'  => true,
                'affected' => $affected,
            ]);
        } catch (Throwable $e) {
            return $this->failure('menandai semua notifikasi', $e);
        }
    }

    // ---- helpers ---------------------------------------------------------

    /**
     * The authenticated owner id from UserContext, or null when not logged in.
     * Identity NEVER comes from request input.
     */
    private function ownerId(): ?int
    {
        $user = $this->k->auth->user();
        if ($user === null || $user->userId <= 0) {
            return null;
        }

        return $user->userId;
    }

    /**
     * Sanitize free-text input for storage: trim then strip all HTML tags.
     */
    private function sanitize(string $value): string
    {
        return trim(strip_tags($value));
    }

    private function unauthenticated(): Response
    {
        return Response::json(['success' => false, 'error' => 'Tidak terautentikasi'], 401);
    }

    private function unavailable(): Response
    {
        return Response::json(['success' => false, 'error' => self::SERVICE_UNAVAILABLE], 503);
    }

    private function failure(string $action, Throwable $e): Response
    {
        $this->k->logger->error('Kegagalan messaging saat ' . $action . '.', [
            'exception' => $e::class,
            'message'   => $e->getMessage(),
        ]);

        return Response::json([
            'success' => false,
            'error'   => self::SERVICE_UNAVAILABLE,
        ], 500);
    }
}
