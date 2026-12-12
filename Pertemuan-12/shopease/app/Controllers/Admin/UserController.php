<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\UserModel;

class UserController extends BaseController
{
    public function index(): string
    {
        $users = (new UserModel())->orderBy('created_at', 'DESC')->findAll();

        return view('admin/users/index', $this->sharedViewData([
            'title' => 'Manajemen Pengguna & RBAC — Admin ShopEase',
            'users' => $users,
        ]));
    }

    public function updateRole(int $id)
    {
        if ($id === (int) session()->get('user_id')) {
            return redirect()->to('/admin/users')->with('error', 'Anda tidak dapat mengubah role akun Anda sendiri.');
        }

        $role = (string) $this->request->getPost('role');
        if (! in_array($role, ['customer', 'operator', 'administrator'], true)) {
            return redirect()->to('/admin/users')->with('error', 'Role tidak valid.');
        }

        (new UserModel())->update($id, ['role' => $role]);
        return redirect()->to('/admin/users')->with('success', 'Role pengguna diperbarui menjadi ' . $role . '.');
    }

    public function toggleActive(int $id)
    {
        if ($id === (int) session()->get('user_id')) {
            return redirect()->to('/admin/users')->with('error', 'Anda tidak dapat menonaktifkan akun Anda sendiri.');
        }

        $model = new UserModel();
        $user  = $model->find($id);
        if (! $user) {
            return redirect()->to('/admin/users')->with('error', 'Pengguna tidak ditemukan.');
        }

        $next = (int) $user['is_active'] === 1 ? 0 : 1;
        $model->update($id, ['is_active' => $next]);

        return redirect()->to('/admin/users')
            ->with('success', $next === 1 ? 'Akun ' . $user['email'] . ' diaktifkan kembali.' : 'Akun ' . $user['email'] . ' dibekukan.');
    }
}
