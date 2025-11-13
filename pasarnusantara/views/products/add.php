<?php require __DIR__ . '/../layout/header.php'; ?>

<div class="container mt-4">
  <div class="card shadow-sm rounded-3">
    <div class="card-header bg-success text-white">
      <h4 class="mb-0">Tambah Produk Baru</h4>
    </div>
    <div class="card-body">
      <?php if ($msg = flash_get('error')): ?>
        <div class="alert alert-danger"><?= e($msg) ?></div>
      <?php endif; ?>

      <form method="post" action="<?php echo BASE_URL; ?>/index.php?route=products/create">
        <div class="mb-3">
          <label class="form-label">Nama Produk</label>
          <input type="text" name="name" class="form-control" placeholder="Masukkan nama produk..." required>
        </div>

        <div class="mb-3">
          <label class="form-label">Harga Produk</label>
          <input type="number" name="price" class="form-control" placeholder="Masukkan harga..." min="0" required>
        </div>

        <div class="mb-3">
          <label class="form-label">Stok Produk</label>
          <input type="number" name="stock" class="form-control" placeholder="Masukkan jumlah stok..." min="0" required>
        </div>

        <div class="d-flex justify-content-between">
          <a href="<?php echo BASE_URL; ?>/index.php?route=products" class="btn btn-secondary">
            Kembali
          </a>
          <button type="submit" class="btn btn-success">Simpan Produk</button>
        </div>
      </form>
    </div>
  </div>
</div>

<?php require __DIR__ . '/../layout/footer.php'; ?>
