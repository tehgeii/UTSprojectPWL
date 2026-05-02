<?php

namespace App\Controllers;

class UserController extends BaseController
{
    /**
     * Profile User - Hanya untuk User (Non-Admin)
     */
    public function profile()
    {
        $user = $this->getUserData();
        
        $data = [
            'title'     => 'Profile Saya - UDINUS',
            'page'      => 'profile',
            'user'      => $user,
            'content'   => 'user/profile',
            'biodata'   => [
                'nim'       => 'A11.2023.12345',
                'jurusan'   => 'Teknik Informatika',
                'angkatan'  => '2023',
                'alamat'    => 'Semarang, Indonesia'
            ]
        ];

        return view('layout', $data);
    }
}