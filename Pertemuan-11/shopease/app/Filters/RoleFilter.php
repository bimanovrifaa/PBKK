<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

/**
 * RoleFilter: Membatasi akses rute berdasarkan role pengguna (RBAC).
 * Contoh penggunaan di Routes.php: ['filter' => 'role:administrator,operator']
 */
class RoleFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $session = session();

        if (! $session->get('isLoggedIn')) {
            return redirect()->to('/login')->with('error', 'Silakan login terlebih dahulu.');
        }

        if (! empty($arguments)) {
            $userRole = (string) $session->get('user_role');
            if (! in_array($userRole, $arguments, true)) {
                return redirect()->to('/')->with('error', 'Akses ditolak: peran (' . $userRole . ') tidak memiliki izin ke halaman tersebut.');
            }
        }

        return null;
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        return null;
    }
}
