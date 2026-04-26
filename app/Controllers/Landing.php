<?php

namespace App\Controllers;

use App\Models\SiswaModel;

class Landing extends BaseController
{
    public function index()
    {
        $data = [
            'target_time' => '2026-04-26 21:09:00' // bisa nanti diganti admin
        ];

        return view('landing/index', $data);
    }

    public function cek()
    {
        $model = new \App\Models\SiswaModel();

        $nisn = $this->request->getPost('nisn');
        $tanggal_lahir = $this->request->getPost('tanggal_lahir');

        $siswa = $model
            ->where('nisn', $nisn)
            ->where('tanggal_lahir', $tanggal_lahir)
            ->first();

        if ($siswa) {

            $model->update($siswa['id'], ['sudah_cek' => 1]);

            return view('landing/hasil', [
                'siswa' => $siswa
            ]);

        } else {
            return redirect()->back()->with('error', 'Data tidak ditemukan');
        }
    }
}