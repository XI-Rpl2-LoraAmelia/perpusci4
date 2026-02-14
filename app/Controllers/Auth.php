<?php

namespace App\Controllers;
use App\Models\UserModel;

class Auth extends BaseController
{
    public function login()
    {
        return view('auth/login');
    }

    public function prosesLogin()
    {
        $model = new UserModel();

        $user = $model->where('username', $this->request->getPost('username'))->first();

        if ($user && password_verify($this->request->getPost('password'), $user['password'])) {

            session()->set([
                'id' => $user['id'],
                'nama' => $user['nama'],
                'role' => $user['role'],
                'login' => true
            ]);

            return redirect()->to('/dashboard');

        } else {
            return redirect()->back()->with('error','Login gagal');
        }
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/login');
    }
}
