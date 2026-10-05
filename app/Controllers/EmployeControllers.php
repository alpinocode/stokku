<?php

declare(strict_types=1);

namespace App\Controllers;
use App\Models\EmployeModels;

final class EmployeControllers
{
    public function showEmployees(): void
    {
        if(isset($_SESSION['csrf_token']) && $_SESSION['csrf_token']['role'] === 'owner') {
            http_response_code(401);
            echo 'Anda Tidak memiliki izin untuk mengakses halaman ini.';
            return;
        }
        $employeModel = new EmployeModels();
        $employees = $employeModel->getAllEmployees();

        require BASE_PATH . '/views/dashboard/employe.php';
        // header('Content-Type: application/json; charset=utf-8');

        // echo json_encode([
        //     'success' => true,
        //     'data' => $employees
        // ]);
    }

    public function showEmployeeDetails(string $userId): void
    {
        $employeModel = new EmployeModels();
        $employee = $employeModel->getEmployeeById((int)$userId);
        echo json_encode("Data Dari user tidak valid".$employee);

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

            $employe = new \App\Models\EmployeModels();
            $pengecekanEmail = $employe->getAllEmployees();
            if (in_array($email, array_column($pengecekanEmail, 'email'))) {
                http_response_code(403);
                echo 'Email sudah digunakan.';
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

    private function updateEmployee(int $userId): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = $_POST['name'] ?? '';
            $email = $_POST['email'] ?? '';
            $phone_number = $_POST['phone_number'] ?? '';

            if (filter_var($email, FILTER_VALIDATE_EMAIL) === false || empty($name) || empty($phone_number)) {
                http_response_code(400);
                echo 'Data karyawan tidak valid.';
                return;
            }

            $employeModel = new \App\Models\EmployeModels();
            $success = $employeModel->updateEmployee($userId, $name, $email, $phone_number);

            if ($success) {
                http_response_code(200);
                echo 'Karyawan berhasil diperbarui.';
            } else {
                http_response_code(500);
                echo 'Terjadi kesalahan saat memperbarui karyawan.';
            }
        } else {
            http_response_code(405);
            echo 'Metode tidak diizinkan.';
        }
    }

    public function deleteEmployee(int $userId): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'DELETE') {
            $employeModel = new \App\Models\EmployeModels();
            $success = $employeModel->deleteEmployee($userId);

            if ($success) {
                http_response_code(200);
                echo 'Karyawan berhasil dihapus.';
            } else {
                http_response_code(500);
                echo 'Terjadi kesalahan saat menghapus karyawan.';
            }
        } else {
            http_response_code(405);
            echo 'Metode tidak diizinkan.';
        }
    }

    private function startSession(): void
    {
        if (session_status() === PHP_SESSION_ACTIVE) {
            return;
        }

        session_set_cookie_params([
            'httponly' => true,
            'secure' => isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
            'samesite' => 'Lax',
            'path' => '/',
        ]);
        session_start();
    }

    private function renderLogin(?string $error = null, string $email = '', int $status = 200): void
    {
        http_response_code($status);
        $_SESSION['csrf_token'] ??= bin2hex(random_bytes(32));
        $csrfToken = $_SESSION['csrf_token'];
        $title = 'Masuk | StokKu';
        require BASE_PATH . '/views/auth/login.php';
    }

    private function redirect(string $location): never
    {
        header('Location: ' . $location, true, 303);
        exit;
    }
}