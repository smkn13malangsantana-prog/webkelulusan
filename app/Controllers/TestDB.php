<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class TestDB extends BaseController
{
    public function index()
    {
        $db = \Config\Database::connect();
        echo "Koneksi database berhasil!";
    }
}