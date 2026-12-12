<?php

namespace App\Controllers;

use App\Models\UserModel;

class AuthController extends BaseController
{
    public function loginForm()
    {
        return view('auth/login', ['title' => 'Masuk — Toko Online']);
    }

    public function login()
    {
        $username = trim((string) $this->request->getPost('username'));
        $password = (string) $this->request->getPost('password');

        $user = (new UserModel())->where('username', $username)->first();
        if (! $user || ! password_verify($password, $user['password_hash'])) {
            return redirect()->back()->withInput()->with('error', 'Username atau password salah.');
        }

        session()->regenerate(true);
        session()->set([
            'toko_logged_in' => true,
            'toko_user_id'   => (int) $user['id'],
            'toko_nama'      => $user['nama'],
            'toko_username'  => $user['username'],
            'toko_role_id'   => (int) $user['role_id'],
        ]);

        return redirect()->to((int) $user['role_id'] === 1 ? '/admin/barang' : '/')
            ->with('success', 'Selamat datang, ' . $user['nama'] . '.');
    }

    public function registerForm()
    {
        return view('auth/register', ['title' => 'Registrasi — Toko Online']);
    }

    public function register()
    {
        $rules = [
            'nama'     => 'required|min_length[3]|max_length[100]',
            'username' => 'required|min_length[3]|max_length[60]|is_unique[tb_user.username]',
            'password' => 'required|min_length[6]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', implode(' ', $this->validator->getErrors()));
        }

        (new UserModel())->insert([
            'nama'          => trim((string) $this->request->getPost('nama')),
            'username'      => trim((string) $this->request->getPost('username')),
            'password_hash' => password_hash((string) $this->request->getPost('password'), PASSWORD_BCRYPT),
            'role_id'       => 2,
        ]);

        return redirect()->to('/login')->with('success', 'Registrasi berhasil! Silakan masuk.');
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/')->with('success', 'Anda telah keluar.');
    }
}
