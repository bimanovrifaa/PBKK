<?php

namespace App\Controllers;

use App\Models\ActivityLogModel;
use App\Models\BookingModel;
use App\Models\ETicketModel;
use App\Models\EventCategoryModel;
use App\Models\RoleModel;
use App\Models\UserModel;
use App\Services\BookingService;
use App\Services\ReportService;

class DashboardController extends BaseController
{
    public function customer()
    {
        (new BookingService())->expireOverdueBookings();

        $userId   = (int) session()->get('user_id');
        $bookings = (new BookingModel())->getCustomerBookings($userId);
        $tickets  = (new ETicketModel())->getCustomerTickets($userId);

        return view('customer/dashboard', [
            'title'         => 'Dashboard Customer – TIKETIN',
            'bookings'      => array_slice($bookings, 0, 5),
            'tickets'       => array_slice($tickets, 0, 4),
            'totalBookings' => count($bookings),
            'totalTickets'  => count($tickets),
            'paidBookings'  => count(array_filter($bookings, fn($b) => $b['status'] === 'paid')),
        ]);
    }

    public function admin()
    {
        (new BookingService())->expireOverdueBookings();

        $role        = (string) session()->get('user_role');
        $organizerId = $role === 'organizer' ? (int) session()->get('user_id') : null;
        $stats       = (new ReportService())->getDashboardStats($organizerId);

        return view('admin/dashboard', [
            'title' => ($role === 'super_admin' ? 'Dashboard Super Admin' : 'Dashboard Event Organizer') . ' – TIKETIN',
            'stats' => $stats,
        ]);
    }

    // --- Super Admin: Users CRUD ---

    public function users()
    {
        $roleFilter = $this->request->getGet('role');
        $search     = $this->request->getGet('q');

        return view('admin/users/index', [
            'title'      => 'Kelola Pengguna – TIKETIN',
            'users'      => (new UserModel())->getAllWithRoles($roleFilter, $search),
            'roles'      => (new RoleModel())->findAll(),
            'roleFilter' => $roleFilter,
            'search'     => $search,
        ]);
    }

    public function storeUser()
    {
        $rules = [
            'name'     => 'required|min_length[3]|max_length[120]',
            'email'    => 'required|valid_email|is_unique[users.email]',
            'role_id'  => 'required|integer',
            'password' => 'required|min_length[6]',
        ];
        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        (new UserModel())->insert([
            'role_id'  => (int) $this->request->getPost('role_id'),
            'name'     => trim((string) $this->request->getPost('name')),
            'email'    => strtolower(trim((string) $this->request->getPost('email'))),
            'phone'    => trim((string) $this->request->getPost('phone')),
            'password' => password_hash((string) $this->request->getPost('password'), PASSWORD_BCRYPT),
            'status'   => $this->request->getPost('status') ?: 'active',
        ]);

        ActivityLogModel::record((int) session()->get('user_id'), 'user_created', 'Menambahkan pengguna baru: ' . $this->request->getPost('email'));

        return redirect()->to('/admin/users')->with('success', 'Pengguna baru berhasil ditambahkan.');
    }

    public function toggleUserStatus(int $id)
    {
        if ($id === (int) session()->get('user_id')) {
            return redirect()->to('/admin/users')->with('error', 'Anda tidak dapat menonaktifkan akun sendiri.');
        }

        $model = new UserModel();
        $user  = $model->find($id);
        if (! $user) {
            return redirect()->to('/admin/users')->with('error', 'Pengguna tidak ditemukan.');
        }

        $nextStatus = $user['status'] === 'active' ? 'inactive' : 'active';
        $model->update($id, ['status' => $nextStatus]);
        ActivityLogModel::record((int) session()->get('user_id'), 'user_status_changed', "Status akun {$user['email']} diubah menjadi {$nextStatus}.");

        return redirect()->to('/admin/users')->with('success', "Status akun {$user['name']} berhasil diubah menjadi {$nextStatus}.");
    }

    public function deleteUser(int $id)
    {
        if ($id === (int) session()->get('user_id')) {
            return redirect()->to('/admin/users')->with('error', 'Anda tidak dapat menghapus akun sendiri.');
        }

        (new UserModel())->delete($id);
        return redirect()->to('/admin/users')->with('success', 'Pengguna berhasil dihapus.');
    }

    // --- Super Admin: Event Categories CRUD ---

    public function categories()
    {
        return view('admin/categories/index', [
            'title'      => 'Kategori Acara – TIKETIN',
            'categories' => (new EventCategoryModel())->findAll(),
        ]);
    }

    public function storeCategory()
    {
        $name = trim((string) $this->request->getPost('category_name'));
        if ($name === '') {
            return redirect()->back()->with('error', 'Nama kategori wajib diisi.');
        }

        (new EventCategoryModel())->insert([
            'category_name' => $name,
            'slug'          => url_title($name, '-', true),
            'description'   => trim((string) $this->request->getPost('description')),
            'icon'          => trim((string) $this->request->getPost('icon')) ?: 'bi-calendar-event',
        ]);

        return redirect()->to('/admin/categories')->with('success', 'Kategori acara berhasil ditambahkan.');
    }

    public function deleteCategory(int $id)
    {
        (new EventCategoryModel())->delete($id);
        return redirect()->to('/admin/categories')->with('success', 'Kategori acara berhasil dihapus.');
    }

    // --- Admin Settings & Audit Logs ---

    public function settings()
    {
        $logs = db_connect()->table('activity_logs')
            ->select('activity_logs.*, users.name as user_name, users.email as user_email')
            ->join('users', 'users.id = activity_logs.user_id', 'left')
            ->orderBy('activity_logs.created_at', 'DESC')
            ->limit(40)
            ->get()
            ->getResultArray();

        return view('admin/settings', [
            'title'         => 'Pengaturan & Audit Log – TIKETIN',
            'logs'          => $logs,
            'expiryMinutes' => env('tiketin.bookingExpiryMinutes') ?: 15,
            'adminFee'      => env('tiketin.adminFee') ?: 5000,
        ]);
    }
}
