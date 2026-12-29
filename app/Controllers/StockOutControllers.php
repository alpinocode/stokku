<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\StockOutModels;
use App\Middleware\AuthMiddleware;

final class StockOutControllers
{
    private const REASONS = ['sold', 'damaged', 'expired'];
    private const MAX_QUANTITY = 1000000;

    public function showStockOut(): void
    {
        AuthMiddleware::require(['owner', 'employee']);

        try {
            $stockOutModel = new StockOutModels();
            $total = $stockOutModel->countStockOut();
            $pagination = stokku_paginate_meta($total, 'stock-pagination', 'transaksi', 10);
            $stockOuts = $stockOutModel->getAllStockOut($pagination['perPage'], $pagination['offset']);
            $products = $stockOutModel->getProductOptions();
            $lastPurchasePrices = $stockOutModel->getLastPurchasePrices();

            require BASE_PATH . '/views/dashboard/stock_out.php';
        } catch (\Throwable $e) {
            error_log('Kesalahan pada server: ' . $e->getMessage());
            text_response(500, 'Terjadi kesalahan pada server.');
        }
    }

    public function createStockOut(): void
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
        $rawQty        = trim((string) ($_POST['quantity'] ?? $_POST['qty'] ?? ''));
        $reason        = trim((string) ($_POST['reason'] ?? ''));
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

        $quantity = filter_var($rawQty, FILTER_VALIDATE_INT);
        if ($rawQty === '') {
            $errors['quantity'] = '';
            $hasEmpty = true;
        } elseif ($quantity === false || $quantity <= 0 || $quantity > self::MAX_QUANTITY) {
            $errors['quantity'] = 'Jumlah keluar harus berupa angka lebih dari 0.';
        }

        if ($reason === '') {
            $errors['reason'] = '';
            $hasEmpty = true;
        } elseif (!in_array($reason, self::REASONS, true)) {
            $errors['reason'] = 'Alasan keluar tidak valid.';
        }

        if (mb_strlen($description) > 255) {
            $errors['description'] = 'Keterangan maksimal 255 karakter.';
        }

        if ($errors !== []) {
            json_error(422, $hasEmpty ? 'Data wajib diisi. Silakan coba lagi.' : '', $errors);
            return;
        }

        try {
            $transaction_code = 'SO-' . date('YmdHis') . '-' . random_int(100, 999);

            $success = (new StockOutModels())->createStockOut(
                $transaction_code,
                (int) $product_id,
                $user_id,
                (int) $quantity,
                $reason,
                $description
            );

            if (!$success) {
                text_response(500, 'Gagal menyimpan stok keluar.');
                return;
            }

            flash_message('Stok keluar berhasil dicatat.');
            text_response(201, 'Stok keluar berhasil disimpan.');
        } catch (\DomainException $e) {
            json_error(422, '', ['quantity' => $e->getMessage()]);
        } catch (\Throwable $e) {
            error_log('Kesalahan pada server: ' . $e->getMessage());
            text_response(500, 'Terjadi kesalahan pada server.');
        }
    }
}