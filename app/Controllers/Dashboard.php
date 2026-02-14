<?php

namespace App\Controllers;

use App\Models\BukuModel;

class Dashboard extends BaseController
{
    public function index()
    {
        if (!session()->get('login')) {
            return redirect()->to('/login');
        }

        $bukuModel = new BukuModel();

        $keyword  = $this->request->getGet('keyword');
        $kategori = $this->request->getGet('kategori');

        if ($keyword) {
            $bukuModel->like('judul', $keyword);
        }

        if ($kategori) {
            $bukuModel->where('kategori', $kategori);
        }

        $data['buku'] = $bukuModel->findAll();
        $data['kategoriList'] = $bukuModel->select('kategori')->distinct()->findAll();

        if (session()->get('role') == 'admin') {
            return view('dashboard/admin', $data);
        } else {
            return view('dashboard/user', $data);
        }
    }
}
