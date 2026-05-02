<?php

namespace App\Controllers;

class AdminController extends BaseController
{
    /**
     * Dashboard Admin - Hanya untuk Admin
     */
    public function dashboard()
    {
        $data = [
            'title'     => 'Dashboard Admin - UDINUS',
            'page'      => 'admin-dashboard',
            'user'      => $this->getUserData(),
            'content'   => 'admin/dashboard',
            'total_users' => 3,
            'total_visits' => 1250
        ];

        return view('layout', $data);
    }

    /**
     * Manajemen User - Hanya untuk Admin
     */
    public function users()
    {
        $authConfig = new \Config\Auth();
        
        $data = [
            'title'     => 'Manajemen User - UDINUS',
            'page'      => 'admin-users',
            'user'      => $this->getUserData(),
            'content'   => 'admin/users',
            'users'     => $authConfig->users
        ];

        return view('layout', $data);
    }

    /**
     * Pengaturan - Hanya untuk Admin
     */
    public function settings()
    {
        $data = [
            'title'     => 'Pengaturan - UDINUS',
            'page'      => 'admin-settings',
            'user'      => $this->getUserData(),
            'content'   => 'admin/settings'
        ];

        return view('layout', $data);
    }
}