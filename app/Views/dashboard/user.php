<!DOCTYPE html>
<html>
<head>
    <title>Dashboard User</title>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    <style>
        body {
            background-color: #f4f6f9;
        }
        .card-hover:hover {
            transform: scale(1.03);
            transition: 0.3s;
        }
    </style>
</head>
<body>

<div class="container mt-5">

    <!-- Header -->
    <div class="card shadow mb-4">
        <div class="card-body d-flex justify-content-between align-items-center">
            <div>
                <h4>📚 Dashboard User</h4>
                <small>Selamat datang, <strong><?= session()->get('nama'); ?></strong></small>
            </div>
            <a href="/logout" class="btn btn-danger">
                <i class="bi bi-box-arrow-right"></i> Logout
            </a>
        </div>
    </div>

    <!-- Menu -->
    <div class="row">

        <!-- Pinjam Buku -->
        <div class="col-md-6 mb-4">
            <div class="card shadow card-hover">
                <div class="card-body text-center">
                    <i class="bi bi-journal-plus display-4 text-primary"></i>
                    <h5 class="mt-3">Pinjam Buku</h5>
                    <p class="text-muted">Ajukan peminjaman buku.</p>
                    <a href="/transaksi/tambah" class="btn btn-primary">
                        Pinjam Sekarang
                    </a>
                </div>
            </div>
        </div>

        <!-- Riwayat Pinjam -->
        <div class="col-md-6 mb-4">
            <div class="card shadow card-hover">
                <div class="card-body text-center">
                    <i class="bi bi-clock-history display-4 text-success"></i>
                    <h5 class="mt-3">Riwayat Peminjaman</h5>
                    <p class="text-muted">Lihat status buku yang dipinjam.</p>
                    <a href="/transaksi" class="btn btn-success">
                        Lihat Riwayat
                    </a>
                </div>
            </div>
        </div>

                    <div class="card shadow mt-4">
            <div class="card-body">

            <h5>📖 Katalog Buku</h5>

            <form method="get" class="row mb-3">
            <div class="col-md-4">
            <input type="text" name="keyword" class="form-control" placeholder="Cari judul...">
            </div>

            <div class="col-md-4">
            <select name="kategori" class="form-control">
            <option value="">Semua Kategori</option>
            <?php foreach ($kategoriList as $k): ?>
            <option value="<?= $k['kategori']; ?>">
            <?= $k['kategori']; ?>
            </option>
            <?php endforeach; ?>
            </select>
            </div>

            <div class="col-md-4">
            <button class="btn btn-primary">Cari</button>
            </div>
            </form>

            <div class="row">
            <?php foreach ($buku as $b): ?>
            <div class="col-md-3 mb-4">
            <div class="card h-100 shadow-sm">

            <?php if ($b['cover']): ?>
            <img src="/uploads/<?= $b['cover']; ?>" 
            style="height:200px; object-fit:cover;" 
            class="card-img-top">
            <?php endif; ?>

            <div class="card-body">
            <h6><?= $b['judul']; ?></h6>
            <small><?= $b['penulis']; ?></small><br>
            <small class="text-muted"><?= $b['kategori']; ?></small>
            <p class="mt-2">
            <?php if ($b['stok'] > 0): ?>
            <span class="badge bg-success"><?= $b['stok']; ?> tersedia</span>
            <?php else: ?>
            <span class="badge bg-danger">Habis</span>
            <?php endif; ?>
            </p>
            </div>

            </div>
            </div>
            <?php endforeach; ?>
            </div>

            </div>
            </div>

    </div>

</div>

</body>
</html>
