<?php
require __DIR__ . '/../layout/header.php';
?>
<div class="d-flex justify-content-between align-items-center mb-3">
  <h3>Daftar Produk PasarNusantara</h3>
  <a href="<?php echo BASE_URL; ?>/index.php?route=products/create" class="btn btn-success">Tambah Produk</a>
</div>
<table class="table table-striped table-bordered">
    <thead>
        <tr>
            <th>No</th>
            <th>Barcode</th>
            <th>Nama</th>
            <th>Harga</th>
            <th>Stok</th>
            <th>Dibuat</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php if (!empty($products)): ?>
            <?php $no = 1; foreach ($products as $p): ?>
                <tr>
                    <td><?= $no++; ?></td>
                    <td><?= htmlspecialchars($p['barcode']); ?></td>
                    <td><?= htmlspecialchars($p['name']); ?></td>
                    <td><?= number_format($p['price'], 2); ?></td>
                    <td><?= htmlspecialchars($p['stock']); ?></td>
                    <td><?= htmlspecialchars($p['created_at']); ?></td>
                    <td>
    <a href="<?= BASE_URL; ?>/index.php?route=products/edit&barcode=<?= urlencode($p['barcode']); ?>" 
       class="btn btn-sm btn-primary">Edit</a>
    <a href="<?= BASE_URL; ?>/index.php?route=products/delete&barcode=<?= urlencode($p['barcode']); ?>" 
       class="btn btn-sm btn-danger" 
       onclick="return confirm('Yakin ingin menghapus <?= htmlspecialchars($p['name']); ?>?');">
       Hapus
    </a>
</td>

                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr>
                <td colspan="7" class="text-center">Belum ada produk.</td>
            </tr>
        <?php endif; ?>
    </tbody>
</table>


<div class="modal fade" id="confirmDeleteModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Konfirmasi Hapus</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <p id="modal-body-text">Apakah Anda yakin ingin menghapus produk ini?</p>
      </div>
      <div class="modal-footer">
        <form method="post" action="<?php echo BASE_URL; ?>/index.php?route=products/delete" id="deleteForm">
          <input type="hidden" name="id" id="delete-id" value="">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-danger">Hapus</button>
        </form>
      </div>
    </div>
  </div>
</div>

<?php require __DIR__ . '/../layout/footer.php'; ?>