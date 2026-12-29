<?php

declare(strict_types=1);

namespace App\Models;

final class NotificationModels
{
    private \mysqli $connection;

    public function __construct()
    {
        $this->connection = require dirname(__DIR__, 2) . '/config/database.php';
    }


    public function getLowStock(int $limit = 3): array
    {
        $result = $this->connection->query('SELECT COUNT(*) AS total FROM products WHERE stock <= min_stock');
        $count = (int) $result->fetch_assoc()['total'];
        $result->free();

        if ($count === 0) {
            return ['count' => 0, 'items' => []];
        }

        $statement = $this->connection->prepare(
            'SELECT product_id, product_name, stock, min_stock, base_unit
             FROM products
             WHERE stock <= min_stock
             ORDER BY (stock <= 0) DESC, (min_stock - stock) DESC, product_name ASC
             LIMIT ?'
        );
        $statement->bind_param('i', $limit);
        $statement->execute();
        $items = $statement->get_result()->fetch_all(\MYSQLI_ASSOC);
        $statement->close();

        return ['count' => $count, 'items' => $items];
    }
}