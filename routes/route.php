<?php

declare(strict_types=1);
namespace App\Controllers;

use App\Controllers\AuthControllers;
use \App\Controllers\EmployeControllers;
use \App\Controllers\ProductControllers;
use \App\Controllers\SupllierControllers;
use \App\Controllers\StockInController;
use \App\Controllers\StockOutControllers;
use \App\Controllers\CategoryControllers;
use \App\Controllers\ReportControllers;

return [
    'GET /' => [AuthControllers::class, 'showLogin'],
    'POST /login' => [AuthControllers::class, 'loginPost'],
    'GET /dashboard' => [AuthControllers::class, 'dashboard'],
    'POST /logout' => [AuthControllers::class, 'logout'],
    'GET /employees' => [EmployeControllers::class, 'showEmployees'],
    'GET /employees/{id}' => [EmployeControllers::class, 'showEmployeeDetails'],
    'POST /employees' => [EmployeControllers::class, 'createEmployee'],
    'PATCH /employees/{id}' => [EmployeControllers::class, 'updateEmployee'],
    'DELETE /employees/{id}' => [EmployeControllers::class, 'deleteEmployee'],
    'GET /products' => [ProductControllers::class, 'showProducts'],
    'GET /products/{id}' => [ProductControllers::class, 'showProductDetails'],
    'POST /products/create' => [ProductControllers::class, 'createProduct'],
    'PATCH /products/{id}' => [ProductControllers::class, 'updateProduct'],
    'DELETE /products/{id}' => [ProductControllers::class, 'deleteProduct'],
    'GET /categories' => [CategoryControllers::class, 'showCategory'],
    'POST /categories/create' => [CategoryControllers::class, 'createCategory'],
    'GET /categories/{id}/edit' => [CategoryControllers::class, 'showEditCategoryForm'],
    'PATCH /categories/{id}' => [CategoryControllers::class, 'updateCategory'],   
    'DELETE /categories/{id}' => [CategoryControllers::class, 'deleteCategory'],
    'GET /suppliers' => [SupllierControllers::class, 'showSuppliers'],
    'POST /suppliers/create' => [SupllierControllers::class, 'createSupplier'],
    'GET /suppliers/{id}/edit' => [SupllierControllers::class, 'showEditSupplierForm'],
    'POST /suppliers/{id}/edit' => [SupllierControllers::class, 'updateSupplier'],
    'PATCH /suppliers/{id}' => [SupllierControllers::class, 'updateSupplier'],
    'DELETE /suppliers/{id}' => [SupllierControllers::class, 'deleteSupplier'],
    'GET /stock-in' => [StockInController::class, 'showStockIn'],
    'POST /stock-in/create' => [StockInController::class, 'createStockIn'],
    'GET /stock-out' => [StockOutControllers::class, 'showStockOut'],
    'POST /stock-out/create' => [StockOutControllers::class, 'createStockOut'],
    'GET /laporan' => [ReportControllers::class, 'showReport'],
    'GET /report' => [ReportControllers::class, 'showReport']
];
