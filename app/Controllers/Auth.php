<?php

namespace App\Controllers;

use App\Models\UserModel;

class Auth extends BaseController
{
    /**
     * GET /login
     */
    public function login()
    {
        if (session()->has('user_id')) {
            return redirect()->to(site_url('dashboard'));
        }

        return view('auth/login', ['errors' => [], 'username' => '']);
    }

    /**
     * POST /login
     */
    public function attempt()
    {
        $credentials = [
            'username' => trim((string) $this->request->getPost('username')),
            'password' => (string) $this->request->getPost('password'),
        ];

        if (! $this->validateData($credentials, ['username' => 'required', 'password' => 'required'])) {
            return view('auth/login', [
                'errors'   => $this->validator->getErrors(),
                'username' => $credentials['username'],
            ]);
        }

        $user = (new UserModel())->where('username', $credentials['username'])->first();

        if ($user === null || ! password_verify($credentials['password'], $user['password'])) {
            return view('auth/login', [
                'errors'   => ['login' => 'The username or password is incorrect.'],
                'username' => $credentials['username'],
            ]);
        }

        // New session ID after login (prevents session fixation).
        session()->regenerate(true);
        session()->set([
            'user_id'   => (int) $user['id'],
            'username'  => $user['username'],
            'full_name' => $user['full_name'],
        ]);

        $intended = session('intended_url');
        session()->remove('intended_url');

        return redirect()->to($intended ?: site_url('dashboard'));
    }

    /**
     * POST /logout
     */
    public function logout()
    {
        session()->destroy();

        return redirect()->to(site_url('login'))->with('success', 'You have been logged out.');
    }
}
