<?php

declare(strict_types=1);

namespace App\Models;

final class CategoryModels
{
    private \mysqli $connection;

    public function __construct()
    {
        $this->connection = require dirname(__DIR__, 2) . "/config/database.php";
    }

    public function countCategories(string $search = ''): int
    {
        if ($search !== '') {
            $stmt = $this->connection->prepare(
                'SELECT COUNT(*) AS total FROM categories WHERE category_name LIKE ? OR category_code LIKE ?'
            );
            $like = '%' . $search . '%';
            $stmt->bind_param('ss', $like, $like);
            $stmt->execute();
            $total = (int) ($stmt->get_result()->fetch_assoc()['total'] ?? 0);
            $stmt->close();
            return $total;
        }

        $result = $this->connection->query('SELECT COUNT(*) AS total FROM categories');
        $total = (int) ($result->fetch_assoc()['total'] ?? 0);
        $result->free();
        return $total;
    }

    public function getAllCategory(string $search = '', ?int $limit = null, int $offset = 0): array
    {
        $sql = 'SELECT category_id, category_code, category_name, description FROM categories';

        if ($search !== '') {
            $sql .= ' WHERE category_name LIKE ? OR category_code LIKE ? ORDER BY category_id DESC';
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

        $sql .= ' ORDER BY category_id DESC';
        if ($limit !== null) {
            $stmt = $this->connection->prepare($sql . ' LIMIT ? OFFSET ?');
            $stmt->bind_param('ii', $limit, $offset);
            $stmt->execute();
            $res = $stmt->get_result()->fetch_all(\MYSQLI_ASSOC);
            $stmt->close();
            return $res;
        }

        $result = $this->connection->query($sql);
        $categories = $result->fetch_all(\MYSQLI_ASSOC);
        $result->free();
        return $categories;
    }

    public function existsByName(string $category_name, ?int $exclude_category_id = null): bool
    {
        if ($exclude_category_id !== null) {
            $stmt = $this->connection->prepare(
                'SELECT 1 FROM categories WHERE category_name = ? AND category_id != ? LIMIT 1'
            );
            $stmt->bind_param('si', $category_name, $exclude_category_id);
        } else {
            $stmt = $this->connection->prepare(
                'SELECT 1 FROM categories WHERE category_name = ? LIMIT 1'
            );
            $stmt->bind_param('s', $category_name);
        }
        $stmt->execute();
        $found = $stmt->get_result()->fetch_row() !== null;
        $stmt->close();
        return $found;
    }

    public function categoryExists(int $category_id): bool
    {
        $statement = $this->connection->prepare('SELECT 1 FROM categories WHERE category_id = ? LIMIT 1');
        $statement->bind_param('i', $category_id);
        $statement->execute();
        $exists = $statement->get_result()->num_rows > 0;
        $statement->close();
        return $exists;
    }

    public function createCategory(string $category_name, string $description): bool
    {
        try {
            $this->connection->begin_transaction();

            $year = date('Y');
            $stmt = $this->connection->prepare('SELECT category_code FROM categories WHERE category_code LIKE ? ORDER BY category_id DESC LIMIT 1 FOR UPDATE');
            $prefix = 'CAT-' . $year . '-';
            $like = $prefix . '%';
            $stmt->bind_param('s', $like);
            $stmt->execute();
            $res = $stmt->get_result()->fetch_assoc();
            $stmt->close();

            $nextSeq = 1;
            if ($res && isset($res['category_code'])) {
                $parts = explode('-', $res['category_code']);
                $lastSeq = (int) end($parts);
                $nextSeq = $lastSeq + 1;
            }
            $categoryCode = $prefix . str_pad((string) $nextSeq, 3, '0', STR_PAD_LEFT);

            $statement = $this->connection->prepare(
                'INSERT INTO categories (category_code, category_name, description) VALUES (?, ?, ?)'
            );
            $statement->bind_param('sss', $categoryCode, $category_name, $description);
            $statement->execute();
            $statement->close();

            $this->connection->commit();
            return true;
        } catch (\Throwable $e) {
            $this->connection->rollback();
            error_log('Gagal membuat category: ' . $e->getMessage());
            return false;
        }
    }

    public function updateCategory(int $category_id, string $category_name, string $description): bool
    {
        try {
            $statement = $this->connection->prepare(
                'UPDATE categories SET category_name = ?, description = ? WHERE category_id = ?'
            );
            $statement->bind_param('ssi', $category_name, $description, $category_id);
            $result = $statement->execute();
            $statement->close();
            return $result;
        } catch (\Throwable $e) {
            error_log('Gagal memperbarui category: ' . $e->getMessage());
            return false;
        }
    }

    public function getRelationCounts(int $category_id): array
    {
        $stmt = $this->connection->prepare(
            'SELECT
                (SELECT COUNT(*) FROM products WHERE category_id = ?) AS products,
                (SELECT COUNT(*) FROM product_supplier ps INNER JOIN products p ON p.product_id = ps.product_id WHERE p.category_id = ?) AS suppliers,
                (SELECT COUNT(*) FROM stock_ins si INNER JOIN products p ON p.product_id = si.product_id WHERE p.category_id = ?) AS stock_ins,
                (SELECT COUNT(*) FROM stock_outs so INNER JOIN products p ON p.product_id = so.product_id WHERE p.category_id = ?) AS stock_outs'
        );
        $stmt->bind_param('iiii', $category_id, $category_id, $category_id, $category_id);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc() ?: [];
        $stmt->close();

        $products  = (int) ($row['products'] ?? 0);
        $suppliers = (int) ($row['suppliers'] ?? 0);
        $stockIns  = (int) ($row['stock_ins'] ?? 0);
        $stockOuts = (int) ($row['stock_outs'] ?? 0);

        return [
            'products'   => $products,
            'suppliers'  => $suppliers,
            'stock_ins'  => $stockIns,
            'stock_outs' => $stockOuts,
            'total'      => $products + $suppliers + $stockIns + $stockOuts,
        ];
    }

    public function deleteCategory(int $category_id): bool
    {
        try {
            $statement = $this->connection->prepare('DELETE FROM categories WHERE category_id = ?');
            $statement->bind_param('i', $category_id);
            $statement->execute();
            $affected = $statement->affected_rows;
            $statement->close();
            return $affected > 0;
        } catch (\Throwable $e) {
            error_log('Gagal menghapus category: ' . $e->getMessage());
            if ($e instanceof \mysqli_sql_exception && (int) $e->getCode() === 1451) {
                throw $e;
            }
            return false;
        }
    }
}
