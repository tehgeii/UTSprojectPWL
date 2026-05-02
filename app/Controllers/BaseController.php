<?php

namespace App\Controllers;

use CodeIgniter\Controller;
use CodeIgniter\HTTP\CLIRequest;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

abstract class BaseController extends Controller
{
    protected $request;
    protected $helpers = ['url', 'form', 'html'];

    public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger)
    {
        parent::initController($request, $response, $logger);
        
        // Load session library
        $this->session = \Config\Services::session();
    }

    /**
     * Helper untuk mendapatkan data user yang sedang login
     */
    protected function getUserData()
    {
        return $this->session->get('user_data');
    }

    /**
     * Helper untuk mengecek apakah user sudah login
     */
    protected function isLoggedIn()
    {
        return $this->session->get('logged_in') === true;
    }
}