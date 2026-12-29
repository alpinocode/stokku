<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\StockInModels;
use App\Middleware\AuthMiddleware;

final class StockInController
{
    private const MAX_QUANTITY = 1000000;
    private const MAX_PRICE = 2000000000;

    public function showStockIn(): void
    {
        AuthMiddleware::require(['owner', 'employee']);

        try {
            $stockInModel = new StockInModels();
            $total = $stockInModel->countStockIn();
            $pagination = stokku_paginate_meta($total, 'stock-pagination', 'transaksi', 10);
            $stockIns = $stockInModel->getAllStockIn($pagination['perPage'], $pagination['offset']);
            $products = $stockInModel->getProductOptions();
            $suppliers = $stockInModel->getAllSupplierOptions();

            require BASE_PATH . '/views/dashboard/stock_in.php';
        } catch (\Throwable $e) {
            error_log('Kesalahan pada server: ' . $e->getMessage());
            text_response(500, 'Terjadi kesalahan pada server.');
        }
    }

    public function createStockIn(): void
    {
        $auth = AuthMiddleware::require(['owner', 'employee']);
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            method_not_allowed('POST');
            return;
        }

        $user_id = current_user_id($auth);
        if ($user_id === null) {
            text_response(401, 'Sesi tidak valid. Silakan login ulang.');
            return;
        }

        $rawProductId  = trim((string) ($_POST['product_id'] ?? $_POST['product'] ?? ''));
        $rawSupplierId = trim((string) ($_POST['supplier_id'] ?? $_POST['partner'] ?? ''));
        $rawQty        = trim((string) ($_POST['quantity'] ?? $_POST['qty'] ?? ''));
        $rawPrice      = trim((string) ($_POST['price_stock_in'] ?? $_POST['purchasePrice'] ?? ''));
        $description   = trim((string) ($_POST['description'] ?? $_POST['notes'] ?? ''));

        $errors = [];
        $hasEmpty = false;

        $product_id = filter_var($rawProductId, FILTER_VALIDATE_INT);
        if ($rawProductId === '') {
            $errors['product_id'] = '';
            $hasEmpty = true;
        } elseif ($product_id === false || $product_id <= 0) {
            $errors['product_id'] = 'Produk tidak valid.';
        }

        $supplier_id = filter_var($rawSupplierId, FILTER_VALIDATE_INT);
        if ($rawSupplierId === '') {
            $errors['supplier_id'] = '';
            $hasEmpty = true;
        } elseif ($supplier_id === false || $supplier_id <= 0) {
            $errors['supplier_id'] = 'Supplier tidak valid.';
        }

        $pack_quantity = filter_var($rawQty, FILTER_VALIDATE_INT);
        if ($rawQty === '') {
            $errors['quantity'] = '';
            $hasEmpty = true;
        } elseif ($pack_quantity === false || $pack_quantity <= 0 || $pack_quantity > self::MAX_QUANTITY) {
            $errors['quantity'] = 'Jumlah produk harus lebih dari 0.';
        }

        $price_stock_in = filter_var($rawPrice, FILTER_VALIDATE_INT);
        if ($rawPrice === '') {
            $errors['price_stock_in'] = '';
            $hasEmpty = true;
        } elseif ($price_stock_in === false || $price_stock_in <= 0 || $price_stock_in > self::MAX_PRICE) {
            $errors['price_stock_in'] = 'Harga beli harus berupa angka lebih dari 0.';
        }

        if (mb_strlen($description) > 255) {
            $errors['description'] = 'Keterangan maksimal 255 karakter.';
        }

        if ($errors !== []) {
            json_error(422, $hasEmpty ? 'Data wajib diisi. Silakan coba lagi.' : '', $errors);
            return;
        }

        try {
            $stockInModel = new StockInModels();

            if (!$stockInModel->isSupplierOfProduct((int) $supplier_id, (int) $product_id)) {
                json_error(422, '', ['supplier_id' => 'Supplier tersebut belum terhubung dengan produk ini.']);
                return;
            }

            $transaction_code = 'SI-' . date('YmdHis') . '-' . random_int(100, 999);

            $success = $stockInModel->createStockIn(
                $transaction_code,
                (int) $product_id,
                (int) $supplier_id,
                $user_id,
                (int) $pack_quantity,
                (int) $price_stock_in,
                $description
            );

            if (!$success) {
                text_response(500, 'Gagal menyimpan stok masuk.');
                return;
            }

            flash_message('Stok masuk berhasil dicatat.');
            text_response(201, 'Stok masuk berhasil disimpan.');
        } catch (\Throwable $e) {
            error_log('Kesalahan pada server: ' . $e->getMessage());
            text_response(500, 'Terjadi kesalahan pada server.');
        }
    }
}