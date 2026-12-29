<?php

declare(strict_types=1);

namespace App\Models;

final class ReportModels
{
    public const MOVEMENT_LIMIT = 500;

    private \mysqli $connection;

    public function __construct()
    {
        $this->connection = require dirname(__DIR__, 2) . '/config/database.php';
    }


    public function getProductOptions(): array
    {
        $result = $this->connection->query(
            'SELECT product_id, product_code, product_name FROM products ORDER BY product_name ASC'
        );
        $rows = $result->fetch_all(\MYSQLI_ASSOC);
        $result->free();
        return $rows;
    }

    public function getSummary(string $start, string $end, ?int $productId = null): array
    {
        $startTs = $start . ' 00:00:00';
        $endTs = $end . ' 23:59:59';
        $hasProduct = $productId !== null && $productId > 0;
        $lastPrices = $this->getLastPurchasePrices();

        $inSql = 'SELECT COALESCE(SUM(si.quantity * p.quantity_perunit), 0) AS total_base,
                         COALESCE(SUM(si.quantity * si.price_stock_in), 0) AS total_procurement
                  FROM stock_ins si
                  INNER JOIN products p ON p.product_id = si.product_id
                  WHERE si.transaction_date BETWEEN ? AND ?' . ($hasProduct ? ' AND si.product_id = ?' : '');
        $statement = $this->connection->prepare($inSql);
        if ($hasProduct) {
            $statement->bind_param('ssi', $startTs, $endTs, $productId);
        } else {
            $statement->bind_param('ss', $startTs, $endTs);
        }
        $statement->execute();
        $inRow = $statement->get_result()->fetch_assoc();
        $stockIn = (int) ($inRow['total_base'] ?? 0);
        $procurementValue = (int) ($inRow['total_procurement'] ?? 0);
        $statement->close();

        $outSql = 'SELECT COALESCE(SUM(quantity), 0) AS total_out,
                          COALESCE(SUM(CASE WHEN reason = \'sold\' THEN price_stock_out ELSE 0 END), 0) AS sales
                   FROM stock_outs so
                   WHERE so.transaction_date BETWEEN ? AND ?' . ($hasProduct ? ' AND so.product_id = ?' : '');
        $statement = $this->connection->prepare($outSql);
        if ($hasProduct) {
            $statement->bind_param('ssi', $startTs, $endTs, $productId);
        } else {
            $statement->bind_param('ss', $startTs, $endTs);
        }
        $statement->execute();
        $out = $statement->get_result()->fetch_assoc();
        $statement->close();

        $lossSql = 'SELECT so.product_id, SUM(so.quantity) AS qty, p.quantity_perunit, p.unit_price
                    FROM stock_outs so
                    INNER JOIN products p ON p.product_id = so.product_id
                    WHERE so.reason <> \'sold\' AND so.transaction_date BETWEEN ? AND ?'
                    . ($hasProduct ? ' AND so.product_id = ?' : '') . '
                    GROUP BY so.product_id, p.quantity_perunit, p.unit_price';
        $statement = $this->connection->prepare($lossSql);
        if ($hasProduct) {
            $statement->bind_param('ssi', $startTs, $endTs, $productId);
        } else {
            $statement->bind_param('ss', $startTs, $endTs);
        }
        $statement->execute();
        $lossRows = $statement->get_result()->fetch_all(\MYSQLI_ASSOC);
        $statement->close();

        $loss = 0.0;
        $lossIncomplete = false;
        foreach ($lossRows as $row) {
            $perPack = $lastPrices[(int) $row['product_id']] ?? null;
            $conversion = (int) $row['quantity_perunit'];
            if ($perPack !== null && $conversion > 0) {
                $loss += (int) $row['qty'] * $perPack / $conversion;
            } else {
                $lossIncomplete = true;
                $loss += (int) $row['qty'] * (int) ($row['unit_price'] ?? 0);
            }
        }

        $countSql = 'SELECT COUNT(DISTINCT product_id) AS products_count FROM (
                         SELECT product_id FROM stock_ins WHERE transaction_date BETWEEN ? AND ?' . ($hasProduct ? ' AND product_id = ?' : '') . '
                         UNION
                         SELECT product_id FROM stock_outs WHERE transaction_date BETWEEN ? AND ?' . ($hasProduct ? ' AND product_id = ?' : '') . '
                     ) AS period_products';
        $statement = $this->connection->prepare($countSql);
        if ($hasProduct) {
            $statement->bind_param('ssissi', $startTs, $endTs, $productId, $startTs, $endTs, $productId);
        } else {
            $statement->bind_param('ssss', $startTs, $endTs, $startTs, $endTs);
        }
        $statement->execute();
        $productsCount = (int) ($statement->get_result()->fetch_assoc()['products_count'] ?? 0);
        $statement->close();

        return [
            'inventory_value' => $procurementValue,
            'products_count' => $productsCount,
            'stock_in' => $stockIn,
            'stock_out' => (int) $out['total_out'],
            'sales' => (int) $out['sales'],
            'loss' => (int) round($loss),
            'loss_incomplete' => $lossIncomplete,
        ];
    }


    public function getMovements(string $start, string $end, ?int $productId = null): array
    {
        $startTs = $start . ' 00:00:00';
        $endTs = $end . ' 23:59:59';
        $hasProduct = $productId !== null && $productId > 0;
        $limit = self::MOVEMENT_LIMIT + 1;

        $statement = $this->connection->prepare(
            'SELECT m.type, m.transaction_code, m.product_id, m.quantity, m.price, m.reason, m.transaction_date,
                    p.product_name, p.product_code, p.purchase_unit, p.base_unit, p.quantity_perunit, p.unit_price,
                    s.name_company AS supplier_company,
                    u.name AS user_name, u.role AS user_role
             FROM (
                 SELECT \'Masuk\' AS type, si.transaction_code, si.product_id, si.quantity,
                        si.price_stock_in AS price, NULL AS reason, si.supplier_id, si.user_id, si.transaction_date
                 FROM stock_ins si
                 WHERE si.transaction_date BETWEEN ? AND ?' . ($hasProduct ? ' AND si.product_id = ?' : '') . '
                 UNION ALL
                 SELECT \'Keluar\', so.transaction_code, so.product_id, so.quantity,
                        so.price_stock_out, so.reason, NULL AS supplier_id, so.user_id, so.transaction_date
                 FROM stock_outs so
                 WHERE so.transaction_date BETWEEN ? AND ?' . ($hasProduct ? ' AND so.product_id = ?' : '') . '
             ) m
             LEFT JOIN products  p ON p.product_id  = m.product_id
             LEFT JOIN suppliers s ON s.supplier_id = m.supplier_id
             LEFT JOIN users     u ON u.user_id     = m.user_id
             ORDER BY m.transaction_date DESC, m.transaction_code DESC
             LIMIT ?'
        );
        if ($hasProduct) {
            $statement->bind_param('ssissii', $startTs, $endTs, $productId, $startTs, $endTs, $productId, $limit);
        } else {
            $statement->bind_param('ssssi', $startTs, $endTs, $startTs, $endTs, $limit);
        }
        $statement->execute();
        $rows = $statement->get_result()->fetch_all(\MYSQLI_ASSOC);
        $statement->close();

        return $rows;
    }


    public function getInventoryCostValue(): ?int
    {
        try {
            $result = $this->connection->query(
                'SELECT COALESCE(SUM(
                    CASE 
                        WHEN lp.price IS NOT NULL AND p.quantity_perunit > 0 
                            THEN p.stock * lp.price / p.quantity_perunit 
                        ELSE p.stock * p.unit_price 
                    END
                ), 0) AS value
                 FROM products p
                 LEFT JOIN (' . $this->lastPriceSubquery() . ') lp ON lp.product_id = p.product_id'
            );
            $value = (float) $result->fetch_assoc()['value'];
            $result->free();
            return (int) round($value);
        } catch (\Throwable $e) {
            error_log('Gagal menghitung nilai persediaan: ' . $e->getMessage());
            return null;
        }
    }

    public function getLastPurchasePrices(): array
    {
        try {
            $result = $this->connection->query($this->lastPriceSubquery());
            $prices = [];
            foreach ($result->fetch_all(\MYSQLI_ASSOC) as $row) {
                $prices[(int) $row['product_id']] = (int) $row['price'];
            }
            $result->free();
            return $prices;
        } catch (\Throwable $e) {
            error_log('Gagal membaca harga beli terakhir: ' . $e->getMessage());
            return [];
        }
    }

    private function lastPriceSubquery(): string
    {
        return 'SELECT si.product_id, MAX(si.price_stock_in) AS price
                FROM stock_ins si
                INNER JOIN (
                    SELECT product_id, MAX(transaction_code) AS latest
                    FROM stock_ins GROUP BY product_id
                ) last ON last.product_id = si.product_id AND si.transaction_code = last.latest
                GROUP BY si.product_id';
    }
}