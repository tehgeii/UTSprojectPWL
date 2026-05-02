<?php

namespace App\Controllers;

class Services extends BaseController
{
    /**
     * Halaman Layanan - Hanya untuk Admin (sudah login)
     */
    public function index()
    {
        $data = [
            'title'     => 'Layanan - Web Profile UDINUS',
            'page'      => 'services',
            'user'      => $this->getUserData(),
            'content'   => 'services/index',
            'services'  => [
                [
                    'icon'  => 'fa-laptop-code',
                    'title' => 'Pemrograman Web',
                    'desc'  => 'Pengembangan aplikasi web modern menggunakan framework terbaru.'
                ],
                [
                    'icon'  => 'fa-mobile-alt',
                    'title' => 'Mobile App',
                    'desc'  => 'Pengembangan aplikasi mobile untuk Android dan iOS.'
                ],
                [
                    'icon'  => 'fa-database',
                    'title' => 'Database Management',
                    'desc'  => 'Desain dan manajemen database yang efisien dan aman.'
                ]
            ]
        ];

        return view('layout', $data);
    }
}