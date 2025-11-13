<?php
require __DIR__ . '/../layout/header.php';
?>
<h3>Tambah Produk</h3>
<form method="post" action="<?php echo BASE_URL; ?>/index.php?route=products/create">
  <div class="mb-3">
    <label class="form-label">Nama</label>
    <input type="text" name="name" class="form-control" required>
  </div>
  <div class="mb-3">
    <label class="form-label">Deskripsi</label>
    <textarea name="description" class="form-control" rows="4"></textarea>
  </div>
  <div class="mb-3">
    <label class="form-label">Harga</label>
    <input type="number" step="0.01" name="price" class="form-control" required>
  </div>
  <div class="mb-3">
    <label class="form-label">Stok</label>
    <input type="number" name="stock" class="form-control" required>
  </div>
  <button class="btn btn-primary">Simpan</button>
  <a href="<?php echo BASE_URL; ?>/index.php?route=products" class="btn btn-secondary">Batal</a>
</form>
<?php require __DIR__ . '/../layout/footer.php'; ?>