<?php

declare(strict_types=1);

namespace App\Controllers;


final class StockOutControllers
{
    public function showStockOut(): void
    {
        require BASE_PATH . '/views/dashboard/stock_out.php';
    }
}