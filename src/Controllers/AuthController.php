<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Kernel;
use App\Core\Request;
use App\Core\Response;
use App\Core\Validator;

/**
 * Authentication endpoints (ARCH_CONTRACTS §10).
 *
 *  - showLogin : public login form (redirects to '/' if already authenticated).
 *  - login     : validate + delegate to AuthService::attempt; flash + redirect.
 *  - logout    : delegate to AuthService::logout; redirect to '/login'.
 *
 * Scope (user_id/role) is ALWAYS established server-side by AuthService — the
 * controller never trusts request input for identity.
 */
final class AuthController
{
    public function __construct(private readonly Kernel $k)
    {
    }

    public function showLogin(Request $req, array $params = []): Response|string
    {
        if ($this->k->auth->check()) {
            return redirect('/');
        }

        return $this->k->view->render('pages/auth/login', [
            'title' => 'Masuk',
        ]);
    }

    public function login(Request $req, array $params = []): Response|string
    {
        $data = [
            'username' => (string) $req->input('username', ''),
            'password' => (string) $req->input('password', ''),
        ];

        $validator = new Validator($data, [
            'username' => 'required',
            'password' => 'required',
        ]);

        if ($validator->fails()) {
            $this->k->session->flash('error', 'Username dan password wajib diisi.');
            $this->k->session->setOldInput(['username' => $data['username']]);

            return redirect('/login');
        }

        $result = $this->k->auth->attempt(
            $data['username'],
            $data['password'],
            $req->ip(),
            $req->userAgent(),
        );

        if (($result['success'] ?? false) === true) {
            return redirect('/');
        }

        $this->k->session->flash('error', (string) ($result['message'] ?? 'Username atau password salah.'));
        $this->k->session->setOldInput(['username' => $data['username']]);

        return redirect('/login');
    }

    public function logout(Request $req, array $params = []): Response|string
    {
        $this->k->auth->logout($req->ip());

        return redirect('/login');
    }
}
