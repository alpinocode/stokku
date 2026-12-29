<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Middleware\AuthMiddleware;
use App\Models\AuthModels;
use App\Models\DashboardModel;

final class AuthControllers
{
    public function showLogin(): void
    {
        $this->startSession();

        if (AuthMiddleware::clearExpiredSession()) {
            $this->startSession();
            $_SESSION['error'] = 'Sesi Anda telah berakhir. Silakan masuk kembali.';
        }

        if (isset($_SESSION['user'])) {
            $this->redirect('/dashboard');
        }

        $error = $_SESSION['error'] ?? null;
        unset($_SESSION['error']);

        $this->renderLogin($error);
    }

    public function loginPost(): void
    {
        $this->startSession();
        $csrfToken = $_POST['csrf_token'] ?? '';

        if (
            !is_string($csrfToken)
            || !isset($_SESSION['csrf_token'])
            || !hash_equals($_SESSION['csrf_token'], $csrfToken)
        ) {
            text_response(403, 'Permintaan tidak valid. Muat ulang halaman dan coba lagi.');
            return;
        }

        $email = $_POST['email'] ?? '';
        $password = $_POST['password'] ?? '';
        $email = is_string($email) ? trim($email) : '';
        $password = is_string($password) ? $password : '';

        if ($email === '' || $password === '') {
            $this->renderLogin('Email dan kata sandi wajib diisi.', $email, 400);
            return;
        }

        if (filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
            $this->renderLogin('Format email tidak valid.', $email, 400);
            return;
        }

        try {
            $user = (new AuthModels())->login($email, $password);
        } catch (\Throwable $exception) {
            error_log('Login database error: ' . $exception->getMessage());
            $this->renderLogin('Login belum dapat diproses. Coba lagi nanti.', $email, 503);
            return;
        }

        if ($user === null) {
            $this->renderLogin('Email atau kata sandi salah.', $email, 401);
            return;
        }

        session_regenerate_id(true);
        $_SESSION['user'] = [
            'id'   => (string) $user['user_id'],
            'name' => (string) $user['name'],
            'role' => (string) $user['role'],
        ];
        $_SESSION['last_activity'] = time();
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));

        $this->redirect('/dashboard');
    }

    public function dashboard(): void
    {
        $user = AuthMiddleware::require(['owner', 'employee']);

        $title = 'Dashboard | StokKu';
        $csrfToken = $_SESSION['csrf_token'] ?? '';
        $dashboard = null;
        $dashboardError = null;

        try {
            $dashboard = (new DashboardModel())->overview();
        } catch (\mysqli_sql_exception $exception) {
            error_log('Dashboard database error: ' . $exception->getMessage());
            $dashboardError = $exception->getCode() === 1146
                ? 'Tabel inventori belum tersedia. Jalankan database/erd_migration.sql untuk menyiapkan skema ERD.'
                : 'Data dashboard belum dapat dimuat. Periksa koneksi database lalu muat ulang halaman.';
        }

        require BASE_PATH . '/views/dashboard/dashboard.php';
    }

    public function logout(): void
    {
        $this->startSession();
        $csrfToken = $_POST['csrf_token'] ?? '';

        if (
            !is_string($csrfToken)
            || !isset($_SESSION['csrf_token'])
            || !hash_equals($_SESSION['csrf_token'], $csrfToken)
        ) {
            text_response(403, 'Permintaan tidak valid.');
            return;
        }

        $_SESSION = [];
        session_destroy();
        setcookie(session_name(), '', time() - 3600, '/');

        $this->redirect('/');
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
