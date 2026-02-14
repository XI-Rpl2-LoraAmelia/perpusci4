<!DOCTYPE html>
<html>
<head>
    <title>Edit Anggota</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">
    <div class="card shadow">
        <div class="card-header bg-warning">
            Edit Anggota
        </div>

        <div class="card-body">
            <form action="/anggota/update/<?= $anggota['id']; ?>" method="post">

                <div class="mb-3">
                    <label>Nama</label>
                    <input type="text" name="nama" class="form-control"
                           value="<?= $anggota['nama']; ?>" required>
                </div>

                <div class="mb-3">
                    <label>Username</label>
                    <input type="text" name="username" class="form-control"
                           value="<?= $anggota['username']; ?>" required>
                </div>


                <button class="btn btn-success">Update</button>
                <a href="/anggota" class="btn btn-secondary">Kembali</a>

            </form>
        </div>
    </div>
</div>

</body>
</html>
