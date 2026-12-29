<?php

declare(strict_types=1);

namespace App\Middleware;

final class AuthMiddleware
{
    public const IDLE_TIMEOUT_SECONDS = 3600;

    public static function startSession(): void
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

    public static function user(): ?array
    {
        self::startSession();
        return $_SESSION['user'] ?? null;
    }

    public static function require(array $roles = []): array
    {
        $user = self::user();

        if ($user === null) {
            self::redirectToLogin();
        }

        if (self::isIdleExpired()) {
            self::logout();
            self::redirectToLogin();
        }

        $userId = (int) ($user['user_id'] ?? $user['id'] ?? 0);
        $dbUser = self::findUser($userId);

        if ($dbUser === null) {
            self::logout();
            self::redirectToLogin();
        }

        $user['role'] = $dbUser['role'];
        $_SESSION['user'] = $user;
        $_SESSION['last_activity'] = time();

        if ($roles !== [] && !in_array($user['role'], $roles, true)) {
            $acceptsJson = str_contains((string) ($_SERVER['HTTP_ACCEPT'] ?? ''), 'application/json');
            $isGet = ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'GET';
            if ($isGet && !$acceptsJson) {
                http_response_code(403);
                require dirname(__DIR__, 2) . '/views/errors/403.php';
                exit;
            }
            text_response(403, 'Anda tidak punya akses ke halaman ini.');
            exit;
        }

        return $user;
    }

    public static function isIdleExpired(): bool
    {
        self::startSession();
        $lastActivity = $_SESSION['last_activity'] ?? null;

        return is_int($lastActivity) && (time() - $lastActivity) > self::IDLE_TIMEOUT_SECONDS;
    }

    public static function clearExpiredSession(): bool
    {
        if (isset($_SESSION['user']) && self::isIdleExpired()) {
            self::logout();
            return true;
        }

        return false;
    }

    private static function findUser(int $userId): ?array
    {
        if ($userId <= 0) {
            return null;
        }

        try {
            $connection = require dirname(__DIR__, 2) . '/config/database.php';

            $stmt = $connection->prepare(
                'SELECT user_id, role FROM users WHERE user_id = ? LIMIT 1'
            );
            $stmt->bind_param('i', $userId);
            $stmt->execute();
            $row = $stmt->get_result()->fetch_assoc();
            $stmt->close();

            return $row ?: null;
        } catch (\Throwable $e) {
            error_log('Gagal memverifikasi user session: ' . $e->getMessage());
            return null;
        }
    }

    private static function logout(): void
    {
        self::startSession();
        $_SESSION = [];
        session_regenerate_id(true);
    }

    private static function redirectToLogin(): void
    {
        self::startSession();
        $_SESSION['error'] = 'Sesi Anda telah berakhir. Silakan masuk kembali.';
        header('Location: /', true, 303);
        exit;
    }
}