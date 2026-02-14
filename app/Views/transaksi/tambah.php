<!DOCTYPE html>
<html>
<head>
    <title>Pinjam Buku</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
</head>
<body>

<div class="container mt-5">

    <div class="card shadow">
        <div class="card-header bg-primary text-white">
            📚 Form Pinjam Buku
        </div>

        <div class="card-body">

            <form action="/transaksi/simpan" method="post">

                <!-- Pilih Buku -->
                <div class="mb-3">
                    <label class="form-label">Pilih Buku</label>
                    <select name="buku_id" class="form-select" required>
                        <option value="">-- Pilih Buku --</option>
                        <?php foreach ($buku as $b): ?>
                            <option value="<?= $b['id']; ?>">
                                <?= $b['judul']; ?> (Stok: <?= $b['stok']; ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <!-- Tanggal Pinjam -->
                <div class="mb-3">
                    <label class="form-label">Tanggal Pinjam</label>
                    <input type="date" name="tgl_pinjam" 
                           class="form-control"
                           value="<?= date('Y-m-d'); ?>" 
                           required>
                </div>

                <!-- Tanggal Kembali -->
                <div class="mb-3">
                    <label class="form-label">Tanggal Kembali</label>
                    <input type="date" name="tgl_kembali" 
                           class="form-control"
                           required>
                </div>

                <button type="submit" class="btn btn-success">
                    <i class="bi bi-check-circle"></i> Pinjam
                </button>

                <a href="/transaksi" class="btn btn-secondary">
                    ← Kembali
                </a>

            </form>

        </div>
    </div>

</div>

</body>
</html>
