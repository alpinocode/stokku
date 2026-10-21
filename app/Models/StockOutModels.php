<?php

declare(strict_types=1);

namespace App\Models;

final class StockOutModels
{
    private \mysqli $connection;

    public function __construct()
    {
        $this->connection = require dirname(__DIR__, 2) . '/config/database.php';
    }


    
    public function createStockOut(
        string $transaction_code,
        int $product_id,
        int $user_id,
        int $quantity,
        string $reason,
        string $description
    ): bool {
        try {
            $this->connection->begin_transaction();

            $statement = $this->connection->prepare(
                'SELECT stock, unit_price
                FROM product
                WHERE product_id = ?
                FOR UPDATE'
            );

            $statement->bind_param('i', $product_id);
            $statement->execute();

            $product = $statement->get_result()->fetch_assoc();
            $statement->close();

            if (!$product) {
                throw new \RuntimeException('Produk tidak ditemukan.');
            }

            if ($quantity <= 0) {
                throw new \RuntimeException('Jumlah barang harus lebih dari 0.');
            }

            $currentStock = (int) $product['stock'];

            if ($currentStock < $quantity) {
                throw new \RuntimeException('Stok tidak mencukupi.');
            }

            $priceStockOut = (float) $product['unit_price'] * $quantity;

            $statement = $this->connection->prepare(
                'INSERT INTO stock_out
                (transaction_code, product_id, user_id, quantity,
                reason, description, price_stock_out)
                VALUES (?, ?, ?, ?, ?, ?, ?)'
            );

            $statement->bind_param(
                'siiissi',
                $transaction_code,
                $product_id,
                $user_id,
                $quantity,
                $reason,
                $description,
                $priceStockOut
            );

            $statement->execute();
            $statement->close();

            $statementUpdateStock = $this->connection->prepare(
                'UPDATE product
                SET stock = stock - ?
                WHERE product_id = ?'
            );

            $statementUpdateStock->bind_param(
                'ii',
                $quantity,
                $product_id
            );

            $statementUpdateStock->execute();
            $statementUpdateStock->close();

            $this->connection->commit();

            return true;
        } catch (\Throwable $e) {
            $this->connection->rollback();

            error_log(
                'Gagal membuat stock out: ' . $e->getMessage()
            );

            return false;
        }
    }

}