<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class AuthFilter implements FilterInterface
{
    /**
     * Cek apakah user sudah login (untuk semua role)
     */
    public function before(RequestInterface $request, $arguments = null)
    {
        $session = session();
        
        // Jika belum login, redirect ke login
        if (!$session->get('logged_in')) {
            return redirect()->to('login')
                           ->with('error', 'Silakan login terlebih dahulu.');
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // Do nothing
    }
}