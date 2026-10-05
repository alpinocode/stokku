<?php

declare(strict_types=1);
namespace App\Controllers;

use App\Controllers\AuthControllers;
use \App\Controllers\EmployeControllers;
use \App\Controllers\ProductControllers;
use \App\Controllers\SupllierControllers;
use \App\Controllers\StockInControllers;
use \App\Controllers\StockOutControllers;

return [
    'GET /' => [AuthControllers::class, 'showLogin'],
    'POST /login' => [AuthControllers::class, 'loginPost'],
    'GET /dashboard' => [AuthControllers::class, 'dashboard'],
    'POST /logout' => [AuthControllers::class, 'logout'],
    'GET /employees' => [EmployeControllers::class, 'showEmployees'],
    'GET /employees/{id}' => [EmployeControllers::class, 'showEmployeeDetails'],
    'POST /employees' => [EmployeControllers::class, 'createEmployee'],
    'DELETE /employees/{id}' => [EmployeControllers::class, 'deleteEmployee'],
    'GET /products' => [ProductControllers::class, 'showProducts'],
    'GET /products/{id}' => [ProductControllers::class, 'showProductDetails'],
    'POST /products' => [ProductControllers::class, 'createProduct'],
    'GET /suppliers' => [SupllierControllers::class, 'showSuppliers'],
    'GET /stock-in' => [StockInControllers::class, 'showStockIn'],
    'GET /stock-out' => [StockOutControllers::class, 'showStockOut']
];
