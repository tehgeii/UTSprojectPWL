<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class GuestFilter implements FilterInterface
{
    /**
     * Filter untuk memeriksa apakah user belum login
     * Jika sudah login, redirect ke halaman home (tidak boleh akses login lagi)
     */
    public function before(RequestInterface $request, $arguments = null)
    {
        $session = session();
        
        // Jika sudah login, redirect ke home (tidak boleh akses halaman login)
        if ($session->get('logged_in')) {
            return redirect()->to('home');
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // Tidak ada aksi setelah request
    }
}