<?php

declare(strict_types=1);

namespace App\Models;

final class DashboardModel
{
    private \mysqli $connection;

    public function __construct()
    {
        $this->connection = require dirname(__DIR__, 2) . '/config/database.php';
    }

    public function overview(): array
    {
        $summaryResult = $this->connection->query(
            'SELECT COUNT(*) AS product_count, COALESCE(SUM(stock), 0) AS total_stock, COALESCE(SUM(CASE WHEN stock <= min_stock THEN 1 ELSE 0 END), 0) AS low_stock_count, COALESCE(SUM(stock * unit_price), 0) AS inventory_value FROM product'
        );
        $summary = $summaryResult->fetch_assoc();

        $supplierResult = $this->connection->query('SELECT COUNT(*) AS supplier_count FROM supplier');
        $summary['supplier_count'] = (int) $supplierResult->fetch_assoc()['supplier_count'];

        $productsResult = $this->connection->query(
            'SELECT product_id, product_code, product_name, category, stock, min_stock, base_unit, unit_price FROM product ORDER BY product_id DESC LIMIT 5'
        );
        $latestProducts = $productsResult->fetch_all(\MYSQLI_ASSOC);

        $lowStockResult = $this->connection->query(
            'SELECT product_id, product_code, product_name, stock, min_stock, base_unit FROM product WHERE stock <= min_stock ORDER BY (min_stock - stock) DESC, product_name LIMIT 3'
        );
        $lowStockProducts = $lowStockResult->fetch_all(\MYSQLI_ASSOC);

        $activityResult = $this->connection->query(
            'SELECT DATE(created_at) AS activity_date, SUM(stock_in) AS stock_in, SUM(stock_out) AS stock_out FROM (SELECT created_at, quantity AS stock_in, 0 AS stock_out FROM stock_in WHERE created_at >= CURRENT_DATE - INTERVAL 6 DAY UNION ALL SELECT created_at, 0 AS stock_in, quantity AS stock_out FROM stock_out WHERE created_at >= CURRENT_DATE - INTERVAL 6 DAY) movements GROUP BY DATE(created_at)'
        );
        $activityRows = $activityResult->fetch_all(\MYSQLI_ASSOC);
        $activityByDate = [];

        foreach ($activityRows as $activityRow) {
            $activityByDate[$activityRow['activity_date']] = $activityRow;
        }

        $activity = [];
        $today = new \DateTimeImmutable('today');
        $dayNames = ['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'];

        for ($offset = 6; $offset >= 0; $offset--) {
            $date = $today->modify("-{$offset} days")->format('Y-m-d');
            $dayIndex = (int) $today->modify("-{$offset} days")->format('N') - 1;
            $row = $activityByDate[$date] ?? [];
            $activity[] = [
                'date' => $date,
                'label' => $dayNames[$dayIndex],
                'stock_in' => (float) ($row['stock_in'] ?? 0),
                'stock_out' => (float) ($row['stock_out'] ?? 0),
            ];
        }

        return [
            'summary' => $summary,
            'latest_products' => $latestProducts,
            'low_stock_products' => $lowStockProducts,
            'activity' => $activity,
        ];
    }
}