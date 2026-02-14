<form action="/buku/simpan" method="post" enctype="multipart/form-data">

<div class="mb-3">
<label>Judul</label>
<input type="text" name="judul" class="form-control" required>
</div>

<div class="mb-3">
<label>Penulis</label>
<input type="text" name="penulis" class="form-control" required>
</div>

<div class="mb-3">
<label>Penerbit</label>
<input type="text" name="penerbit" class="form-control" required>
</div>

<div class="mb-3">
<label>Kategori</label>
<input type="text" name="kategori" class="form-control" required>
</div>

<div class="mb-3">
<label>Tahun</label>
<input type="number" name="tahun" class="form-control" required>
</div>

<div class="mb-3">
<label>Stok</label>
<input type="number" name="stok" class="form-control" required>
</div>

<div class="mb-3">
<label>Cover Buku</label>
<input type="file" name="cover" class="form-control">
</div>

<button class="btn btn-success">Simpan</button>
<a href="/buku" class="btn btn-secondary">Kembali</a>

</form>
