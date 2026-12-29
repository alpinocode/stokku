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
        $employeeError = null;
        try {
            $employeModel = new EmployeModels();
            $search = trim((string) ($_GET['q'] ?? ''));
            $total = $employeModel->countEmployees($search);
            $pagination = stokku_paginate_meta($total, 'employee-pagination', 'karyawan', 10);
            $employees = $employeModel->getAllEmployees($search, $pagination['perPage'], $pagination['offset']);
        } catch (\Throwable $e) {
            error_log('Kesalahan pada server: ' . $e->getMessage());
            $employees = [];
            $pagination = stokku_paginate_meta(0, 'employee-pagination', 'karyawan', 10);
            $employeeError = 'Data tidak dapat ditampilkan. Silakan coba lagi.';
            http_response_code(500);
        }

        require BASE_PATH . '/views/dashboard/employe.php';

    }

    public function showEmployeeDetails(string|int $userId): void
    {
        AuthMiddleware::require(['owner']);

        try {
            $employeModel = new EmployeModels();

            $employee = $employeModel->getEmployeeById($userId);

            if ($employee === null) {
                text_response(404, 'Karyawan tidak ditemukan.');
                return;
            }
        } catch (\Throwable $e) {
            error_log('Kesalahan pada server: ' . $e->getMessage());
            text_response(500, 'Terjadi kesalahan pada server.');
        }
    }

    public function createEmployee(): void
    {
        AuthMiddleware::require(['owner']);

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            [$data, $message, $errors] = $this->validateEmployeeInput($_POST, true);
            if ($errors !== []) {
                json_error(422, $message, $errors);
                return;
            }

            try {
                $employe = new EmployeModels();
                if ($employe->emailUsedByOtherUser($data['email'])) {
                    json_error(409, '', ['email' => 'Email sudah digunakan. Silakan gunakan email lain.']);
                    return;
                }
                $success = $employe->createEmployee($data['name'], $data['email'], (string) $data['password'], $data['phone_number']);

                if ($success) {
                    flash_message('Data Karyawan berhasil ditambahkan.');
                    text_response(201, 'Karyawan berhasil dibuat.');
                    return;
                } else {
                    text_response(500, 'Terjadi kesalahan saat membuat karyawan.');
                    return;
                }
            } catch (\Throwable $e) {
                error_log("Terjadi kesalahan pada server: " . $e->getMessage());
                text_response(500, 'Terjadi kesalahan pada server.');
                return;
            }

        } else {
            require BASE_PATH . '/views/dashboard/employe.php';
        }
    }

    public function updateEmployee(string|int $userId): void
    {
        AuthMiddleware::require(['owner']);
        if ($_SERVER['REQUEST_METHOD'] === 'PATCH') {
            $body = parse_patch_body();
            [$data, $message, $errors] = $this->validateEmployeeInput($body, false);
            if ($errors !== []) {
                json_error(422, $message, $errors);
                return;
            }

            try {
                $userId = parse_positive_int($userId);
                $employeModel = new EmployeModels();

                if ($userId === null || !$employeModel->cekEmployeeId($userId)) {
                    text_response(404, 'Data karyawan tidak ditemukan.');
                    return;
                }

                if ($employeModel->emailUsedByOtherUser($data['email'], $userId)) {
                    json_error(409, '', ['email' => 'Email sudah digunakan. Silakan gunakan email lain.']);
                    return;
                }

                $success = $employeModel->updateEmployee($userId, $data['name'], $data['email'], $data['phone_number'], $data['password']);

                if ($success) {
                    flash_message('Data Karyawan berhasil diubah.');
                    text_response(200, 'Karyawan berhasil diperbarui.');
                    return;
                } else {
                    text_response(500, 'Terjadi kesalahan saat memperbarui karyawan.');
                    return;
                }
            } catch (\mysqli_sql_exception $e) {
                if ($e->getCode() === 1062) {
                    text_response(409, 'Email sudah digunakan oleh pengguna lain.');
                    return;
                }
                error_log($e->getMessage());
                text_response(500, 'Terjadi kesalahan pada server.');
                return;
            } catch (\Throwable $e) {
                error_log($e->getMessage());
                text_response(500, 'Terjadi kesalahan pada server.');
                return;
            }

        } else {
            method_not_allowed('PATCH');
        }
    }

    public function deleteEmployee(string|int $userId): void
    {
        AuthMiddleware::require(['owner']);
        if ($_SERVER['REQUEST_METHOD'] !== 'DELETE') {
            method_not_allowed('DELETE');
            return;
        }

        try {
            $userId = parse_positive_int($userId);
            $employeModel = new EmployeModels();

            if ($userId === null || !$employeModel->cekEmployeeId($userId)) {
                text_response(404, 'Data karyawan tidak ditemukan.');
                return;
            }

            if (require_delete_confirmation($employeModel->getRelationCounts($userId))) {
                return;
            }

            $success = $employeModel->deleteEmployee($userId);

            if ($success) {
                flash_message('Data Karyawan berhasil dihapus.');
                text_response(200, 'Karyawan berhasil dihapus.');
                return;
            }

        } catch (\mysqli_sql_exception $e) {
            if ($e->getCode() === 1451) {
                text_response(409, 'Karyawan tidak dapat dihapus karena memiliki data terkait.');
                return;
            }
            error_log('Kesalahan menghapus karyawan: ' . $e->getMessage());
            text_response(500, 'Terjadi kesalahan pada server.');
        } catch (\Throwable $e) {
            error_log('Kesalahan menghapus karyawan: ' . $e->getMessage());
            text_response(500, 'Terjadi kesalahan pada server.');
        }
    }

    private function validateEmployeeInput(array $source, bool $requirePassword): array
    {
        $name = trim((string) ($source['name'] ?? ''));
        $email = trim((string) ($source['email'] ?? ''));
        $phone_number = trim((string) ($source['phone_number'] ?? $source['phone'] ?? ''));
        $rawPassword = (string) ($source['password'] ?? '');
        $password = $requirePassword ? $rawPassword : ($rawPassword !== '' ? $rawPassword : null);

        $errors = [];
        $hasEmpty = false;

        if ($name === '') {
            $errors['name'] = '';
            $hasEmpty = true;
        }
        if ($email === '') {
            $errors['email'] = '';
            $hasEmpty = true;
        } elseif (filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
            $errors['email'] = 'Format email tidak valid.';
        }
        if ($phone_number === '') {
            $errors['phone_number'] = '';
            $hasEmpty = true;
        } elseif (!preg_match('/^[0-9+\-\s]{8,20}$/', $phone_number)) {
            $errors['phone_number'] = 'Format nomor telepon tidak valid (minimal 8 digit angka).';
        }

        if ($requirePassword && $rawPassword === '') {
            $errors['password'] = '';
            $hasEmpty = true;
        } elseif ($password !== null && mb_strlen($password) < 8) {
            $errors['password'] = 'Kata sandi minimal 8 karakter.';
        }

        return [
            ['name' => $name, 'email' => $email, 'phone_number' => $phone_number, 'password' => $password],
            $hasEmpty ? 'Data wajib diisi. Silakan coba lagi.' : '',
            $errors,
        ];
    }
}