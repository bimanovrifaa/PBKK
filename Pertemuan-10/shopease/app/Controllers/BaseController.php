<?php

namespace App\Controllers;

use App\Models\CartItemModel;
use CodeIgniter\Controller;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

abstract class BaseController extends Controller
{
    protected $request;
    protected $helpers = ['form', 'url', 'shopease'];

    public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger)
    {
        parent::initController($request, $response, $logger);
    }

    protected function sharedViewData(array $extra = []): array
    {
        $cartCount = 0;
        if (session()->get('isLoggedIn') && session()->get('user_role') === 'customer') {
            $cartCount = (new CartItemModel())->countUserCartQuantity((int) session()->get('user_id'));
        }

        return array_merge([
            'cartCount' => $cartCount,
            'currentUser' => session()->get('isLoggedIn') ? [
                'id'    => (int) session()->get('user_id'),
                'name'  => (string) session()->get('user_name'),
                'email' => (string) session()->get('user_email'),
                'role'  => (string) session()->get('user_role'),
            ] : null,
        ], $extra);
    }
}
