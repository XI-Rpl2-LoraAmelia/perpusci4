<!DOCTYPE html>
<html>
<head>
    <title>Edit Buku</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">
    <div class="card shadow">
        <div class="card-header bg-warning text-dark">
            Edit Buku
        </div>

        <div class="card-body">
            <form action="/buku/update/<?= $buku['id']; ?>" 
                  method="post" 
                  enctype="multipart/form-data">

                <!-- Hidden cover lama -->
                <input type="hidden" name="cover_lama" value="<?= $buku['cover']; ?>">

                <div class="mb-3">
                    <label class="form-label">Judul</label>
                    <input type="text" 
                           name="judul" 
                           class="form-control"
                           value="<?= $buku['judul']; ?>" 
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Penulis</label>
                    <input type="text" 
                           name="penulis" 
                           class="form-control"
                           value="<?= $buku['penulis']; ?>" 
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Penerbit</label>
                    <input type="text" 
                           name="penerbit" 
                           class="form-control"
                           value="<?= $buku['penerbit']; ?>" 
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Kategori</label>
                    <input type="text" 
                           name="kategori" 
                           class="form-control"
                           value="<?= $buku['kategori']; ?>" 
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Tahun</label>
                    <input type="number" 
                           name="tahun" 
                           class="form-control"
                           value="<?= $buku['tahun']; ?>" 
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Stok</label>
                    <input type="number" 
                           name="stok" 
                           class="form-control"
                           value="<?= $buku['stok']; ?>" 
                           required>
                </div>

                <!-- Preview Cover Lama -->
                <div class="mb-3">
                    <label class="form-label">Cover Saat Ini</label><br>

                    <?php if (!empty($buku['cover'])): ?>
                        <img src="/uploads/<?= $buku['cover']; ?>" 
                             width="150" 
                             class="img-thumbnail mb-2">
                    <?php else: ?>
                        <p class="text-muted">Belum ada cover</p>
                    <?php endif; ?>
                </div>

                <!-- Upload Cover Baru -->
                <div class="mb-3">
                    <label class="form-label">Ganti Cover (Opsional)</label>
                    <input type="file" name="cover" class="form-control">
                    <small class="text-muted">
                        Kosongkan jika tidak ingin mengganti cover.
                    </small>
                </div>

                <button class="btn btn-success">Update</button>
                <a href="/buku" class="btn btn-secondary">Kembali</a>

            </form>
        </div>
    </div>
</div>

</body>
</html>
