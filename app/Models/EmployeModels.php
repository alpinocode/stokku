<?php

declare(strict_types=1);

namespace App\Models;

final class EmployeModels
{
    private \mysqli $connection;

    public function __construct()
    {
        $this->connection = require dirname(__DIR__, 2) . '/config/database.php';
    }

    public function getAllEmployees(): array
    {
        $result = $this->connection->query('SELECT * FROM users ORDER BY user_id DESC');
        return $result->fetch_all(\MYSQLI_ASSOC);
    }

    public function getEmployeeById(int $userId): ?array
    {   
        $statement = $this->connection->prepare('SELECT * FROM users WHERE user_id = ? LIMIT 1');
        $statement->bind_param('i', $userId);
        $statement->execute();
        $employee = $statement->get_result()->fetch_assoc();
        $statement->close();

        return $employee ?: null;
    }

    public function createEmployee(string $name, string $email, string $password, string $phone_number): bool
    {
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        $statement = $this->connection->prepare('INSERT INTO users (name, email, password, phone_number, role) VALUES (?, ?, ?, ?, "employee")');
        $statement->bind_param('ssss', $name, $email, $hashedPassword, $phone_number);
        $result = $statement->execute();
        $statement->close();

        return $result;
    }

    public function updateEmployee(int $userId, string $name, string $email, string $phone_number): bool
    {
        $statement = $this->connection->prepare('UPDATE users SET name = ?, email = ?, phone_number = ? WHERE user_id = ?');
        $statement->bind_param('sssi', $name, $email, $phone_number, $userId);
        $result = $statement->execute();
        $statement->close();

        return $result;
    }

    public function deleteEmployee(int $userId): bool
    {
        $statement = $this->connection->prepare('DELETE FROM users WHERE user_id = ?');
        $statement->bind_param('i', $userId);
        $result = $statement->execute();
        $statement->close();

        return $result;
    }
}