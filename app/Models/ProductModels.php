<?php

declare(strict_types=1);

namespace App\Models;

final class ProductModels
{
    private \mysqli $connection;

    public function __construct()
    {
        $this->connection = require dirname(__DIR__, 2) . '/config/database.php';
    }

    public function getAllProducts(): array
    {
        $result = $this->connection->query('SELECT * FROM product ORDER BY product_id DESC');
        return $result->fetch_all(\MYSQLI_ASSOC);
    }

    public function getProductById(int $productId): ?array
    {
        
        $statement = $this->connection->prepare('SELECT * FROM product WHERE product_id = ? LIMIT 1');
        $statement->bind_param('i', $productId);
        $statement->execute();
        $product = $statement->get_result()->fetch_assoc();
        $statement->close();

        return $product ?: null;
    }

    
    public function createProduct(
        string $product_code,
        string $product_name,
        int $min_stock,
        string $base_unit,
        string $purchase_unit,
        int $unit_price,
        string $description,
        string $code_category,
        int $quantity_perunit,
        int $stock
    ): bool {
        try {
            $this->connection->begin_transaction();

            $statement = $this->connection->prepare(
                'INSERT INTO product (
                    product_code,
                    product_name,
                    min_stock,
                    base_unit,
                    purchase_unit,
                    unit_price,
                    description,
                    code_category,
                    quantity_perunit,
                    stock
                ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)'
            );

            $statement->bind_param(
                'ssississii',
                $product_code,
                $product_name,
                $min_stock,
                $base_unit,
                $purchase_unit,
                $unit_price,
                $description,
                $code_category,
                $quantity_perunit,
                $stock
            );

            $statement->execute();
            $statement->close();

            $this->connection->commit();

            return true;
        } catch (\Throwable $e) {
            $this->connection->rollback();

            error_log('Gagal membuat produk: ' . $e->getMessage());

            return false;
        }
    }


    
    public function updateProduct(
        int $productId,
        string $product_name,
        int $min_stock,
        string $base_unit,
        string $purchase_unit,
        int $unit_price,
        string $description,
        string $code_category,
        int $quantity_perunit,
        int $stock
    ): bool {
        try {
            $statement = $this->connection->prepare(
                'UPDATE product
                SET product_name = ?,
                    min_stock = ?,
                    base_unit = ?,
                    purchase_unit = ?,
                    unit_price = ?,
                    description = ?,
                    code_category = ?,
                    quantity_perunit = ?,
                    stock = ?
                WHERE product_id = ?'
            );

            $statement->bind_param(
                'sississiii',
                $product_name,
                $min_stock,
                $base_unit,
                $purchase_unit,
                $unit_price,
                $description,
                $code_category,
                $quantity_perunit,
                $stock,
                $productId
            );

            $result = $statement->execute();
            $statement->close();

            return $result;
        } catch (\Throwable $e) {
            $this->connection->rollback();
            error_log('Gagal memperbarui produk: ' . $e->getMessage());

            return false;
        }
    }


    
    public function deleteProduct(int $productId): bool
    {
        try {
            $statement = $this->connection->prepare(
                'DELETE FROM product WHERE product_id = ?'
            );

            $statement->bind_param('i', $productId);

            $result = $statement->execute();

            $statement->close();

            return $result;
        } catch (\Throwable $e) {
            error_log('Gagal menghapus produk: ' . $e->getMessage());

            return false;
        }
    }

}