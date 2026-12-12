<?php

namespace App\Controllers;

use App\Models\UserModel;

class AuthController extends BaseController
{
    public function loginForm()
    {
        if (session()->get('sisfo_logged_in')) {
            return redirect()->to('/');
        }

        return view('auth/login', ['title' => 'Masuk — SISFO Akademik']);
    }

    public function login()
    {
        $identity = trim((string) $this->request->getPost('username'));
        $password = (string) $this->request->getPost('password');

        $user = (new UserModel())
            ->groupStart()
                ->where('username', $identity)
                ->orWhere('email', $identity)
            ->groupEnd()
            ->first();

        if (! $user || ! password_verify($password, $user['password_hash'])) {
            return redirect()->back()->withInput()->with('error', 'Username/email atau password salah.');
        }

        session()->regenerate(true);
        session()->set([
            'sisfo_logged_in' => true,
            'sisfo_user_id'   => (int) $user['id'],
            'sisfo_username'  => $user['username'],
            'sisfo_name'      => $user['nama_lengkap'],
            'sisfo_level'     => $user['level'],
        ]);

        return redirect()->to('/')->with('success', 'Selamat datang, ' . $user['nama_lengkap'] . '.');
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/login')->with('success', 'Anda telah keluar.');
    }
}
