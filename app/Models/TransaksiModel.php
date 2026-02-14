<?php

namespace App\Models;

use CodeIgniter\Model;

class TransaksiModel extends Model
{
    protected $table      = 'transaksi';
    protected $primaryKey = 'id';

    protected $allowedFields = [
        'user_id',
        'buku_id',
        'tgl_pinjam',
        'tgl_kembali',
        'status',
        'denda' // 🔥 TAMBAHKAN INI
    ];

    protected $useTimestamps = false;
}
