<?php

namespace App\Controllers;

use Config\Auth;

class AuthController extends BaseController
{
    protected $authConfig;

    public function __construct()
    {
        $this->authConfig = new Auth();
    }

    public function login()
    {
        $data = [
            'title' => 'Login - UDINUS Web Profile'
        ];
        
        return view('auth/login', $data);
    }

    public function doLogin()
    {
        $username = $this->request->getPost('username');
        $password = $this->request->getPost('password');

        if (empty($username) || empty($password)) {
            return redirect()->back()
                           ->with('error', 'Username dan password wajib diisi!')
                           ->withInput();
        }

        $users = $this->authConfig->users;

        if (!isset($users[$username])) {
            return redirect()->back()
                           ->with('error', 'Username tidak ditemukan!')
                           ->withInput();
        }

        $user = $users[$username];

        if ($password !== $user['password']) {
            return redirect()->back()
                           ->with('error', 'Password salah!')
                           ->withInput();
        }

        // Login berhasil - simpan ke session
        $session = session();
        $session->set([
            'logged_in' => true,
            'user_data' => [
                'username' => $username,
                'name'     => $user['name'],
                'role'     => $user['role'],
                'email'    => $user['email']
            ]
        ]);

        // Redirect berdasarkan role
        if ($user['role'] === 'admin') {
            return redirect()->to('home')
                            ->with('success', 'Selamat datang Admin, ' . $user['name'] . '!');
        } else {
            return redirect()->to('home')
                            ->with('success', 'Selamat datang, ' . $user['name'] . '!');
        }
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('login')
                        ->with('success', 'Anda telah berhasil logout.');
    }
}