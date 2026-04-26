<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;

class Auth extends BaseController
{
    public function login()
    {
        return view('admin/login');
    }

    public function doLogin()
    {
        $model = new \App\Models\AdminModel();

        $user = $this->request->getPost('username');
        $pass = $this->request->getPost('password');

        $admin = $model->where('username', $user)->first();

        if ($admin && $admin['password'] === $pass) {

            session()->set([
                'admin' => true,
                'username' => $admin['username']
            ]);

            return redirect()->to('/adm/dashboard');
        }

        return redirect()->back()->with('error', 'Login gagal');
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/adm');
    }
}