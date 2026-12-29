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

    public function countProducts(string $search = ''): int
    {
        if ($search !== '') {
            $stmt = $this->connection->prepare(
                'SELECT COUNT(*) AS total FROM products WHERE product_name LIKE ? OR product_code LIKE ?'
            );
            $like = '%' . $search . '%';
            $stmt->bind_param('ss', $like, $like);
            $stmt->execute();
            $total = (int) ($stmt->get_result()->fetch_assoc()['total'] ?? 0);
            $stmt->close();
            return $total;
        }

        $result = $this->connection->query('SELECT COUNT(*) AS total FROM products');
        $total = (int) ($result->fetch_assoc()['total'] ?? 0);
        $result->free();
        return $total;
    }

    public function getAllProducts(string $search = '', ?int $limit = null, int $offset = 0): array
    {
        $sql = 'SELECT p.*, c.category_name
            FROM products p
            LEFT JOIN categories c ON c.category_id = p.category_id';

        if ($search !== '') {
            $sql .= ' WHERE p.product_name LIKE ? OR p.product_code LIKE ? ORDER BY p.product_id DESC';
            $like = '%' . $search . '%';
            if ($limit !== null) {
                $stmt = $this->connection->prepare($sql . ' LIMIT ? OFFSET ?');
                $stmt->bind_param('ssii', $like, $like, $limit, $offset);
            } else {
                $stmt = $this->connection->prepare($sql);
                $stmt->bind_param('ss', $like, $like);
            }
            $stmt->execute();
            $res = $stmt->get_result()->fetch_all(\MYSQLI_ASSOC);
            $stmt->close();
            return $res;
        }

        $sql .= ' ORDER BY p.product_id DESC';
        if ($limit !== null) {
            $stmt = $this->connection->prepare($sql . ' LIMIT ? OFFSET ?');
            $stmt->bind_param('ii', $limit, $offset);
            $stmt->execute();
            $res = $stmt->get_result()->fetch_all(\MYSQLI_ASSOC);
            $stmt->close();
            return $res;
        }

        $result = $this->connection->query($sql);
        $res = $result->fetch_all(\MYSQLI_ASSOC);
        $result->free();
        return $res;
    }

    public function getAllCategories(): array
    {
        $result = $this->connection->query(
            'SELECT category_id, category_name FROM categories ORDER BY category_name ASC'
        );
        return $result->fetch_all(\MYSQLI_ASSOC);
    }

    public function getProductById(int $productId): ?array
    {
        
        $statement = $this->connection->prepare('SELECT * FROM products WHERE product_id = ? LIMIT 1');
        $statement->bind_param('i', $productId);
        $statement->execute();
        $product = $statement->get_result()->fetch_assoc();
        $statement->close();

        return $product ?: null;
    }

    
    public function createProduct(
        string $product_name,
        int $min_stock,
        string $base_unit,
        string $purchase_unit,
        int $unit_price,
        string $description,
        string $category_id,
        int $quantity_perunit,
        int $stock
    ): bool {
        try {
            $this->connection->begin_transaction();

            $year = date('Y');
            $stmt = $this->connection->prepare('SELECT product_code FROM products WHERE product_code LIKE ? ORDER BY product_id DESC LIMIT 1 FOR UPDATE');
            $prefix = 'BRG-' . $year . '-';
            $like = $prefix . '%';
            $stmt->bind_param('s', $like);
            $stmt->execute();
            $res = $stmt->get_result()->fetch_assoc();
            $stmt->close();

            $nextSeq = 1;
            if ($res && isset($res['product_code'])) {
                $parts = explode('-', $res['product_code']);
                $lastSeq = (int) end($parts);
                $nextSeq = $lastSeq + 1;
            }
            $product_code = $prefix . str_pad((string) $nextSeq, 3, '0', STR_PAD_LEFT);

            $statement = $this->connection->prepare(
                'INSERT INTO products (
                    product_code,
                    product_name,
                    min_stock,
                    base_unit,
                    purchase_unit,
                    unit_price,
                    description,
                    category_id,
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
                $category_id,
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
        string $category_id,
        int $quantity_perunit,
    ): bool {
        try {
            $statement = $this->connection->prepare(
                'UPDATE products
                SET product_name = ?,
                    min_stock = ?,
                    base_unit = ?,
                    purchase_unit = ?,
                    unit_price = ?,
                    description = ?,
                    category_id = ?,
                    quantity_perunit = ?
                WHERE product_id = ?'
            );

            $statement->bind_param(
                'sississii',
                $product_name,
                $min_stock,
                $base_unit,
                $purchase_unit,
                $unit_price,
                $description,
                $category_id,
                $quantity_perunit,
                $productId
            );

            $result = $statement->execute();
            $statement->close();

            return $result;
        } catch (\Throwable $e) {
            error_log('Gagal memperbarui produk: ' . $e->getMessage());

            return false;
        }
    }


    
    public function getRelationCounts(int $productId): array
    {
        $stmt = $this->connection->prepare(
            'SELECT
                (SELECT COUNT(*) FROM product_supplier WHERE product_id = ?) AS suppliers,
                (SELECT COUNT(*) FROM stock_ins WHERE product_id = ?) AS stock_ins,
                (SELECT COUNT(*) FROM stock_outs WHERE product_id = ?) AS stock_outs'
        );
        $stmt->bind_param('iii', $productId, $productId, $productId);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc() ?: [];
        $stmt->close();

        $suppliers = (int) ($row['suppliers'] ?? 0);
        $stockIns  = (int) ($row['stock_ins'] ?? 0);
        $stockOuts = (int) ($row['stock_outs'] ?? 0);

        return [
            'suppliers'  => $suppliers,
            'stock_ins'  => $stockIns,
            'stock_outs' => $stockOuts,
            'total'      => $suppliers + $stockIns + $stockOuts,
        ];
    }

    public function deleteProduct(int $productId): bool
    {
        
        try {
            $statement = $this->connection->prepare(
                'DELETE FROM products WHERE product_id = ?'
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