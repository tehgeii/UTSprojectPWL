<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

class Auth extends BaseConfig
{
    /**
     * Data user statis untuk login
     * Format: username => [password, role]
     */
    public array $users = [
        'admin' => [
            'password' => 'admin123',      // Password statis
            'role'     => 'admin',
            'name'     => 'Administrator',
            'email'    => 'admin@udinus.ac.id'
        ],
        'mahasiswa' => [
            'password' => 'mhs123',
            'role'     => 'user',
            'name'     => 'Mahasiswa A11.4404',
            'email'    => 'mahasiswa@udinus.ac.id'
        ],
        'Dafi' => [
            'password' => '123',
            'role'     => 'admin',
            'name'     => 'Mahasiswa A11.4404',
            'email'    => 'mahasiswa@udinus.ac.id'
        ]
    ];

    /**
     * Session key untuk menyimpan data login
     */
    public string $sessionKey = 'logged_in';
    
    /**
     * Session key untuk menyimpan data user
     */
    public string $userSessionKey = 'user_data';
}