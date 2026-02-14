<!DOCTYPE html>
<html>
<head>
    <title>Data Anggota</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">

    <div class="card shadow">
        <div class="card-header bg-success text-white">
            👥 Data Anggota
        </div>

        <div class="card-body">

            <a href="/anggota/tambah" class="btn btn-primary mb-3">
                + Tambah Anggota
            </a>
           

            <table class="table table-bordered table-striped">
                <thead class="table-success">
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>Username</th>
                        <th>Role</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>

                <?php $no=1; foreach($anggota as $a): ?>
                    <tr>
                        <td><?= $no++; ?></td>
                        <td><?= $a['nama']; ?></td>
                        <td><?= $a['username']; ?></td>
                        <td>
                            <?php if($a['role']=='admin'): ?>
                                <span class="badge bg-danger">Admin</span>
                            <?php else: ?>
                                <span class="badge bg-primary">User</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <a href="/anggota/edit/<?= $a['id']; ?>" class="btn btn-warning btn-sm">Edit</a>
                            <a href="/anggota/hapus/<?= $a['id']; ?>" class="btn btn-danger btn-sm"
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
