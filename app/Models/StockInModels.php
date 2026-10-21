<?php

declare(strict_types=1);

namespace App\Models;

final class StockInModels
{
    private \mysqli $connection;

    public function __construct()
    {
        $this->connection = require dirname(__DIR__, 2) . '/config/database.php';
    }

    public function createStockIn(
        string $transaction_code,
        int $product_id,
        int $supplier_id,
        int $user_id,
        int $quantity,
        int $price_stock_out,
        string $description
    ): bool {
        try {
            $this->connection->begin_transaction();

            $statement = $this->connection->prepare(
                'SELECT quantity_perunit FROM product WHERE product_id = ? FOR UPDATE'
            );
            $statement->bind_param('i', $product_id);
            $statement->execute();
            $product = $statement->get_result()->fetch_assoc();
            $statement->close();

            if (!$product) {
                throw new \RuntimeException('Produk tidak ditemukan: ' . $product_id);
            }

            $addedStock = (int) $product['quantity_perunit'] * $quantity;

            $statement = $this->connection->prepare(
                'INSERT INTO stock_in (transaction_code, product_id, supplier_id, user_id, quantity, price_stock_out, description)
                 VALUES (?, ?, ?, ?, ?, ?, ?)'
            );
            $statement->bind_param(
                'siiiiis',
                $transaction_code,
                $product_id,
                $supplier_id,
                $user_id,
                $quantity,
                $price_stock_out,
                $description
            );
            $statement->execute();
            $statement->close();

            $statement = $this->connection->prepare(
                'UPDATE product SET stock = stock + ? WHERE product_id = ?'
            );
            $statement->bind_param('ii', $addedStock, $product_id);
            $statement->execute();
            $statement->close();

            $this->connection->commit();

            return true;
        } catch (\Throwable $e) {
            $this->connection->rollback();
            error_log('Gagal membuat stock in: ' . $e->getMessage());

            return false;
        }
    }
}