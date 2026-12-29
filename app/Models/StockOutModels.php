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

    public function countStockOut(): int
    {
        $result = $this->connection->query('SELECT COUNT(*) AS total FROM stock_outs');
        $total = (int) ($result->fetch_assoc()['total'] ?? 0);
        $result->free();
        return $total;
    }

    public function getAllStockOut(?int $limit = null, int $offset = 0): array
    {
        $sql = 'SELECT so.*,
                    p.product_name, p.product_code, p.base_unit, p.quantity_perunit,
                    u.name AS user_name, u.role AS user_role
             FROM stock_outs so
             LEFT JOIN products p ON p.product_id = so.product_id
             LEFT JOIN users    u ON u.user_id    = so.user_id
             ORDER BY so.transaction_code DESC';

        if ($limit !== null) {
            $stmt = $this->connection->prepare($sql . ' LIMIT ? OFFSET ?');
            $stmt->bind_param('ii', $limit, $offset);
            $stmt->execute();
            $rows = $stmt->get_result()->fetch_all(\MYSQLI_ASSOC);
            $stmt->close();
            return $rows;
        }

        $result = $this->connection->query($sql);
        $rows = $result->fetch_all(\MYSQLI_ASSOC);
        $result->free();
        return $rows;
    }

    public function getProductOptions(): array
    {
        $result = $this->connection->query(
            'SELECT product_id, product_name, product_code, base_unit, stock, unit_price
             FROM products ORDER BY product_name ASC'
        );
        $rows = $result->fetch_all(\MYSQLI_ASSOC);
        $result->free();
        return $rows;
    }


    public function getLastPurchasePrices(): array
    {
        return (new ReportModels())->getLastPurchasePrices();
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

            if ($quantity <= 0) {
                throw new \DomainException('Jumlah produk harus lebih dari 0.');
            }

            $statement = $this->connection->prepare(
                'SELECT stock, unit_price FROM products WHERE product_id = ? FOR UPDATE'
            );
            $statement->bind_param('i', $product_id);
            $statement->execute();
            $product = $statement->get_result()->fetch_assoc();
            $statement->close();

            if (!$product) {
                throw new \DomainException('Produk tidak ditemukan.');
            }

            $currentStock = (int) $product['stock'];
            if ($currentStock < $quantity) {
                throw new \DomainException("Stok tidak mencukupi. Sisa stok: {$currentStock}.");
            }

            $priceStockOut = (int) round((float) $product['unit_price'] * $quantity);

            $statement = $this->connection->prepare(
                'INSERT INTO stock_outs
                 (transaction_code, product_id, user_id, quantity, reason, description, price_stock_out)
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

            $statement = $this->connection->prepare(
                'UPDATE products SET stock = stock - ? WHERE product_id = ? AND stock >= ?'
            );
            $statement->bind_param('iii', $quantity, $product_id, $quantity);
            $statement->execute();
            $updated = $statement->affected_rows;
            $statement->close();

            if ($updated !== 1) {
                throw new \DomainException('Stok tidak mencukupi.');
            }

            $this->connection->commit();

            return true;
        } catch (\DomainException $e) {
            $this->connection->rollback();
            throw $e;
        } catch (\Throwable $e) {
            $this->connection->rollback();
            error_log('Gagal membuat stock out: ' . $e->getMessage());

            return false;
        }
    }
}