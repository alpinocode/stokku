<?php

declare(strict_types=1);

if (!function_exists('json_response')) {
    function json_response(int $status, array $payload): void
    {
        http_response_code($status);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($payload, JSON_UNESCAPED_UNICODE);
    }
}

if (!function_exists('json_error')) {
    function json_error(int $status, string $message, array $errors = []): void
    {
        json_response($status, ['message' => $message, 'errors' => $errors]);
    }
}

if (!function_exists('flash_message')) {
    function flash_message(string $message, string $type = 'success'): void
    {
        if (session_status() === PHP_SESSION_ACTIVE) {
            $_SESSION[$type] = $message;
        }
    }
}

if (!function_exists('text_response')) {
    function text_response(int $status, string $message): void
    {
        http_response_code($status);
        echo $message;
    }
}

if (!function_exists('method_not_allowed')) {
    function method_not_allowed(string $allow): void
    {
        http_response_code(405);
        header('Allow: ' . $allow);
        echo 'Metode HTTP tidak diizinkan.';
    }
}

if (!function_exists('current_user_id')) {
    function current_user_id(mixed $auth = null): ?int
    {
        $candidates = [
            is_array($auth) ? ($auth['user_id'] ?? $auth['id'] ?? null) : null,
            $_SESSION['user']['user_id'] ?? null,
            $_SESSION['user']['id'] ?? null,
            $_SESSION['user_id'] ?? null,
        ];
        foreach ($candidates as $value) {
            $id = filter_var($value, FILTER_VALIDATE_INT);
            if ($id !== false && $id !== null && $id > 0) {
                return $id;
            }
        }
        return null;
    }
}

if (!function_exists('parse_patch_body')) {
    function parse_patch_body(): array
    {
        $body = [];
        parse_str((string) file_get_contents('php://input'), $body);
        return is_array($body) ? $body : [];
    }
}

if (!function_exists('parse_positive_int')) {
    function parse_positive_int(mixed $raw): ?int
    {
        $id = filter_var($raw, FILTER_VALIDATE_INT);
        return ($id !== false && $id > 0) ? $id : null;
    }
}

if (!function_exists('require_delete_confirmation')) {
    function require_delete_confirmation(array $counts): bool
    {
        $force = isset($_GET['force']) && $_GET['force'] === '1';
        if ($force || ($counts['total'] ?? 0) <= 0) {
            return false;
        }
        json_response(409, [
            'requires_confirm' => true,
            'counts'           => $counts,
        ]);
        return true;
    }
}
