<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\ProductModels;
use App\Middleware\AuthMiddleware;

final class ProductControllers
{


    public function showProducts(): void
    {
        AuthMiddleware::require(['owner', 'employee']);

        try {
            $productModel = new ProductModels();
            $search = trim((string) ($_GET['q'] ?? ''));
            $total = $productModel->countProducts($search);
            $pagination = stokku_paginate_meta($total, 'product-pagination', 'produk', 10);
            $products = $productModel->getAllProducts($search, $pagination['perPage'], $pagination['offset']);
            $categories = $productModel->getAllCategories();

            require BASE_PATH . '/views/dashboard/product.php';
        } catch (\mysqli_sql_exception $e) {
            error_log("Kesalahan pada server: " . $e->getMessage());
            text_response(500, 'Terjadi kesalahan pada server.');
        } catch (\Throwable $e) {
            error_log("Kesalahan pada server: " . $e->getMessage());
            text_response(500, 'Terjadi kesalahan pada server.');
        }
    }

    public function showProductDetails(string|int $productId): void
    {
        AuthMiddleware::require(['owner', 'employee']);

        $productId = parse_positive_int($productId);
        if ($productId === null) {
            text_response(400, 'ID produk tidak valid.');
            return;
        }

        try {
            $productModel = new ProductModels();
            $product = $productModel->getProductById($productId);
            if ($product === null) {
                text_response(404, 'Produk tidak ditemukan.');
                return;
            }
            require BASE_PATH . '/views/dashboard/product_detail.php';
        } catch (\mysqli_sql_exception $e) {
            error_log("Kesalahan pada server: " . $e->getMessage());
            text_response(500, 'Terjadi kesalahan pada server.');
        } catch (\Throwable $e) {
            error_log("Kesalahan pada server: " . $e->getMessage());
            text_response(500, 'Terjadi kesalahan pada server.');
        }
    }


    public function createProduct(): void
    {
        AuthMiddleware::require(['owner', 'employee']);
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            method_not_allowed('POST');
            return;
        }

        [$validated, $errorMessage, $errors] = $this->validateProductInput($_POST);
        if ($errors !== []) {
            json_error(422, $errorMessage, $errors);
            return;
        }

        $stock = filter_var(
            $_POST['stock'] ?? 0,
            FILTER_VALIDATE_INT
        );

