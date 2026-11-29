<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class RoleFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        // Jika belum login, redirect ke login (AuthFilter seharusnya sudah handle ini,
        // tapi double-check sebagai defense-in-depth)
        if (! session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        $role = (string) session()->get('role');
        $allowed = is_array($arguments) ? $arguments : [];

        if ($allowed !== [] && ! in_array($role, $allowed, true)) {
            // Kembalikan 403 Forbidden, bukan 404 Not Found
            // 403 lebih semantik untuk "autentikasi OK tapi tidak punya izin"
            $response = service('response');
            $response->setStatusCode(403);
            $response->setBody(view('errors/html/error_403', ['message' => 'Akses ditolak: peran "' . $role . '" tidak diizinkan.'], ['saveData' => false]));
            return $response;
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
    }
}

