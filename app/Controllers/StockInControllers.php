<?php

declare(strict_types=1);

namespace App\Controllers;


final class StockInControllers
{
    public function showStockIn(): void
    {
        require BASE_PATH . '/views/dashboard/stock_in.php';
    }
}