        try {
            $productModel = new ProductModels();

            $result = $productModel->createProduct(
                $validated['product_name'],
                $validated['min_stock'],
                $validated['base_unit'],
                $validated['purchase_unit'],
                $validated['unit_price'],
                $validated['description'],
                $validated['category_id'],
                $validated['quantity_perunit'],
                $stock !== false ? (int) $stock : 0
            );

            if (!$result) {
                text_response(500, 'Terjadi kesalahan saat membuat produk.');
                return;
            }

            flash_message('Data Produk berhasil ditambahkan.');
            text_response(201, 'Produk berhasil dibuat.');
            return;
        } catch (\Throwable $e) {
            error_log("Kesalahan pada server: " . $e->getMessage());
            text_response(500, 'Terjadi kesalahan pada server saat membuat produk.');
        }
    }


    public function updateProduct(string|int $productId): void
    {
        AuthMiddleware::require(['owner', 'employee']);

        if ($_SERVER['REQUEST_METHOD'] !== 'PATCH') {
            method_not_allowed('PATCH');
            return;
        }

        $data = parse_patch_body();

        [$validated, $errorMessage, $errors] = $this->validateProductInput($data);
        if ($errors !== []) {
            json_error(422, $errorMessage, $errors);
            return;
        }

        try {
            $productId = parse_positive_int($productId);
            if ($productId === null) {
                text_response(400, 'ID produk tidak valid.');
                return;
            }

            $productModel = new ProductModels();

            $result = $productModel->updateProduct(
                $productId,
                $validated['product_name'],
                $validated['min_stock'],
                $validated['base_unit'],
                $validated['purchase_unit'],
                $validated['unit_price'],
                $validated['description'],
                $validated['category_id'],
                $validated['quantity_perunit']
            );

            if (!$result) {
                text_response(500, 'Terjadi kesalahan saat memperbarui produk.');
                return;
            }

            flash_message('Data Produk berhasil diubah.');
            text_response(200, 'Produk berhasil diperbarui.');
            return;
        } catch (\mysqli_sql_exception $e) {
            if ($e->getCode() === 1062) {
                text_response(409, 'Terjadi konflik saat memperbarui produk.');
                return;
            }
            error_log("Kesalahan pada database: " . $e->getMessage());
            text_response(500, 'Terjadi kesalahan pada server.');
        } catch (\Throwable $e) {
            error_log("Kesalahan pada server: " . $e->getMessage());
            text_response(500, 'Terjadi kesalahan saat memperbarui produk.');
        }
    }

    public function deleteProduct(string|int $productId): void
    {
        AuthMiddleware::require(['owner', 'employee']);
        if ($_SERVER['REQUEST_METHOD'] !== 'DELETE') {
            method_not_allowed('DELETE');
            return;
        }

        $productId = parse_positive_int($productId);
        if ($productId === null) {
            text_response(400, 'ID produk tidak valid.');
            return;
        }

        try {
            $productModel = new ProductModels();

            if ($productModel->getProductById($productId) === null) {
                text_response(404, 'Produk tidak ditemukan.');
                return;
            }

            if (require_delete_confirmation($productModel->getRelationCounts($productId))) {
                return;
            }

            $result = $productModel->deleteProduct($productId);

            if (!$result) {
                text_response(500, 'Terjadi kesalahan saat menghapus produk.');
                return;
            }

            flash_message('Data Produk berhasil dihapus.');
            text_response(200, 'Produk berhasil dihapus.');
            return;
        } catch (\mysqli_sql_exception $e) {
            if ((int) $e->getCode() === 1451) {
                text_response(409, 'Produk tidak dapat dihapus karena sudah memiliki riwayat transaksi atau pasokan.');
                return;
            }
            error_log("Kesalahan pada server: " . $e->getMessage());
            text_response(500, 'Terjadi kesalahan pada server.');
        } catch (\Throwable $e) {
            error_log("Kesalahan pada server: " . $e->getMessage());
            text_response(500, 'Terjadi kesalahan saat menghapus produk.');
        }
    }

    private function validateProductInput(array $source): array
    {
        $productName = trim((string) ($source['product_name'] ?? $source['name'] ?? ''));
        $baseUnit = trim((string) ($source['base_unit'] ?? $source['baseUnit'] ?? ''));
        $purchaseUnit = trim((string) ($source['purchase_unit'] ?? $source['purchaseUnit'] ?? ''));
        $description = trim((string) ($source['description'] ?? ''));
        $categoryId = trim((string) ($source['category_id'] ?? $source['category'] ?? ''));
        $rawPrice = trim((string) ($source['unit_price'] ?? $source['price'] ?? ''));
        $rawMinStock = trim((string) ($source['min_stock'] ?? $source['minStock'] ?? ''));
        $rawQtyPerUnit = trim((string) ($source['quantity_perunit'] ?? $source['quantity_per_unit'] ?? $source['quantityPerPurchaseUnit'] ?? ''));

        $errors = [];
        $hasEmpty = false;

        if ($productName === '') {
            $errors['product_name'] = '';
            $hasEmpty = true;
        }
        if ($baseUnit === '') {
            $errors['base_unit'] = '';
            $hasEmpty = true;
        }
        if ($purchaseUnit === '') {
            $errors['purchase_unit'] = '';
            $hasEmpty = true;
        }
        if ($categoryId === '') {
            $errors['category_id'] = '';
            $hasEmpty = true;
        }
        if ($description === '') {
            $errors['description'] = '';
            $hasEmpty = true;
        }

        $unitPrice = filter_var($rawPrice, FILTER_VALIDATE_INT);
        if ($rawPrice === '') {
            $errors['unit_price'] = '';
            $hasEmpty = true;
        } elseif ($unitPrice === false || $unitPrice < 0) {
            $errors['unit_price'] = 'Harga satuan harus berupa angka minimal 0.';
        }

        $minStock = filter_var($rawMinStock, FILTER_VALIDATE_INT);
        if ($rawMinStock === '') {
            $errors['min_stock'] = '';
            $hasEmpty = true;
        } elseif ($minStock === false || $minStock < 0) {
            $errors['min_stock'] = 'Minimal stok harus berupa angka minimal 0.';
        }

        $quantityPerUnit = filter_var($rawQtyPerUnit, FILTER_VALIDATE_INT);
        if ($rawQtyPerUnit === '') {
            $errors['quantity_perunit'] = '';
            $hasEmpty = true;
        } elseif ($quantityPerUnit === false || $quantityPerUnit <= 0) {
            $errors['quantity_perunit'] = 'Isi per satuan pembelian minimal 1.';
        }

        $message = $hasEmpty ? 'Data wajib diisi. Silakan coba lagi.' : '';

        return [
            [
                'product_name' => $productName,
                'base_unit' => $baseUnit,
                'purchase_unit' => $purchaseUnit,
                'description' => $description,
                'category_id' => $categoryId,
                'unit_price' => (int) $unitPrice,
                'min_stock' => (int) $minStock,
                'quantity_perunit' => (int) $quantityPerUnit,
            ],
            $message,
            $errors
        ];
    }
}