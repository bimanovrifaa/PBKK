<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

/**
 * GuestFilter: Mencegah pengguna yang sudah login membuka kembali halaman /login atau /register.
 */
class GuestFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        if (session()->get('isLoggedIn')) {
            $role = (string) session()->get('user_role');
            $dest = match ($role) {
                'administrator' => '/admin/dashboard',
                'operator'      => '/operator/dashboard',
                default         => '/customer/dashboard',
            };

            return redirect()->to($dest);
        }

        return null;
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        return null;
    }
}
