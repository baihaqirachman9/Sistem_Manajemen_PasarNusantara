<?php require __DIR__ . '/../layout/header.php'; ?>

<div class="container mt-4">
    <h3>Edit Produk</h3>
    <?php if (isset($product) && $product): ?>
        <form method="POST" action="">
            <div class="mb-3">
                <label>Barcode</label>
                <input type="text" class="form-control" name="barcode" 
                       value="<?= htmlspecialchars($product['barcode']); ?>" readonly>
            </div>

            <div class="mb-3">
                <label>Nama Produk</label>
                <input type="text" class="form-control" name="name" 
                       value="<?= htmlspecialchars($product['name']); ?>" required>
            </div>

            <div class="mb-3">
                <label>Harga</label>
                <input type="number" class="form-control" name="price" 
                       value="<?= htmlspecialchars($product['price']); ?>" required>
            </div>

            <div class="mb-3">
                <label>Stok</label>
                <input type="number" class="form-control" name="stock" 
                       value="<?= htmlspecialchars($product['stock']); ?>" required>
            </div>

            <button type="submit" class="btn btn-success">Simpan Perubahan</button>
            <a href="index.php?route=products" class="btn btn-secondary">Kembali</a>
        </form>
    <?php else: ?>
        <div class="alert alert-danger">Produk tidak ditemukan!</div>
    <?php endif; ?>
</div>

<?php require __DIR__ . '/../layout/footer.php'; ?>
