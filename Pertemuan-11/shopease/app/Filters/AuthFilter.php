<?php

namespace App\Filters;

use App\Models\UserModel;
use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

/**
 * AuthFilter: Memastikan pengguna sudah login dan akunnya masih aktif.
 */
class AuthFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $session = session();

        if (! $session->get('isLoggedIn')) {
            return redirect()->to('/login')->with('error', 'Silakan login terlebih dahulu untuk mengakses halaman tersebut.');
        }

        // Pastikan akun belum dibekukan (is_active = 0) oleh administrator
        $user = (new UserModel())->find((int) $session->get('user_id'));
        if (! $user || ! (int) $user['is_active']) {
            $session->destroy();
            return redirect()->to('/login')->with('error', 'Akun Anda sedang dinonaktifkan. Hubungi administrator.');
        }

        // Sinkronkan role terbaru jika diubah oleh admin saat sesi aktif
        $session->set('user_role', $user['role']);

        return null;
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        return null;
    }
}
