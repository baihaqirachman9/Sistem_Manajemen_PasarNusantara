<?php
class Product {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    // Menampilkan semua produk
    public function all() {
        $stmt = $this->pdo->query("SELECT * FROM products ORDER BY barcode ASC");
        return $stmt->fetchAll();
    }

    // Mencari produk berdasarkan barcode
    public function find($barcode) {
        $stmt = $this->pdo->prepare("SELECT * FROM products WHERE barcode = ?");
        $stmt->execute([$barcode]);
        return $stmt->fetch();
    }

    // Menambah produk baru
    public function create($name, $price, $stock) {
        // Buat barcode unik
        $stmt = $this->pdo->query("SELECT COUNT(*) AS total FROM products");
        $count = $stmt->fetch()['total'] + 1;
        $barcode = 'BRG-' . str_pad($count, 4, '0', STR_PAD_LEFT);

        // Simpan ke database
        $stmt = $this->pdo->prepare("INSERT INTO products (barcode, name, price, stock, created_at) VALUES (?, ?, ?, ?, NOW())");
        $stmt->execute([$barcode, $name, $price, $stock]);
    }

    // Update produk berdasarkan barcode
    public function update($barcode, $name, $price, $stock) {
        $stmt = $this->pdo->prepare("UPDATE products SET name=?, price=?, stock=? WHERE barcode=?");
        return $stmt->execute([$name, $price, $stock, $barcode]);
    }

    // Hapus produk berdasarkan barcode
    public function delete($barcode) {
        $stmt = $this->pdo->prepare("DELETE FROM products WHERE barcode=?");
        return $stmt->execute([$barcode]);
    }
}
?>
