<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Middleware\AuthMiddleware;
use App\Models\EmployeModels;

final class EmployeControllers
{
    public function showEmployees(): void
    {
        $user = AuthMiddleware::require(['owner']);
        $csrfToken =$_SESSION['csrf_token'];
        echo ("Test data dari crsf token". $csrfToken);
        // if(!$csrfToken) {
        //     http_response_code(403);
        //     echo "Anda Login Terlebih dahulu";
        //     header('Location: /');
        //     return;
        // }
        // if(!isset($_SESSION['csrf_token']) && $_SESSION['csrf_token']['role'] === 'owner') {
        //     http_response_code(401);
        //     echo 'Anda Tidak memiliki izin untuk mengakses halaman ini.';
        //     return;
        // }
        // $getUser = $_SESSION['user'] ?? null;
        // echo $getUser;
        try {
            $employeModel = new EmployeModels();
            $employees = $employeModel->getAllEmployees();

            require BASE_PATH . '/views/dashboard/employe.php';
        } catch (\Throwable $e) {
            http_response_code(500);
            error_log("Kesalahan pada server". $e->getMessage());
            echo 'Terjadi kesalahan pada server.';
        }
        
    }

    public function showEmployeeDetails(int $userId): void
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start();
        }

       $getUser = $_SESSION['user'] ?? null;

        echo '<pre>';
        var_dump($getUser);
        echo '</pre>';
        if ($userId <= 0) {
            http_response_code(400);
            echo 'ID karyawan tidak valid.';
            return;
        }

        try {
            $employeModel = new EmployeModels();

            $employee = $employeModel->getEmployeeById($userId);

            if ($employee === null) {
                http_response_code(404);
                echo 'Karyawan tidak ditemukan.';
                return;
            }

            echo '<pre>';
            print_r($employee);
            echo '</pre>';

            // Nanti kalau view sudah dibuat:
            // require BASE_PATH . '/views/dashboard/employe_detail.php';

        } catch (\Throwable $e) {
            http_response_code(500);

            error_log(
                'Kesalahan pada server: ' . $e->getMessage()
            );

            echo 'Terjadi kesalahan pada server.';
        }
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

            try {
                $employe = new \App\Models\EmployeModels();
                $pengecekanEmail = $employe->getAllEmployees();
                if (in_array($email, array_column($pengecekanEmail, 'email'))) {
                    http_response_code(403);
                    echo 'Email sudah digunakan.';
                    return;
                }
                $success = $employe->createEmployee($name, $email, $password, $phone_number);

                if ($success) {
                    http_response_code(201);
                    echo 'Karyawan berhasil dibuat.';
                } else {
                    http_response_code(500);
                    echo 'Terjadi kesalahan saat membuat karyawan.';
                }
            } catch (\Throwable $e) {
                http_response_code(500);
                error_log("Terjadi kesalahan pada server". $e->getMessage());
            }
            
        } else {
            require BASE_PATH . '/views/dashboard/employe.php';
        }
    }

    public function updateEmployee(int $userId): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'PATCH') {
            $input = file_get_contents('php://input');

            $data = [];
            parse_str($input, $data);

            $name = $data['name'] ?? '';
            $email = $data['email'] ?? '';
            $phone_number = $data['phone_number'] ?? '';
            $password = $data['password'] ?? '';

            if (filter_var($email, FILTER_VALIDATE_EMAIL) === false || empty($name) || empty($phone_number) || empty($password)) {
                http_response_code(403);
                echo 'Data karyawan tidak valid.';
                return;
            }

            try {
                $employeModel = new \App\Models\EmployeModels();
                   $employeId = $employeModel->cekEmployeeId($userId);

                if (!$userId <= 0 || !$employeId) {
                    http_response_code(404);
                    echo 'Data karyawan tidak ditemukan.';
                    return;
                }
                $success = $employeModel->updateEmployee($userId, $name, $email, $phone_number, $password);

                if ($success) {
                    http_response_code(200);
                    echo 'Karyawan berhasil diperbarui.';
                } else {
                    http_response_code(500);
                    echo 'Terjadi kesalahan saat memperbarui karyawan.';
                }
            } catch (\Throwable $e) {
                http_response_code(500);
                error_log("Kesalahan pada server: " . $e->getMessage());
            }
            
        } else {
            http_response_code(405);
            echo 'Metode tidak diizinkan.';
        }
    }

    public function deleteEmployee(int $userId): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'DELETE') {
            http_response_code(405);
            echo 'Metode tidak diizinkan.';
            return;
        }

        try {
            $employeModel = new \App\Models\EmployeModels();

            $employeId = $employeModel->cekEmployeeId($userId);

            if (!$userId <= 0 || !$employeId) {
                http_response_code(404);
                echo 'Data karyawan tidak ditemukan.';
                return;
            }

            $success = $employeModel->deleteEmployee($userId);

            if ($success) {
                http_response_code(200);
                echo 'Karyawan berhasil dihapus.';
                return;
            }

        } catch (\Throwable $e) {
            error_log('Kesalahan menghapus karyawan: ' . $e->getMessage());

            http_response_code(500);
            echo 'Terjadi kesalahan pada server.';
        }
    }

}