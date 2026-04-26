<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\SiswaModel;

class Dashboard extends BaseController
{
    public function index()
    {
        if (!session()->get('admin')) {
            return redirect()->to('/adm');
        }

        $model = new \App\Models\SiswaModel();

        $data = [
            'total' => $model->countAll(),
            'sudah' => $model->where('sudah_cek', 1)->countAllResults(),
            'belum' => $model->where('sudah_cek', 0)->countAllResults(),
            'siswa' => $model->findAll()
        ];

        return view('admin/dashboard', $data);
    }
}