<?php

declare(strict_types=1);

namespace App\Controllers;
use App\Models\EmployeModels;

final class EmployeControllers
{
    public function showEmployees(): void
    {
        $employeModel = new EmployeModels();
        $employees = $employeModel->getAllEmployees();

        require BASE_PATH . '/views/dashboard/employe.php';
    }

    public function showEmployeeDetails(int $userId): void
    {
        $employeModel = new EmployeModels();
        $employee = $employeModel->getEmployeeById($userId);

        if ($employee === null) {
            http_response_code(404);
            echo 'Karyawan tidak ditemukan.';
            return;
        }

        require BASE_PATH . '/views/dashboard/employe_detail.php';
    }

    public function createEmployee(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = $_POST['name'] ?? '';
            $email = $_POST['email'] ?? '';
            $password = $_POST['password'] ?? '';
            $phone_number = $_POST['phone_number'] ?? '';

            if (filter_var($email, FILTER_VALIDATE_EMAIL) === false || empty($name) || empty($password) || empty($phone_number)) {
                http_response_code(400);
                echo 'Data karyawan tidak valid.';
                return;
            }

            $employeModel = new \App\Models\EmployeModels();
            $success = $employeModel->createEmployee($name, $email, $password, $phone_number);

            if ($success) {
                http_response_code(201);
                echo 'Karyawan berhasil dibuat.';
            } else {
                http_response_code(500);
                echo 'Terjadi kesalahan saat membuat karyawan.';
            }
        } else {
            require BASE_PATH . '/views/dashboard/employe.php';
        }
    }
}