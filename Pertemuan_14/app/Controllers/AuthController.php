<?php

namespace App\Controllers;

use App\Models\ActivityLogModel;
use App\Models\RoleModel;
use App\Models\UserModel;

class AuthController extends BaseController
{
    public function login()
    {
        if (session()->get('isLoggedIn')) {
            return $this->redirectByRole((string) session()->get('user_role'));
        }

        return view('auth/login', ['title' => 'Masuk – TIKETIN']);
    }

    public function processLogin()
    {
        $rules = [
            'email'    => 'required|valid_email',
            'password' => 'required|min_length[6]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $email    = strtolower(trim((string) $this->request->getPost('email')));
        $password = (string) $this->request->getPost('password');

        $userModel = new UserModel();
        $user      = $userModel->findWithRoleByEmail($email);

        if (! $user || ! password_verify($password, $user['password'])) {
            return redirect()->back()->withInput()->with('error', 'Email atau password salah.');
        }

        if ($user['status'] !== 'active') {
            return redirect()->back()->withInput()->with('error', 'Akun Anda sedang dinonaktifkan. Hubungi administrator.');
        }

        session()->regenerate();
        session()->set([
            'isLoggedIn' => true,
            'user_id'    => (int) $user['id'],
            'user_name'  => $user['name'],
            'user_email' => $user['email'],
            'user_phone' => $user['phone'],
            'user_role'  => $user['role_name'],
        ]);

        ActivityLogModel::record((int) $user['id'], 'login', 'Pengguna berhasil login ke sistem.');

        return $this->redirectByRole($user['role_name']);
    }

    public function register()
    {
        if (session()->get('isLoggedIn')) {
            return $this->redirectByRole((string) session()->get('user_role'));
        }

        return view('auth/register', ['title' => 'Daftar Akun – TIKETIN']);
    }

    public function processRegister()
    {
        $rules = [
            'name'             => 'required|min_length[3]|max_length[120]',
            'email'            => 'required|valid_email|is_unique[users.email]',
            'phone'            => 'required|min_length[8]|max_length[25]',
            'password'         => 'required|min_length[6]',
            'password_confirm' => 'required|matches[password]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $roleModel    = new RoleModel();
        $customerRole = $roleModel->findByName('customer');

        $userModel = new UserModel();
        $userId    = $userModel->insert([
            'role_id'  => $customerRole['id'],
            'name'     => trim((string) $this->request->getPost('name')),
            'email'    => strtolower(trim((string) $this->request->getPost('email'))),
            'phone'    => trim((string) $this->request->getPost('phone')),
            'password' => password_hash((string) $this->request->getPost('password'), PASSWORD_BCRYPT),
            'status'   => 'active',
        ], true);

        ActivityLogModel::record((int) $userId, 'register', 'Registrasi akun customer baru.');

        return redirect()->to('/login')->with('success', 'Registrasi berhasil! Silakan masuk dengan akun Anda.');
    }

    public function logout()
    {
        $userId = session()->get('user_id');
        if ($userId) {
            ActivityLogModel::record((int) $userId, 'logout', 'Pengguna keluar dari sistem.');
        }

        session()->destroy();
        return redirect()->to('/login')->with('success', 'Anda telah berhasil keluar.');
    }

    public function forgotPassword()
    {
        return view('auth/forgot_password', ['title' => 'Lupa Password – TIKETIN']);
    }

    public function processForgotPassword()
    {
        $email     = strtolower(trim((string) $this->request->getPost('email')));
        $userModel = new UserModel();
        $user      = $userModel->where('email', $email)->first();

        if (! $user) {
            return redirect()->back()->with('error', 'Email tidak terdaftar di sistem.');
        }

        $token = bin2hex(random_bytes(16));
        $userModel->update($user['id'], [
            'reset_token'      => $token,
            'reset_expires_at' => date('Y-m-d H:i:s', strtotime('+30 minutes')),
        ]);

        ActivityLogModel::record((int) $user['id'], 'password_reset_request', 'Token reset password diterbitkan.');

        return redirect()->to('/reset-password/' . $token)
            ->with('success', 'Link reset password telah dibuat (mode lokal). Silakan masukkan password baru Anda.');
    }

    public function resetPassword(string $token)
    {
        $userModel = new UserModel();
        $user      = $userModel->where('reset_token', $token)
            ->where('reset_expires_at >=', date('Y-m-d H:i:s'))
            ->first();

        if (! $user) {
            return redirect()->to('/login')->with('error', 'Token reset password tidak valid atau sudah kedaluwarsa.');
        }

        return view('auth/reset_password', ['title' => 'Reset Password – TIKETIN', 'token' => $token]);
    }

    public function processResetPassword(string $token)
    {
        $rules = [
            'password'         => 'required|min_length[6]',
            'password_confirm' => 'required|matches[password]',
        ];
        if (! $this->validate($rules)) {
            return redirect()->back()->with('errors', $this->validator->getErrors());
        }

        $userModel = new UserModel();
        $user      = $userModel->where('reset_token', $token)
            ->where('reset_expires_at >=', date('Y-m-d H:i:s'))
            ->first();

        if (! $user) {
            return redirect()->to('/login')->with('error', 'Token reset password tidak valid.');
        }

        $userModel->update($user['id'], [
            'password'         => password_hash((string) $this->request->getPost('password'), PASSWORD_BCRYPT),
            'reset_token'      => null,
            'reset_expires_at' => null,
        ]);

        ActivityLogModel::record((int) $user['id'], 'password_reset', 'Password berhasil direset.');

        return redirect()->to('/login')->with('success', 'Password berhasil diubah. Silakan login kembali.');
    }

    public function profile()
    {
        $userId    = (int) session()->get('user_id');
        $userModel = new UserModel();
        $user      = $userModel->findWithRole($userId);

        $logs = (new ActivityLogModel())
            ->where('user_id', $userId)
            ->orderBy('created_at', 'DESC')
            ->limit(15)
            ->findAll();

        return view('customer/profile', [
            'title' => 'Profil Akun – TIKETIN',
            'user'  => $user,
            'logs'  => $logs,
        ]);
    }

    public function updateProfile()
    {
        $userId    = (int) session()->get('user_id');
        $userModel = new UserModel();

        $rules = [
            'name'  => 'required|min_length[3]|max_length[120]',
            'phone' => 'required|min_length[8]|max_length[25]',
        ];
        if (! $this->validate($rules)) {
            return redirect()->back()->with('errors', $this->validator->getErrors());
        }

        $updateData = [
            'name'  => trim((string) $this->request->getPost('name')),
            'phone' => trim((string) $this->request->getPost('phone')),
        ];

        $newPassword = (string) $this->request->getPost('new_password');
        if ($newPassword !== '') {
            if (strlen($newPassword) < 6) {
                return redirect()->back()->with('error', 'Password baru minimal 6 karakter.');
            }
            $updateData['password'] = password_hash($newPassword, PASSWORD_BCRYPT);
        }

        $userModel->update($userId, $updateData);
        session()->set('user_name', $updateData['name']);
        session()->set('user_phone', $updateData['phone']);

        ActivityLogModel::record($userId, 'profile_updated', 'Profil akun diperbarui.');

        return redirect()->to('/customer/profile')->with('success', 'Profil berhasil diperbarui.');
    }

    private function redirectByRole(string $role)
    {
        return match ($role) {
            'super_admin', 'organizer' => redirect()->to('/admin/dashboard'),
            'officer'                  => redirect()->to('/officer/checkin'),
            default                    => redirect()->to('/customer/dashboard'),
        };
    }
}
