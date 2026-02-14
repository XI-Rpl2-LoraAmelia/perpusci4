<?php

namespace App\Controllers;

use App\Models\UserModel;

class Anggota extends BaseController
{
    public function index()
    {
        // Cek login admin
        if (!session()->get('login') || session()->get('role') != 'admin') {
            return redirect()->to('/login');
        }

        $model = new UserModel();

        // Ambil hanya role user
        $data['anggota'] = $model
                            ->where('role','user')
                            ->findAll();

        return view('anggota/index', $data);
    }

    public function tambah()
    {
        return view('anggota/tambah');
    }

    public function simpan()
    {
        $model = new UserModel();

        $password = password_hash(
            $this->request->getPost('password'),
            PASSWORD_DEFAULT
        );

        $model->save([
            'nama'     => $this->request->getPost('nama'),
            'username' => $this->request->getPost('username'),
            'password' => $password,
            'role'     => 'user'
        ]);

        return redirect()->to('/anggota');
    }

    public function edit($id)
    {
        $model = new UserModel();

        $data['anggota'] = $model->find($id);

        return view('anggota/edit', $data);
    }

    public function update($id)
    {
        $model = new UserModel();

        // Kalau password diisi → update
        if ($this->request->getPost('password')) {

            $password = password_hash(
                $this->request->getPost('password'),
                PASSWORD_DEFAULT
            );

            $model->update($id, [
                'nama'     => $this->request->getPost('nama'),
                'username' => $this->request->getPost('username'),
                'password' => $password,
            ]);

        } else {

            // Kalau kosong → tidak ganti password
            $model->update($id, [
                'nama'     => $this->request->getPost('nama'),
                'username' => $this->request->getPost('username'),
            ]);
        }

        return redirect()->to('/anggota');
    }

    public function hapus($id)
    {
        $model = new UserModel();

        $model->delete($id);

        return redirect()->to('/anggota');
    }
}
