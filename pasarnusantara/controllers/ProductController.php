<?php
require_once __DIR__ . '/../models/Product.php';

class ProductController {
    private $product;

    public function __construct($pdo) {
        $this->product = new Product($pdo);
    }

    public function index() {
        $products = $this->product->all();
        require __DIR__ . '/../views/products/index.php';
    }

    public function create() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->product->create($_POST['name'], $_POST['price'], $_POST['stock']);
            header('Location: index.php?route=products');
            exit;
        }
        require __DIR__ . '/../views/products/add.php';
    }

    public function edit() {
        $barcode = $_GET['barcode'] ?? null;
    
        if (!$barcode) {
            header('Location: index.php?route=products');
            exit;
        }
    
        // Ambil data produk berdasarkan barcode
        $product = $this->product->find($barcode);
    
        if (!$product) {
            echo "<h3>Produk dengan barcode '$barcode' tidak ditemukan!</h3>";
            exit;
        }
    
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->product->update($barcode, $_POST['name'], $_POST['price'], $_POST['stock']);
            header('Location: index.php?route=products');
            exit;
        }
    
        // Kirim data produk ke view
        require __DIR__ . '/../views/products/edit.php';
    }
    

    public function delete() {
        $barcode = $_GET['barcode'] ?? null;
        if ($barcode) {
            $this->product->delete($barcode);
        }
        header('Location: index.php?route=products');
        exit;
    }
}
?>
