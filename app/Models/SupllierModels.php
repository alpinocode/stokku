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

    public function getAllSupplier(): array
    {
        $result = $this->connection->query('SELECT * FROM supplier ORDER BY user_id DESC');
        return $result->fetch_all(\MYSQLI_ASSOC);
    }

    public function createSupplier(
        string $supplier_name,
        string $name_company,
        string $phone_number,
        array $product_id
    ): bool {
        try {

            $this->connection->begin_transaction();

            $statement = $this->connection->prepare(
                'INSERT INTO supplier 
                (supplier_name, name_company, phone_number) 
                VALUES (?, ?, ?)'
            );

            $statement->bind_param(
                'sss',
                $supplier_name,
                $name_company,
                $phone_number
            );

            $statement->execute();

            $supplier_id = $this->connection->insert_id;

            $statement->close();


            $relation = $this->connection->prepare(
                'INSERT INTO product_supplier
                (supplier_id, product_id)
                VALUES (?, ?)'
            );

            foreach ($product_id as $product_ids) {
                $product_ids = (int) $product_ids;
                $relation->bind_param(
                    'ii',
                    $supplier_id,
                    $product_ids
                );
                $relation->execute();
            }
            $relation->close();

            $this->connection->commit();

            return true;

        } catch (\Throwable $e) {

            $this->connection->rollback();
            return false;
        }
    }

    public function updateSupplier(
        int $supplier_id,
        string $supplier_name,
        string $name_company,
        string $phone_number,
        array $product_id
    ): bool {
          try {
            $this->connection->begin_transaction();

            $supplier_id = (int) $supplier_id;

            $statement = $this->connection->prepare(
                'UPDATE supplier
                 SET supplier_name = ?,
                     name_company = ?,
                     phone_number = ?
                 WHERE supplier_id = ?'
            );

            $statement->bind_param(
                'sssi',
                $supplier_name,
                $name_company,
                $phone_number,
                $supplier_id
            );

            $statement->execute();
            $statement->close();

            $deleteRelation = $this->connection->prepare(
                'DELETE FROM product_supplier
                 WHERE supplier_id = ?'
            );

            $deleteRelation->bind_param(
                'i',
                $supplier_id
            );

            $deleteRelation->execute();
            $deleteRelation->close();

            if (!empty($product_ids)) {

                $relation = $this->connection->prepare(
                    'INSERT INTO product_supplier
                     (supplier_id, product_id)
                     VALUES (?, ?)'
                );

                foreach ($product_ids as $product_id) {

                    $product_id = (int) $product_id;

                    $relation->bind_param(
                        'ii',
                        $supplier_id,
                        $product_id
                    );

                    $relation->execute();
                }

                $relation->close();
            }

            $this->connection->commit();

            return true;

        } catch (\Throwable $e) {
            $this->connection->rollback();

            return false;
        }
    }

    public function deleteSupplier(int $supplier_id): bool
    {
        try {
            $this->connection->begin_transaction();

            $statementRelation = $this->connection->prepare(
                'DELETE FROM product_supplier
                WHERE supplier_id = ?'
            );

            $statementRelation->bind_param(
                'i',
                $supplier_id
            );

            $statementRelation->execute();
            $statementRelation->close();

            $statement = $this->connection->prepare(
                'DELETE FROM supplier
                WHERE supplier_id = ?'
            );

            $statement->bind_param(
                'i',
                $supplier_id
            );

            $statement->execute();

            $affectedRows = $statement->affected_rows;

            $statement->close();

            $this->connection->commit();

            return $affectedRows > 0;

        } catch (\Throwable $th) {

            $this->connection->rollback();

            return false;
        }
    }
}