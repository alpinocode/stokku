<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\StockInModels;

final class StockInController
{
    public function showStockIn(): void
    {
        $stockInModel = new StockInModels();

        require BASE_PATH . '/views/dashboard/stock_in.php';
    }

 

    public function createStockIn(): void
    {
        // if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        //     http_response_code(405);
        //     return;
        // }

        // $csrfToken = $_POST['csrf_token'] ?? '';

        // if (
        //     !is_string($csrfToken) ||
        //     !isset($_SESSION['csrf_token']) ||
        //     !is_string($_SESSION['csrf_token']) ||
        //     !hash_equals($_SESSION['csrf_token'], $csrfToken)
        // ) {
        //     http_response_code(403);
        //     exit('Token CSRF tidak valid.');
        // }


        $product_id    = filter_var($_POST['product_id'] ?? 0, FILTER_VALIDATE_INT);
        $supplier_id   = filter_var($_POST['supplier_id'] ?? 0, FILTER_VALIDATE_INT);
        $pack_quantity = filter_var($_POST['quantity'] ?? 0, FILTER_VALIDATE_INT);
        $user_id = filter_var($_POST['user_id'] ?? 0, FILTER_VALIDATE_INT);
        // $user_id       = filter_var($_SESSION['user_id'] ?? 0, FILTER_VALIDATE_INT);
        $description   = trim((string) ($_POST['description'] ?? ''));
        $price_stock_in = filter_var($_POST['price_stock_in'] ?? 0, FILTER_VALIDATE_INT);


        // if($user_id )
        echo ("$product_id \n $supplier_id \n $pack_quantity \n $user_id $description $price_stock_in");
       
        
        if (
            !$product_id || $product_id <= 0 ||
            !$supplier_id || $supplier_id <= 0 ||
            !$pack_quantity || $pack_quantity <= 0 ||
            !$user_id || $user_id <= 0 ||
            $price_stock_in <= 0
        ) {
            http_response_code(403);
            echo("Data stock in gagal");
            // header('Location: /dashboard/stock-in/create');
            exit;
        }

        if (mb_strlen($description) > 255) {
            $_SESSION['error'] = 'Keterangan maksimal 255 karakter.';
            // header('Location: /dashboard/stock-in/create');
            exit;
        }

        $transaction_code = 'SI-' . date('YmdHis') . '-' . random_int(100, 999);

        try {
            $stockInModel = new StockInModels();

            $success = $stockInModel->createStockIn(
                $transaction_code,
                $product_id,
                $supplier_id,
                $user_id,
                $pack_quantity,
                $price_stock_in,
                $description
            );

            if ($success) {
                $_SESSION['success'] = 'Stok masuk berhasil disimpan.';
                // header('Location: /dashboard/stock-in');
                exit;
            }

            $_SESSION['error'] = 'Gagal menyimpan stok masuk.';
            // header('Location: /dashboard/stock-in/create');
            exit;
        } catch (\Throwable $e) {
            error_log("Kesalahan pada server: " . $e->getMessage());
            http_response_code(500);
        }
     
    }
}