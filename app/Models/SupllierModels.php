<?php

declare(strict_types=1);

namespace App\Models;

final class SupllierModels
{
    private \mysqli $connection;

    public function __construct()
    {
        $this->connection = require dirname(__DIR__, 2) . '/config/database.php';
    }

    public function countSuppliers(string $search = ''): int
    {
        if ($search !== '') {
            $stmt = $this->connection->prepare(
                'SELECT COUNT(*) AS total FROM suppliers WHERE name_company LIKE ? OR contact_person LIKE ?'
            );
            $like = '%' . $search . '%';
            $stmt->bind_param('ss', $like, $like);
            $stmt->execute();
            $total = (int) ($stmt->get_result()->fetch_assoc()['total'] ?? 0);
            $stmt->close();
            return $total;
        }

        $result = $this->connection->query('SELECT COUNT(*) AS total FROM suppliers');
        $total = (int) ($result->fetch_assoc()['total'] ?? 0);
        $result->free();
        return $total;
    }

    public function getAllSupplier(string $search = '', ?int $limit = null, int $offset = 0): array
    {
        $sql = 'SELECT supplier_id, name_company, contact_person, phone_number FROM suppliers';

        if ($search !== '') {
            $sql .= ' WHERE name_company LIKE ? OR contact_person LIKE ? ORDER BY supplier_id DESC';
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

        $sql .= ' ORDER BY supplier_id DESC';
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


    public function getAllSuppliersWithProducts(string $search = '', ?int $limit = null, int $offset = 0): array
    {
        $suppliers = $this->getAllSupplier($search, $limit, $offset);
        if ($suppliers === []) {
            return [];
        }

        $supplierIds = array_values(array_unique(array_map(
            static fn(array $s): int => (int) $s['supplier_id'],
            $suppliers
        )));
        $placeholders = implode(',', array_fill(0, count($supplierIds), '?'));
        $types = str_repeat('i', count($supplierIds));

        $stmt = $this->connection->prepare(
            "SELECT ps.supplier_id, p.product_id, p.product_name
             FROM product_supplier ps
             INNER JOIN products p ON p.product_id = ps.product_id
             WHERE ps.supplier_id IN ({$placeholders})
             ORDER BY p.product_name"
        );
        $stmt->bind_param($types, ...$supplierIds);
        $stmt->execute();
        $rows = $stmt->get_result()->fetch_all(\MYSQLI_ASSOC);
        $stmt->close();

        $bySupplier = [];
        foreach ($rows as $row) {
            $bySupplier[(int) $row['supplier_id']][] = [
                'product_id' => (int) $row['product_id'],
                'product_name' => $row['product_name'],
            ];
        }

        foreach ($suppliers as &$supplier) {
            $supplier['products'] = $bySupplier[(int) $supplier['supplier_id']] ?? [];
        }
        unset($supplier);

        return $suppliers;
    }

    public function getAllProductOptions(): array
    {
        $result = $this->connection->query('SELECT product_id, product_code, product_name FROM products ORDER BY product_name');
        return $result->fetch_all(\MYSQLI_ASSOC);
    }

    public function existsByCompanyName(string $name_company, ?int $exclude_supplier_id = null): bool
    {
        if ($exclude_supplier_id !== null) {
            $stmt = $this->connection->prepare(
                'SELECT 1 FROM suppliers WHERE name_company = ? AND supplier_id != ? LIMIT 1'
            );
            $stmt->bind_param('si', $name_company, $exclude_supplier_id);
        } else {
            $stmt = $this->connection->prepare(
                'SELECT 1 FROM suppliers WHERE name_company = ? LIMIT 1'
            );
            $stmt->bind_param('s', $name_company);
        }
        $stmt->execute();
        $found = $stmt->get_result()->fetch_row() !== null;
        $stmt->close();
        return $found;
    }

    public function createSupplier(
        string $contact_person,
        string $name_company,
        string $phone_number,
        array $product_id
    ): bool {
        try {
            $this->connection->begin_transaction();

            $statement = $this->connection->prepare(
                'INSERT INTO suppliers (contact_person, name_company, phone_number) VALUES (?, ?, ?)'
            );
            $statement->bind_param('sss', $contact_person, $name_company, $phone_number);
            $statement->execute();
            $supplier_id = $this->connection->insert_id;
            $statement->close();

            $this->insertRelations($supplier_id, $product_id);

            $this->connection->commit();
            return true;
        } catch (\Throwable $e) {
            $this->connection->rollback();
            error_log('createSupplier gagal: ' . $e->getMessage());
            return false;
        }
    }

    public function updateSupplier(
        int $supplier_id,
        string $contact_person,
        string $name_company,
        string $phone_number,
        array $product_id
    ): bool {
        try {
            $this->connection->begin_transaction();

            $statement = $this->connection->prepare(
                'UPDATE suppliers
                 SET contact_person = ?, name_company = ?, phone_number = ?
                 WHERE supplier_id = ?'
            );
            $statement->bind_param('sssi', $contact_person, $name_company, $phone_number, $supplier_id);
            $statement->execute();
            $statement->close();

            $deleteRelation = $this->connection->prepare('DELETE FROM product_supplier WHERE supplier_id = ?');
            $deleteRelation->bind_param('i', $supplier_id);
            $deleteRelation->execute();
            $deleteRelation->close();

            $this->insertRelations($supplier_id, $product_id);

            $this->connection->commit();
            return true;
        } catch (\Throwable $e) {
            $this->connection->rollback();
            error_log('updateSupplier gagal: ' . $e->getMessage());
            return false;
        }
    }

    public function getRelationCounts(int $supplier_id): array
    {
        $stmt = $this->connection->prepare(
            'SELECT
                (SELECT COUNT(*) FROM product_supplier WHERE supplier_id = ?) AS products,
                (SELECT COUNT(*) FROM stock_ins WHERE supplier_id = ?) AS stock_ins'
        );
        $stmt->bind_param('ii', $supplier_id, $supplier_id);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc() ?: [];
        $stmt->close();

        $products = (int) ($row['products'] ?? 0);
        $stockIns = (int) ($row['stock_ins'] ?? 0);

        return [
            'products' => $products,
            'stock_ins' => $stockIns,
            'total' => $products + $stockIns,
        ];
    }

    public function deleteSupplier(int $supplier_id): bool
    {
        try {
            $this->connection->begin_transaction();

            $statementRelation = $this->connection->prepare('DELETE FROM product_supplier WHERE supplier_id = ?');
            $statementRelation->bind_param('i', $supplier_id);
            $statementRelation->execute();
            $statementRelation->close();

            $statement = $this->connection->prepare('DELETE FROM suppliers WHERE supplier_id = ?');
            $statement->bind_param('i', $supplier_id);
            $statement->execute();
            $affectedRows = $statement->affected_rows;
            $statement->close();

            $this->connection->commit();
            return $affectedRows > 0;
        } catch (\Throwable $e) {
            $this->connection->rollback();
            error_log('deleteSupplier gagal: ' . $e->getMessage());
            if ($e instanceof \mysqli_sql_exception && (int) $e->getCode() === 1451) {
                throw $e;
            }
            return false;
        }
    }

    private function insertRelations(int $supplier_id, array $productIds): void
    {
        $productIds = array_values(array_unique(array_filter(array_map('intval', $productIds), static fn(int $id): bool => $id > 0)));
        if ($productIds === []) {
            return;
        }

        $relation = $this->connection->prepare('INSERT INTO product_supplier (supplier_id, product_id) VALUES (?, ?)');
        foreach ($productIds as $productId) {
            $relation->bind_param('ii', $supplier_id, $productId);
            $relation->execute();
        }
        $relation->close();
    }
}