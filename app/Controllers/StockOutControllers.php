<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\StockOutModels;

final class StockOutControllers
{
    public function showStockOut(): void
    {
        require BASE_PATH . '/views/dashboard/stock_out.php';
    }

    public function createStockOut():void
    {

        $product_id    = filter_var($_POST['product_id'] ?? 0, FILTER_VALIDATE_INT);
        $supplier_id   = filter_var($_POST['supplier_id'] ?? 0, FILTER_VALIDATE_INT);
        $pack_quantity = filter_var($_POST['quantity'] ?? 0, FILTER_VALIDATE_INT);
        $user_id = filter_var($_POST['user_id'] ?? 0, FILTER_VALIDATE_INT);
        // $user_id       = filter_var($_SESSION['user_id'] ?? 0, FILTER_VALIDATE_INT);
        $reason   = trim((string) ($_POST['reason'] ?? '')); 
        $description   = trim((string) ($_POST['description'] ?? '')); 

        echo ("$product_id \n $supplier_id \n $pack_quantity \n $user_id \n $reason \n $description ");
       
        if (
            !$product_id || $product_id <= 0 ||
            !$supplier_id || $supplier_id <= 0 ||
            !$pack_quantity || $pack_quantity <= 0 ||
            !$user_id || $user_id <= 0 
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
            $stockOutModel = new StockOutModels;

            $success = $stockOutModel->createStockOut(
                $transaction_code,
                $product_id,
                $user_id,
                $pack_quantity,
                $reason,
                $description,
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