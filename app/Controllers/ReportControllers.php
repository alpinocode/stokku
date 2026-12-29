<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\ReportModels;
use App\Middleware\AuthMiddleware;

final class ReportControllers
{
    private const MAX_RANGE_DAYS = 366;

    public function showReport(): void
    {
        AuthMiddleware::require(['owner']);

        $today = new \DateTimeImmutable('today');
        $hasSubmitted = array_key_exists('startDate', $_GET) || array_key_exists('endDate', $_GET);
        $rawStart = isset($_GET['startDate']) && is_string($_GET['startDate']) ? trim($_GET['startDate']) : '';
        $rawEnd   = isset($_GET['endDate']) && is_string($_GET['endDate']) ? trim($_GET['endDate']) : '';

        $parsedStart = $this->readDate('startDate');
        $parsedEnd   = $this->readDate('endDate');

        $startDate = $hasSubmitted ? $rawStart : $today->modify('first day of this month')->format('Y-m-d');
        $endDate   = $hasSubmitted ? $rawEnd : $today->format('Y-m-d');

        $rawProductId = $_GET['productId'] ?? '';
        $selectedProductId = (is_string($rawProductId) && ctype_digit($rawProductId) && (int) $rawProductId > 0)
            ? (int) $rawProductId
            : null;

        $report = null;
        $reportError = null;
        $invalidStart = false;
        $invalidEnd = false;
        $products = [];

        try {
            $model = new ReportModels();
            $products = $model->getProductOptions();
        } catch (\Throwable $e) {
            $model = null;
        }

        if ($hasSubmitted && ($rawStart === '' || $rawEnd === '')) {
            $reportError = 'Periode belum diisi. Silakan coba lagi.';
            $invalidStart = $rawStart === '';
            $invalidEnd = $rawEnd === '';
        } elseif ($hasSubmitted && ($parsedStart === null || $parsedEnd === null)) {
            $reportError = 'Periode laporan tidak valid. Silakan pilih periode yang sesuai.';
            $invalidStart = $parsedStart === null;
            $invalidEnd = $parsedEnd === null;
        } else {
            $start = new \DateTimeImmutable($parsedStart ?? $startDate);
            $end   = new \DateTimeImmutable($parsedEnd ?? $endDate);

            if ($start > $end) {
                $reportError = 'Periode laporan tidak valid. Silakan pilih periode yang sesuai.';
                $invalidStart = true;
                $invalidEnd = true;
            } elseif ($start->diff($end)->days > self::MAX_RANGE_DAYS) {
                $reportError = 'Rentang periode maksimal ' . self::MAX_RANGE_DAYS . ' hari.';
                $invalidStart = true;
                $invalidEnd = true;
            } else {
                try {
                    $model = $model ?? new ReportModels();
                    $startStr = $start->format('Y-m-d');
                    $endStr = $end->format('Y-m-d');
                    $movements = $model->getMovements($startStr, $endStr, $selectedProductId);
                    $truncated = count($movements) > ReportModels::MOVEMENT_LIMIT;

                    $report = [
                        'summary'    => $model->getSummary($startStr, $endStr, $selectedProductId),
                        'movements'  => array_slice($movements, 0, ReportModels::MOVEMENT_LIMIT),
                        'lastPrices' => $model->getLastPurchasePrices(),
                        'truncated'  => $truncated,
                    ];
                } catch (\Throwable $e) {
                    http_response_code(500);
                    error_log('Kesalahan pada server: ' . $e->getMessage());
                    $reportError = 'Laporan belum dapat dimuat. Coba lagi nanti.';
                    if (strtolower((string) ($_SESSION['user']['role'] ?? '')) === 'owner') {
                        $reportError .= ' Detail teknis: ' . $e->getMessage();
                    }
                }
            }
        }

        if ($reportError !== null && http_response_code() === 200) {
            http_response_code(422);
        }

        require BASE_PATH . '/views/dashboard/report.php';
    }

    private function readDate(string $key): ?string
    {
        $value = $_GET[$key] ?? null;
        if (!is_string($value)) {
            return null;
        }
        $date = \DateTimeImmutable::createFromFormat('!Y-m-d', $value);
        return ($date !== false && $date->format('Y-m-d') === $value) ? $value : null;
    }
}