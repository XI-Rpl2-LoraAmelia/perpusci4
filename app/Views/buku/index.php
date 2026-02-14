<!DOCTYPE html>
<html>
<head>
    <title>Data Buku</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">

    <div class="card shadow">
        <div class="card-header bg-primary text-white">
            📚 Data Buku
        </div>

        <div class="card-body">

            <a href="/buku/tambah" class="btn btn-success mb-3">
                + Tambah Buku
            </a>

            <table class="table table-bordered table-striped">
                <thead class="table-primary">
                    <tr>
                        <th>No</th>
                        <th>Judul</th>
                        <th>Penulis</th>
                        <th>Penerbit</th>
                        <th>Tahun</th>
                        <th>Stok</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>

                <?php $no=1; foreach($buku as $b): ?>
                    <tr>
                        <td><?= $no++; ?></td>
                        <td><?= $b['judul']; ?></td>
                        <td><?= $b['penulis']; ?></td>
                        <td><?= $b['penerbit']; ?></td>
                        <td><?= $b['tahun']; ?></td>
                        <td>
                            <span class="badge bg-info">
                                <?= $b['stok']; ?>
                            </span>
                        </td>
                        <td>
                            <a href="/buku/edit/<?= $b['id']; ?>" class="btn btn-warning btn-sm">Edit</a>
                            <a href="/buku/hapus/<?= $b['id']; ?>" class="btn btn-danger btn-sm"
                               onclick="return confirm('Yakin hapus data?')">
                               Hapus
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>

                </tbody>
            </table>
            <a href="/dashboard"  class="btn btn-secondary mb-3">
                        ← Kembali
            </a>
        </div>
    </div>

</div>

</body>
</html>
