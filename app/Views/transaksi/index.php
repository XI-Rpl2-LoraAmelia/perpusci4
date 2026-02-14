<!DOCTYPE html>
<html>
<head>
    <title>Data Transaksi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">

    <h2 class="mb-4">📚 Data Transaksi</h2>

    <a href="/transaksi/tambah" class="btn btn-success mb-3">+ Pinjam Buku</a>

    <table class="table table-bordered table-striped">
        <thead class="table-primary">
            <tr>
                <th>ID</th>
                <th>User</th>
                <th>Buku</th>
                <th>Status</th>
                <th>Denda</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>

        <?php foreach ($transaksi as $t): ?>
            <tr>
                <td><?= $t['id']; ?></td>
                <td><?= $t['user_id']; ?></td>
                <td><?= $t['buku_id']; ?></td>
                <td>
                    <?php if ($t['status'] == 'pinjam'): ?>
                        <span class="badge bg-warning">Dipinjam</span>
                    <?php else: ?>
                        <span class="badge bg-success">Kembali</span>
                    <?php endif; ?>
                </td>
                <td>Rp <?= number_format($t['denda']); ?></td>
                <td>
                    <?php if ($t['status'] == 'pinjam'): ?>
                        <a href="/transaksi/kembali/<?= $t['id']; ?>" 
                           class="btn btn-danger btn-sm">
                           Kembalikan
                        </a>
                    <?php endif; ?>
                </td>
            </tr>
        <?php endforeach; ?>

        </tbody>
    </table>
    <a href="/dashboard"  class="btn btn-secondary mb-3">
                        ← Kembali
            </a>
</div>

</body>
</html>
