<?php

declare(strict_types=1);

namespace App\Controllers;

final class SupllierControllers
{
    public function showSuppliers(): void
    {
        require BASE_PATH . '/views/dashboard/supplier.php';
    }
}
