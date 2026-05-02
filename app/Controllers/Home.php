<?php

namespace App\Controllers;

class Home extends BaseController
{
    /**
     * Halaman Beranda - Hanya untuk Admin (sudah login)
     */
    public function index()
    {
        $data = [
            'title'     => 'Beranda - Web Profile UDINUS',
            'page'      => 'home',
            'user'      => $this->getUserData(),
            'content'   => 'home/index'
        ];

        return view('layout', $data);
    }
}