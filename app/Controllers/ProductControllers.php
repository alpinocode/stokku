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
        if ($productId <= 0) {
            http_response_code(400);
            echo 'ID produk tidak valid.';
            return;
        }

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
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            header('Allow: POST');
            echo 'Metode HTTP tidak diizinkan.';
            return;
        }

        $productName = trim((string) ($_POST['product_name'] ?? ''));
        $baseUnit = trim((string) ($_POST['base_unit'] ?? ''));
        $purchaseUnit = trim((string) ($_POST['purchase_unit'] ?? ''));
        $description = trim((string) ($_POST['description'] ?? ''));
        $codeCategory = trim((string) ($_POST['code_category'] ?? ''));

        $unitPrice = filter_var(
            $_POST['unit_price'] ?? 0,
            FILTER_VALIDATE_INT
        );

        $minStock = filter_var(
            $_POST['min_stock'] ?? 0,
            FILTER_VALIDATE_INT
        );

        $quantityPerUnit = filter_var(
            $_POST['quantity_perunit'] ?? 0,
            FILTER_VALIDATE_INT
        );

        $stock = filter_var(
            $_POST['stock'] ?? 0,
            FILTER_VALIDATE_INT
        );

        // if (
        //     $productName === '' ||
        //     $baseUnit === '' ||
        //     $purchaseUnit === '' ||
        //     $description === '' ||
        //     $codeCategory === '' ||
        //     $minStock === false ||
        //     $minStock < 0 ||
        //     $unitPrice === false ||
        //     $unitPrice < 0 ||
        //     $quantityPerUnit === false ||
        //     $quantityPerUnit <= 0 ||
        //     $stock === false ||
        //     $stock < 0
        // ) {
        //     http_response_code(403);
        //     echo 'Data produk tidak valid.';
        //     return;
        // }

        try {
            $productCode = bin2hex(random_bytes(4));

            $productModel = new ProductModels();

            $result = $productModel->createProduct(
                $productCode,
                $productName,
                $minStock,
                $baseUnit,
                $purchaseUnit,
                $unitPrice,
                $description,
                $codeCategory,
                $quantityPerUnit,
                $stock
            );

            if (!$result) {
                http_response_code(403);
                echo 'Terjadi kesalahan saat membuat produk.';
                return;
            }

            header('Location: /dashboard/products', true, 201);
            exit;
        } catch (\Throwable $e) {
            error_log("Kesalahan pada server: " . $e->getMessage());

            http_response_code(500);
            echo 'Terjadi kesalahan saat membuat produk.';
        }
    }

   
    public function updateProduct(int $productId): void
    {
        if ($this->getEffectiveMethod() !== 'PATCH') {
            http_response_code(405);
            header('Allow: PATCH');
            echo 'Metode HTTP tidak diizinkan.';
            return;
        }

        if ($productId <= 0) {
            http_response_code(400);
            echo 'ID produk tidak valid.';
            return;
        }

        $productName = trim((string) ($_POST['product_name'] ?? ''));
        $baseUnit = trim((string) ($_POST['base_unit'] ?? ''));
        $purchaseUnit = trim((string) ($_POST['purchase_unit'] ?? ''));
        $description = trim((string) ($_POST['description'] ?? ''));
        $codeCategory = trim((string) ($_POST['code_category'] ?? ''));

        $minStock = filter_var(
            $_POST['min_stock'] ?? null,
            FILTER_VALIDATE_INT
        );

        $unitPrice = filter_var(
            $_POST['unit_price'] ?? null,
            FILTER_VALIDATE_INT
        );

        $quantityPerUnit = filter_var(
            $_POST['quantity_perunit'] ?? null,
            FILTER_VALIDATE_INT
        );

        $stock = filter_var(
            $_POST['stock'] ?? null,
            FILTER_VALIDATE_INT
        );

        if (
            $productName === '' ||
            $baseUnit === '' ||
            $purchaseUnit === '' ||
            $description === '' ||
            $codeCategory === '' ||
            $minStock === false ||
            $minStock < 0 ||
            $unitPrice === false ||
            $unitPrice < 0 ||
            $quantityPerUnit === false ||
            $quantityPerUnit <= 0 ||
            $stock === false ||
            $stock < 0
        ) {
            http_response_code(422);
            echo 'Data produk tidak valid.';
            return;
        }

        try {
            $productModel = new ProductModels();

            if ($productModel->getProductById($productId) === null) {
                http_response_code(404);
                echo 'Produk tidak ditemukan.';
                return;
            }

            $result = $productModel->updateProduct(
                $productId,
                $productName,
                $minStock,
                $baseUnit,
                $purchaseUnit,
                $unitPrice,
                $description,
                $codeCategory,
                $quantityPerUnit,
                $stock
            );

            if (!$result) {
                http_response_code(500);
                echo 'Terjadi kesalahan saat memperbarui produk.';
                return;
            }

            header('Location: /dashboard/products', true, 303);
            exit;
        } catch (\Throwable $e) {
            error_log("Kesalahan pada server: " . $e->getMessage());


            http_response_code(500);
            echo 'Terjadi kesalahan saat memperbarui produk.';
        }
    }

    public function deleteProduct(int $productId): void
    {
        if ($this->getEffectiveMethod() !== 'DELETE') {
            http_response_code(405);
            header('Allow: DELETE');
            echo 'Metode HTTP tidak diizinkan.';
            return;
        }

        if ($productId <= 0) {
            http_response_code(400);
            echo 'ID produk tidak valid.';
            return;
        }

        try {
            $productModel = new ProductModels();

            if ($productModel->getProductById($productId) === null) {
                http_response_code(404);
                echo 'Produk tidak ditemukan.';
                return;
            }

            $result = $productModel->deleteProduct($productId);

            if (!$result) {
                http_response_code(500);
                echo 'Terjadi kesalahan saat menghapus produk.';
                return;
            }

            header('Location: /dashboard/products', true, 303);
            exit;
        } catch (\Throwable $e) {
            error_log("Kesalahan pada server: " . $e->getMessage());


            http_response_code(500);
            echo 'Terjadi kesalahan saat menghapus produk.';
        }
    }


    private function getEffectiveMethod(): string
    {
        $method = strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');

        if ($method !== 'POST') {
            return $method;
        }

        $override = strtoupper(
            trim((string) ($_POST['_method'] ?? ''))
        );

        if (in_array($override, ['PATCH', 'DELETE'], true)) {
            return $override;
        }

        return $method;
    }
}
