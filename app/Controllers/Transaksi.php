<?php

namespace App\Controllers;

use App\Models\TransaksiModel;
use App\Models\BukuModel;

class Transaksi extends BaseController
{
    public function index()
    {
        $model = new TransaksiModel();
        $data['transaksi'] = $model->findAll();

        return view('transaksi/index', $data);
    }

    public function tambah()
    {
        $bukuModel = new BukuModel();
        $data['buku'] = $bukuModel->findAll();

        return view('transaksi/tambah', $data);
    }

    public function simpan()
    {
        $model = new TransaksiModel();
        $bukuModel = new BukuModel();

        $buku = $bukuModel->find($this->request->getPost('buku_id'));

        // Cek stok
        if ($buku['stok'] <= 0) {
            return redirect()->back()->with('error', 'Stok buku habis!');
        }

        $model->save([
            'user_id'      => session()->get('id'),
            'buku_id'      => $this->request->getPost('buku_id'),
            'tgl_pinjam'   => $this->request->getPost('tgl_pinjam'),
            'tgl_kembali'  => $this->request->getPost('tgl_kembali'),
            'status'       => 'pinjam',
            'denda'        => 0
        ]);

        // Kurangi stok buku
        $bukuModel->update($this->request->getPost('buku_id'), [
            'stok' => $buku['stok'] - 1
        ]);

        return redirect()->to('/transaksi');
    }

    public function kembali($id)
    {
        $transaksiModel = new TransaksiModel();
        $bukuModel = new BukuModel();

        $transaksi = $transaksiModel->find($id);

        // Jika sudah kembali, jangan proses lagi
        if ($transaksi['status'] == 'kembali') {
            return redirect()->to('/transaksi');
        }

        // Tambah stok kembali
        $buku = $bukuModel->find($transaksi['buku_id']);
        $bukuModel->update($transaksi['buku_id'], [
            'stok' => $buku['stok'] + 1
        ]);

        // =====================
        // HITUNG DENDA OTOMATIS
        // =====================

        $today = strtotime(date('Y-m-d'));
        $batas = strtotime($transaksi['tgl_kembali']);

        $denda = 0;

        if ($today > $batas) {
            $selisih = floor(($today - $batas) / (60 * 60 * 24));
            $denda = $selisih * 1000; // denda 1000 per hari
        }

        // Update transaksi
        $transaksiModel->update($id, [
            'status' => 'kembali',
            'denda'  => $denda
        ]);

        return redirect()->to('/transaksi');
    }
}
