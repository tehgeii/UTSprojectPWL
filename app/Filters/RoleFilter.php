<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class RoleFilter implements FilterInterface
{
    /**
     * Filter untuk memeriksa role spesifik
     * Arguments: 'admin' atau 'user'
     */
    public function before(RequestInterface $request, $arguments = null)
    {
        $session = session();
        $userData = $session->get('user_data');
        
        // Pastikan sudah login
        if (!$session->get('logged_in') || !$userData) {
            return redirect()->to('login')
                           ->with('error', 'Silakan login terlebih dahulu.');
        }
        
        // Cek role yang diizinkan dari arguments
        if ($arguments !== null) {
            $allowedRoles = is_array($arguments) ? $arguments : [$arguments];
            
            if (!in_array($userData['role'], $allowedRoles)) {
                // Jika role tidak cocok, redirect sesuai role-nya
                if ($userData['role'] === 'admin') {
                    return redirect()->to('home')
                                   ->with('error', 'Anda tidak memiliki akses ke halaman tersebut.');
                } else {
                    return redirect()->to('home')
                                   ->with('error', 'Halaman khusus admin. Anda tidak memiliki izin.');
                }
            }
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // Do nothing
    }
}