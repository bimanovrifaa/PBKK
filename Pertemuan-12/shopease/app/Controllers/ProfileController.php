<?php

namespace App\Controllers;

use App\Models\UserModel;

class ProfileController extends BaseController
{
    public function index(): string
    {
        $user = (new UserModel())->find((int) session()->get('user_id'));

        return view('frontend/profile', $this->sharedViewData([
            'title' => 'Profil & Keamanan Akun — ShopEase',
            'user'  => $user,
        ]));
    }

    public function updateProfile()
    {
        $rules = [
            'name'  => 'required|min_length[3]|max_length[120]',
            'phone' => 'permit_empty|max_length[30]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $userId = (int) session()->get('user_id');
        $name   = trim((string) $this->request->getPost('name'));

        (new UserModel())->update($userId, [
            'name'  => $name,
            'phone' => trim((string) $this->request->getPost('phone')),
        ]);

        session()->set('user_name', $name);
        return redirect()->to('/profile')->with('success', 'Informasi profil berhasil diperbarui.');
    }

    public function updatePassword()
    {
        $rules = [
            'current_password' => 'required',
            'new_password'     => 'required|min_length[8]',
            'confirm_password' => 'required|matches[new_password]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->with('errors', $this->validator->getErrors());
        }

        $userId    = (int) session()->get('user_id');
        $userModel = new UserModel();
        $user      = $userModel->find($userId);

        if (! $user || ! password_verify((string) $this->request->getPost('current_password'), $user['password_hash'])) {
            return redirect()->back()->with('error', 'Password saat ini tidak sesuai.');
        }

        $userModel->update($userId, [
            'password_hash' => password_hash((string) $this->request->getPost('new_password'), PASSWORD_BCRYPT),
        ]);

        session()->regenerate(true);
        return redirect()->to('/profile')->with('success', 'Password berhasil diperbarui dan sesi diamankan ulang.');
    }
}
