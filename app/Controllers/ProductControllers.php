<?php
declare(strict_types=1);


namespace App\Controllers;

use App\Models\ProductModels;

final class ProductControllers
{
    public function showProducts(): void
    {
        $productModel = new ProductModels();
        $products = $productModel->getAllProducts();

        require BASE_PATH . '/views/dashboard/product.php';
    }

    public function showProductDetails(int $productId): void
    {
        $productModel = new ProductModels();
        $product = $productModel->getProductById($productId);

        if ($product === null) {
            http_response_code(404);
            echo 'Produk tidak ditemukan.';
            return;
        }

        require BASE_PATH . '/views/dashboard/product_detail.php';
    }

    public function createProduct(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $product_name = $_POST['product_name'] ?? '';
            $product_code = random_bytes(4);
            $product_code = bin2hex($product_code);
            $min_stock = (int)($_POST['min_stock'] ?? 0);
            $base_unit = $_POST['base_unit'] ?? '';
            $purchase_unit = $_POST['purchase_unit'] ?? '';
            $unit_price = (int)($_POST['unit_price'] ?? 0);
            $description = $_POST['description'] ?? '';
            $category = $_POST['category'] ?? '';
            $stock = (int)($_POST['stock'] ?? 0);
           
            if (empty($product_code) || empty($product_name) || empty($base_unit) || empty($purchase_unit) || empty($description) || empty($category)) {
                http_response_code(400);
                echo 'Data produk tidak valid.';
                return;
            }

            $productModel = new ProductModels();
            $result = $productModel->createProduct($product_code, $product_name, $min_stock, $base_unit, $purchase_unit, $unit_price, $description, $category, $stock);

            if ($result) {
                http_response_code(201);
                echo 'Produk berhasil dibuat.';
            } else {
                http_response_code(500);
                echo 'Terjadi kesalahan saat membuat produk.';
            }
        } else {
            http_response_code(405);
            echo 'Metode HTTP tidak diizinkan.';
        }
    }
}