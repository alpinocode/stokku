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

    public function createProduct(string $product_code, string $product_name,  int $min_stock, string $base_unit, string $purchase_unit, int $unit_price,  string $description, string $category, int $stock): bool
    {
        $statement = $this->connection->prepare('INSERT INTO product (product_code, product_name, min_stock, base_unit, purchase_unit, unit_price, description, category, stock) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)');
        $statement->bind_param('ssississi', $product_code, $product_name, $min_stock, $base_unit, $purchase_unit, $unit_price, $description, $category, $stock);
        $result = $statement->execute();
        $statement->close();

        return $result;
    }
}