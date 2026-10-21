<?php

declare(strict_types=1);

namespace App\Middleware;

final class AuthMiddleware
{
    public static function startSession(): void
    {
        if (session_status() === PHP_SESSION_ACTIVE) {
            return;
        }

        session_set_cookie_params([
            'httponly' => true,
            'secure'   => isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
            'samesite' => 'Lax',
            'path'     => '/',
        ]);
        session_start();
    }

    public static function user(): ?array
    {
        self::startSession();
        return $_SESSION['user'] ?? null;
    }

    /** Wajib login, dan (opsional) harus punya salah satu role tertentu. */
    public static function require(array $roles = []): array
    {
        $user = self::user();

        if ($user === null) {
            header('Location: /', true, 303);
            exit;
        }

        if ($roles !== [] && !in_array($user['role'], $roles, true)) {
            http_response_code(403);
            echo 'Anda tidak punya akses ke halaman ini.';
            exit;
        }

        return $user;
    }
}