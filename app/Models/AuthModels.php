<?php

declare(strict_types=1);

namespace App\Models;

use mysqli;

final class AuthModels
{
    private mysqli $connection;

    public function __construct()
    {
        $this->connection = require __DIR__ . '/../../config/database.php';
    }

    public function login(string $email, string $password): ?array
    {
        $statement = $this->connection->prepare(
            'SELECT user_id, name, email, password, role
             FROM users
             WHERE email = ?
             LIMIT 1'
        );

        $statement->bind_param('s', $email);
        $statement->execute();

        $user = $statement->get_result()->fetch_assoc();

        $statement->close();

        if ($user === null) {
            return null;
        }

        $storedPassword = (string) $user['password'];

        if (!password_verify($password, $storedPassword)) {
            return null;
        }

        if (password_needs_rehash($storedPassword, PASSWORD_DEFAULT)) {
            $newHash = password_hash($password, PASSWORD_DEFAULT);

            $update = $this->connection->prepare(
                'UPDATE users SET password = ? WHERE user_id = ?'
            );

            $update->bind_param(
                'ss',
                $newHash,
                $user['user_id']
            );

            $update->execute();
            $update->close();
        }

        unset($user['password']);

        return $user;
    }
}