<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Kernel;
use App\Core\Request;
use App\Core\Response;
use App\Core\Validator;
use App\Repositories\UserRepository;
use App\Services\UploadService;
use Throwable;

/**
 * Profile & password management (ARCH_CONTRACTS §10).
 *
 *  - show               : render the current user's profile.
 *  - update             : update nama_lengkap + optional photo (UploadService).
 *  - showChangePassword : render the change-password form.
 *  - changePassword     : verify current password, enforce new-password policy
 *                         (min 8, server-side complexity letter+number,
 *                         confirmed), then persist the new hash.
 *
 * The user id is ALWAYS taken from the authenticated UserContext, never from
 * request input.
 */
final class ProfileController
{
    public function __construct(private readonly Kernel $k)
    {
    }

    public function show(Request $req, array $params = []): Response|string
    {
        $user = $this->k->auth->user();
        if ($user === null) {
            return redirect('/login');
        }

        return $this->k->view->render('pages/auth/profile', [
            'title' => 'Profil',
            'user'  => $user,
        ]);
    }

    public function update(Request $req, array $params = []): Response|string
    {
        $user = $this->k->auth->user();
        if ($user === null) {
            return redirect('/login');
        }

        $data = ['nama_lengkap' => trim((string) $req->input('nama_lengkap', ''))];

        $validator = new Validator($data, [
            'nama_lengkap' => 'required|min:3|max:150',
        ]);

        if ($validator->fails()) {
            $this->k->session->flash('error', 'Nama lengkap wajib diisi (3–150 karakter).');
            $this->k->session->setOldInput($data);

            return redirect('/profil');
        }

        if (!$this->k->db->isConnected()) {
            $this->k->session->flash('error', 'Layanan tidak tersedia, coba lagi nanti.');

            return redirect('/profil');
        }

        $fields = ['nama_lengkap' => $data['nama_lengkap']];

        // Optional profile photo — securely processed by UploadService.
        $file = $req->file('photo_profile');
        if (is_array($file) && (int) ($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) {
            try {
                $uploads = new UploadService();
                $filename = $uploads->storeProfilePhoto($file, $user->userId);
                $fields['photo_profile'] = $filename;
            } catch (Throwable $e) {
                // Log the real cause; show the user a generic, safe message.
                $this->k->logger->warning('Gagal mengunggah foto profil.', [
                    'user_id' => $user->userId,
                    'message' => $e->getMessage(),
                ]);
                $this->k->session->flash('error', 'Foto gagal diunggah. Pastikan berupa gambar JPG/PNG/GIF yang valid.');
                $this->k->session->setOldInput($data);

                return redirect('/profil');
            }
        }

        try {
            $users = new UserRepository($this->k->db);
            $users->updateProfile($user->userId, $fields);

            // Refresh the cached UserContext in the session so the navbar
            // reflects the new name/photo immediately.
            $refreshed = $this->k->auth->resolveContext($user->userId);
            if ($refreshed !== null) {
                $this->k->session->set('user_context', $refreshed->toArray());
            }
        } catch (Throwable $e) {
            $this->k->logger->error('Gagal memperbarui profil.', [
                'user_id' => $user->userId,
                'message' => $e->getMessage(),
            ]);
            $this->k->session->flash('error', 'Terjadi kesalahan saat menyimpan profil.');

            return redirect('/profil');
        }

        $this->k->session->flash('success', 'Profil berhasil diperbarui.');

        return redirect('/profil');
    }

    public function showChangePassword(Request $req, array $params = []): Response|string
    {
        $user = $this->k->auth->user();
        if ($user === null) {
            return redirect('/login');
        }

        return $this->k->view->render('pages/auth/change_password', [
            'title' => 'Ubah Password',
            'user'  => $user,
        ]);
    }

    public function changePassword(Request $req, array $params = []): Response|string
    {
        $user = $this->k->auth->user();
        if ($user === null) {
            return redirect('/login');
        }

        $current = (string) $req->input('current_password', '');
        $new     = (string) $req->input('new_password', '');
        $confirm = (string) $req->input('new_password_confirmation', '');

        // Rule-based validation: required + min length + confirmed match.
        $validator = new Validator(
            [
                'current_password'          => $current,
                'new_password'              => $new,
                'new_password_confirmation' => $confirm,
            ],
            [
                'current_password' => 'required',
                'new_password'     => 'required|min:8|confirmed',
            ]
        );

        if ($validator->fails()) {
            $this->k->session->flash('error', 'Password baru minimal 8 karakter dan konfirmasi harus cocok.');

            return redirect('/ubah-password');
        }

        // Server-side complexity: must contain at least one letter and one digit.
        if (!$this->meetsComplexity($new)) {
            $this->k->session->flash('error', 'Password baru harus mengandung minimal satu huruf dan satu angka.');

            return redirect('/ubah-password');
        }

        if (!$this->k->db->isConnected()) {
            $this->k->session->flash('error', 'Layanan tidak tersedia, coba lagi nanti.');

            return redirect('/ubah-password');
        }

        try {
            $users = new UserRepository($this->k->db);
            $record = $users->findById($user->userId);
            $hash = is_array($record) ? (string) ($record['password_hash'] ?? '') : '';

            if ($hash === '' || !password_verify($current, $hash)) {
                $this->k->session->flash('error', 'Password saat ini salah.');

                return redirect('/ubah-password');
            }

            $newHash = password_hash($new, PASSWORD_DEFAULT);
            $users->updatePassword($user->userId, $newHash);
        } catch (Throwable $e) {
            $this->k->logger->error('Gagal mengubah password.', [
                'user_id' => $user->userId,
                'message' => $e->getMessage(),
            ]);
            $this->k->session->flash('error', 'Terjadi kesalahan saat mengubah password.');

            return redirect('/ubah-password');
        }

        $this->k->session->flash('success', 'Password berhasil diubah.');

        return redirect('/ubah-password');
    }

    /**
     * Server-side complexity check: at least one letter AND one digit.
     */
    private function meetsComplexity(string $password): bool
    {
        return preg_match('/[A-Za-z]/', $password) === 1
            && preg_match('/\d/', $password) === 1;
    }
}
