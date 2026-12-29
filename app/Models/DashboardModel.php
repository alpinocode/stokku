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
            'SELECT COUNT(*) AS product_count,
                    COALESCE(SUM(stock), 0) AS total_stock,
                    COALESCE(SUM(CASE WHEN stock <= 0 THEN 1 ELSE 0 END), 0) AS out_of_stock_count,
                    COALESCE(SUM(CASE WHEN stock > 0 AND stock <= min_stock THEN 1 ELSE 0 END), 0) AS low_stock_count,
                    COALESCE(SUM(stock * unit_price), 0) AS inventory_value
             FROM products'
        );
        $summary = $summaryResult->fetch_assoc();

        $since30 = (new \DateTimeImmutable('today'))->modify('-29 days')->format('Y-m-d') . ' 00:00:00';
        $topStmt = $this->connection->prepare(
            'SELECT p.product_id, p.product_code, p.product_name, p.base_unit, p.stock, p.min_stock,
                    c.category_name,
                    SUM(so.quantity) AS sold_qty,
                    COALESCE(SUM(so.price_stock_out), 0) AS sold_revenue
             FROM stock_outs so
             INNER JOIN products p ON p.product_id = so.product_id
             LEFT JOIN categories c ON c.category_id = p.category_id
             WHERE so.reason = \'sold\' AND so.transaction_date >= ?
             GROUP BY p.product_id, p.product_code, p.product_name, p.base_unit, p.stock, p.min_stock, c.category_name
             ORDER BY sold_qty DESC, sold_revenue DESC
             LIMIT 5'
        );
        $topStmt->bind_param('s', $since30);
        $topStmt->execute();
        $topSellingProducts = $topStmt->get_result()->fetch_all(\MYSQLI_ASSOC);
        $topStmt->close();

        $lowStockResult = $this->connection->query(
            'SELECT product_id, product_code, product_name, stock, min_stock, base_unit
             FROM products
             WHERE stock <= min_stock
             ORDER BY (stock <= 0) DESC, (min_stock - stock) DESC, product_name ASC
             LIMIT 50'
        );
        $lowStockProducts = $lowStockResult->fetch_all(\MYSQLI_ASSOC);

        $chart = $this->getProductActivityChart();

        return [
            'summary'              => $summary,
            'top_selling_products' => $topSellingProducts,
            'low_stock_products'   => $lowStockProducts,
            'chart_days'           => $chart['days'],
            'chart_products'       => $chart['products'],
        ];
    }

    public function getProductActivityChart(): array
    {
        $today = new \DateTimeImmutable('today');
        $since = $today->modify('-6 days')->format('Y-m-d');

        $dayNames = ['Min', 'Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab'];
        $days = [];
        $dates = [];
        for ($offset = 6; $offset >= 0; $offset--) {
            $day = $today->modify("-{$offset} days");
            $dateStr = $day->format('Y-m-d');
            $dates[] = $dateStr;
            $days[] = $dayNames[(int) $day->format('w')];
        }

        $productsResult = $this->connection->query(
            'SELECT product_id, product_code, product_name, base_unit, quantity_perunit
             FROM products
             ORDER BY product_name ASC'
        );
        $products = $productsResult->fetch_all(\MYSQLI_ASSOC);

        $activityData = [];
        $dateIndexMap = array_flip($dates);

        foreach ($products as $p) {
            $code = (string) $p['product_code'];
            $activityData[$code] = [
                'name'       => (string) $p['product_name'],
                'unit'       => (string) $p['base_unit'],
                'masuk'      => array_fill(0, 7, 0),
                'terjual'    => array_fill(0, 7, 0),
                'kadaluarsa' => array_fill(0, 7, 0),
                'rusak'      => array_fill(0, 7, 0),
            ];
        }

        $productIdToCode = [];
        foreach ($products as $p) {
            $productIdToCode[(int) $p['product_id']] = (string) $p['product_code'];
        }

        $sinceTs = $since . ' 00:00:00';

        $statement = $this->connection->prepare(
            'SELECT si.product_id,
                    DATE(si.transaction_date) AS date_val,
                    SUM(si.quantity * p.quantity_perunit) AS total_base
             FROM stock_ins si
             INNER JOIN products p ON p.product_id = si.product_id
             WHERE si.transaction_date >= ?
             GROUP BY si.product_id, DATE(si.transaction_date)'
        );
        $statement->bind_param('s', $sinceTs);
        $statement->execute();
        $inRows = $statement->get_result()->fetch_all(\MYSQLI_ASSOC);
        $statement->close();

        $statement = $this->connection->prepare(
            'SELECT so.product_id,
                    so.reason,
                    DATE(so.transaction_date) AS date_val,
                    SUM(so.quantity) AS total_qty
             FROM stock_outs so
             WHERE so.transaction_date >= ?
             GROUP BY so.product_id, so.reason, DATE(so.transaction_date)'
        );
        $statement->bind_param('s', $sinceTs);
        $statement->execute();
        $outRows = $statement->get_result()->fetch_all(\MYSQLI_ASSOC);
        $statement->close();

        foreach ($inRows as $r) {
            $code = $productIdToCode[(int) $r['product_id']] ?? null;
            $d = (string) ($r['date_val'] ?? '');
            if ($code && isset($activityData[$code], $dateIndexMap[$d])) {
                $idx = $dateIndexMap[$d];
                $activityData[$code]['masuk'][$idx] = (int) $r['total_base'];
            }
        }

        foreach ($outRows as $r) {
            $code = $productIdToCode[(int) $r['product_id']] ?? null;
            $d = (string) ($r['date_val'] ?? '');
            if ($code && isset($activityData[$code], $dateIndexMap[$d])) {
                $idx = $dateIndexMap[$d];
                $reason = strtolower(trim((string) $r['reason']));
                if ($reason === 'sold' || $reason === 'terjual') {
                    $activityData[$code]['terjual'][$idx] = (int) $r['total_qty'];
                } elseif ($reason === 'expired' || $reason === 'kadaluarsa') {
                    $activityData[$code]['kadaluarsa'][$idx] = (int) $r['total_qty'];
                } elseif ($reason === 'damaged' || $reason === 'rusak') {
                    $activityData[$code]['rusak'][$idx] = (int) $r['total_qty'];
                }
            }
        }

        return [
            'days'     => $days,
            'products' => $activityData,
        ];
    }
}