<?php

namespace App\Controllers;

use App\Models\BukuModel;

class Buku extends BaseController
{
    public function index()
    {
        $model = new BukuModel();
        $data['buku'] = $model->findAll();
        return view('buku/index', $data);
    }

    public function tambah()
    {
        return view('buku/tambah');
    }

    public function simpan()
    {
        $model = new BukuModel();

        $file = $this->request->getFile('cover');
        $namaCover = '';

        if ($file && $file->isValid() && !$file->hasMoved()) {
            $namaCover = $file->getRandomName();
            $file->move('uploads', $namaCover);
        }

        $model->save([
            'judul'     => $this->request->getPost('judul'),
            'penulis'   => $this->request->getPost('penulis'),
            'penerbit'  => $this->request->getPost('penerbit'),
            'kategori'  => $this->request->getPost('kategori'),
            'tahun'     => $this->request->getPost('tahun'),
            'stok'      => $this->request->getPost('stok'),
            'cover'     => $namaCover
        ]);

        return redirect()->to('/buku');
    }

    public function edit($id)
    {
        $model = new BukuModel();
        $data['buku'] = $model->find($id);
        return view('buku/edit', $data);
    }

    public function update($id)
    {
        $model = new BukuModel();

        $file = $this->request->getFile('cover');
        $namaCover = $this->request->getPost('cover_lama');

        if ($file && $file->isValid() && !$file->hasMoved()) {
            $namaCover = $file->getRandomName();
            $file->move('uploads', $namaCover);
        }

        $model->update($id, [
            'judul'     => $this->request->getPost('judul'),
            'penulis'   => $this->request->getPost('penulis'),
            'penerbit'  => $this->request->getPost('penerbit'),
            'kategori'  => $this->request->getPost('kategori'),
            'tahun'     => $this->request->getPost('tahun'),
            'stok'      => $this->request->getPost('stok'),
            'cover'     => $namaCover
        ]);

        return redirect()->to('/buku');
    }

    public function hapus($id)
    {
        $model = new BukuModel();
        $model->delete($id);
        return redirect()->to('/buku');
    }
}
