<?php

namespace App\Controllers;

class About extends BaseController
{
    /**
     * Halaman Tentang Kami - Hanya untuk Admin (sudah login)
     */
    public function index()
    {
        $data = [
            'title'     => 'Tentang Kami - Web Profile UDINUS',
            'page'      => 'about',
            'user'      => $this->getUserData(),
            'content'   => 'about/index'
        ];

        return view('layout', $data);
    }
}