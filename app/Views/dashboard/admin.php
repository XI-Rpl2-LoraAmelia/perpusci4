<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Admin</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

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

<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container">
        <a class="navbar-brand" href="#">Lora || Perpustakaan</a>

        <div>
            <a href="/dashboard" class="btn btn-light btn-sm">Dashboard</a>
            <a href="/buku" class="btn btn-light btn-sm">Buku</a>
            <a href="/anggota" class="btn btn-light btn-sm">Anggota</a>
            <a href="/transaksi" class="btn btn-light btn-sm">Transaksi</a>
            <a href="/logout" class="btn btn-danger btn-sm">Logout</a>
        </div>
    </div>
</nav>

<div class="container mt-4">

    <!-- Welcome -->
    <div class="card shadow mb-4">
        <div class="card-body text-center">
            <h4>Selamat Datang Admin 👋</h4>
            <p class="text-muted">Kelola sistem perpustakaan dengan mudah</p>
        </div>
    </div>

    <!-- KATALOG ADMIN -->
    <div class="card shadow">
        <div class="card-body">

            <h5 class="mb-3">📖 Katalog Buku Perpustakaan</h5>

            <!-- Search & Filter -->
            <form method="get" class="row mb-4">
                <div class="col-md-4">
                    <input type="text" 
                           name="keyword" 
                           class="form-control"
                           placeholder="Cari judul buku..."
                           value="<?= $_GET['keyword'] ?? '' ?>">
                </div>

                <div class="col-md-4">
                    <select name="kategori" class="form-control">
                        <option value="">-- Semua Kategori --</option>
                        <?php foreach ($kategoriList as $k): ?>
                            <option value="<?= $k['kategori']; ?>"
                                <?= (isset($_GET['kategori']) && $_GET['kategori'] == $k['kategori']) ? 'selected' : '' ?>>
                                <?= $k['kategori']; ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="col-md-4">
                    <button class="btn btn-primary">🔎 Cari</button>
                </div>
            </form>

            <!-- Grid Buku -->
            <div class="row">
                <?php foreach ($buku as $b): ?>
                    <div class="col-md-3 mb-4">
                        <div class="card h-100 shadow-sm card-hover">

                            <?php if (!empty($b['cover'])): ?>
                                <img src="/uploads/<?= $b['cover']; ?>" 
                                     class="card-img-top"
                                     style="height:200px; object-fit:cover;">
                            <?php else: ?>
                                <img src="https://via.placeholder.com/300x200?text=No+Cover"
                                     class="card-img-top">
                            <?php endif; ?>

                            <div class="card-body">
                                <h6><?= $b['judul']; ?></h6>
                                <small><?= $b['penulis']; ?></small><br>
                                <small class="text-muted"><?= $b['kategori']; ?></small>

                                <p class="mt-2">
                                    <?php if ($b['stok'] > 0): ?>
                                        <span class="badge bg-success">
                                            <?= $b['stok']; ?> tersedia
                                        </span>
                                    <?php else: ?>
                                        <span class="badge bg-danger">
                                            Habis
                                        </span>
                                    <?php endif; ?>
                                </p>
                            </div>

                            <div class="card-footer text-center">
                                <a href="/buku/edit/<?= $b['id']; ?>" 
                                   class="btn btn-warning btn-sm">
                                   Edit
                                </a>

                                <a href="/buku/hapus/<?= $b['id']; ?>" 
                                   class="btn btn-danger btn-sm"
                                   onclick="return confirm('Yakin hapus buku ini?')">
                                   Hapus
                                </a>
                            </div>

                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

        </div>
    </div>

</div>

</body>
</html>
