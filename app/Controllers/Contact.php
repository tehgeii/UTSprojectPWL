<?php

namespace App\Controllers;

class Contact extends BaseController
{
    /**
     * Halaman Kontak - Hanya untuk Admin (sudah login)
     */
    public function index()
    {
        $data = [
            'title'     => 'Kontak - Web Profile UDINUS',
            'page'      => 'contact',
            'user'      => $this->getUserData(),
            'content'   => 'contact/index',
            'contact_info' => [
                'alamat'    => 'Jl. Imam Bonjol No.207, Semarang',
                'telepon'   => '(024) 3575915, 3575916',
                'email'     => 'info@udinus.ac.id',
                'website'   => 'www.dinus.ac.id'
            ]
        ];

        return view('layout', $data);
    }
}