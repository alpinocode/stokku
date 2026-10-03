<?php

declare(strict_types=1);

use App\Controllers\AuthController;

return [
    'GET /' => [AuthController::class, 'showLogin'],
    'POST /login' => [AuthController::class, 'loginPost'],
    'GET /dashboard' => [AuthController::class, 'dashboard'],
    'POST /logout' => [AuthController::class, 'logout'],
    'GET /employees' => [\App\Controllers\EmployeControllers::class, 'showEmployees'],
    'GET /employees/{id}' => [\App\Controllers\EmployeControllers::class, 'showEmployeeDetails'],
    'POST /employees' => [\App\Controllers\EmployeControllers::class, 'createEmployee']
];
