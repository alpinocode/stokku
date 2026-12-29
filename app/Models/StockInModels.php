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

    public function countStockIn(): int
    {
        $result = $this->connection->query('SELECT COUNT(*) AS total FROM stock_ins');
        $total = (int) ($result->fetch_assoc()['total'] ?? 0);
        $result->free();
        return $total;
    }

    public function getAllStockIn(?int $limit = null, int $offset = 0): array
    {
        $sql = 'SELECT si.*,
                    p.product_name, p.product_code, p.purchase_unit, p.base_unit, p.quantity_perunit,
                    s.name_company AS supplier_company,
                    u.name AS user_name, u.role AS user_role
             FROM stock_ins si
             LEFT JOIN products  p ON p.product_id  = si.product_id
             LEFT JOIN suppliers s ON s.supplier_id = si.supplier_id
             LEFT JOIN users     u ON u.user_id     = si.user_id
             ORDER BY si.transaction_code DESC';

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
            'SELECT product_id, product_name, product_code, purchase_unit, base_unit, quantity_perunit
             FROM products ORDER BY product_name ASC'
        );
        $products = $result->fetch_all(\MYSQLI_ASSOC);
        $result->free();

        $result = $this->connection->query(
            'SELECT ps.product_id, s.supplier_id, s.name_company
             FROM product_supplier ps
             INNER JOIN suppliers s ON s.supplier_id = ps.supplier_id
             ORDER BY s.name_company ASC'
        );
        $byProduct = [];
        foreach ($result->fetch_all(\MYSQLI_ASSOC) as $row) {
            $byProduct[(int) $row['product_id']][] = [
                'supplier_id' => (int) $row['supplier_id'],
                'name'        => (string) $row['name_company'],
            ];
        }
        $result->free();

        foreach ($products as &$product) {
            $product['suppliers'] = $byProduct[(int) $product['product_id']] ?? [];
        }
        unset($product);

        return $products;
    }

    public function getAllSupplierOptions(): array
    {
        $result = $this->connection->query(
            'SELECT supplier_id, name_company FROM suppliers ORDER BY name_company ASC'
        );
        $suppliers = $result->fetch_all(\MYSQLI_ASSOC);
        $result->free();
        return $suppliers;
    }

    public function isSupplierOfProduct(int $supplier_id, int $product_id): bool
    {
        $statement = $this->connection->prepare(
            'SELECT 1 FROM product_supplier WHERE supplier_id = ? AND product_id = ? LIMIT 1'
        );
        $statement->bind_param('ii', $supplier_id, $product_id);
        $statement->execute();
        $exists = $statement->get_result()->num_rows > 0;
        $statement->close();
        return $exists;
    }

    public function createStockIn(
        string $transaction_code,
        int $product_id,
        int $supplier_id,
        int $user_id,
        int $quantity,
        int $price_stock_in,
        string $description
    ): bool {
        try {
            $this->connection->begin_transaction();

            $statement = $this->connection->prepare(
                'SELECT quantity_perunit FROM products WHERE product_id = ? FOR UPDATE'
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
                'INSERT INTO stock_ins (transaction_code, product_id, supplier_id, user_id, quantity, price_stock_in, description)
                 VALUES (?, ?, ?, ?, ?, ?, ?)'
            );
            $statement->bind_param(
                'siiiiis',
                $transaction_code,
                $product_id,
                $supplier_id,
                $user_id,
                $quantity,
                $price_stock_in,
                $description
            );
            $statement->execute();
            $statement->close();

            $statement = $this->connection->prepare(
                'UPDATE products SET stock = stock + ? WHERE product_id = ?'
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