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

    public function countEmployees(string $search = ''): int
    {
        if ($search !== '') {
            $stmt = $this->connection->prepare(
                'SELECT COUNT(*) AS total FROM users WHERE name LIKE ? OR email LIKE ?'
            );
            $like = '%' . $search . '%';
            $stmt->bind_param('ss', $like, $like);
            $stmt->execute();
            $total = (int) ($stmt->get_result()->fetch_assoc()['total'] ?? 0);
            $stmt->close();
            return $total;
        }

        $result = $this->connection->query('SELECT COUNT(*) AS total FROM users');
        $total = (int) ($result->fetch_assoc()['total'] ?? 0);
        $result->free();
        return $total;
    }

    public function getAllEmployees(string $search = '', ?int $limit = null, int $offset = 0): array
    {
        $sql = 'SELECT user_id, name, email, phone_number, role FROM users';

        if ($search !== '') {
            $sql .= ' WHERE name LIKE ? OR email LIKE ? ORDER BY user_id DESC';
            $like = '%' . $search . '%';
            if ($limit !== null) {
                $stmt = $this->connection->prepare($sql . ' LIMIT ? OFFSET ?');
                $stmt->bind_param('ssii', $like, $like, $limit, $offset);
            } else {
                $stmt = $this->connection->prepare($sql);
                $stmt->bind_param('ss', $like, $like);
            }
            $stmt->execute();
            $res = $stmt->get_result()->fetch_all(\MYSQLI_ASSOC);
            $stmt->close();
            return $res;
        }

        $sql .= ' ORDER BY user_id DESC';
        if ($limit !== null) {
            $stmt = $this->connection->prepare($sql . ' LIMIT ? OFFSET ?');
            $stmt->bind_param('ii', $limit, $offset);
            $stmt->execute();
            $res = $stmt->get_result()->fetch_all(\MYSQLI_ASSOC);
            $stmt->close();
            return $res;
        }

        $result = $this->connection->query($sql);
        $employees = $result->fetch_all(\MYSQLI_ASSOC);
        $result->free();
        return $employees;
    }

    public function cekEmployeeId(int $userId):bool
    {
        if($userId <= 0 ) {
            return false;
        }

        try {
            $statement = $this->connection->prepare(
                'SELECT user_id FROM users WHERE user_id = ? LIMIT 1'
            );
            $statement->bind_param('i', $userId);
            $statement->execute();
            $dataUserId = $statement->get_result()->num_rows > 0;      
            $statement->close();  

            return $dataUserId;
        } catch (\Throwable $e) {
            error_log('Gagal mengecek ID karyawan: ' . $e->getMessage());
            throw $e;
        }
    }
    


    public function getEmployeeById(int $userId): ?array
    {
        if ($userId <= 0) {
            return null;
        }

        try {
            $statement = $this->connection->prepare(
                'SELECT user_id, name, email, phone_number FROM users WHERE user_id = ? LIMIT 1'
            );

            $statement->bind_param('i', $userId);
            $statement->execute();

            $employee = $statement->get_result()->fetch_assoc();

            $statement->close();

            return $employee ?: null;
        } catch (\Throwable $e) {
            error_log('Gagal mengambil data karyawan: ' . $e->getMessage());

            return null;
        }
    }


    public function createEmployee(string $name, string $email, string $password, string $phone_number): bool
    {
        try {
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
            $statement = $this->connection->prepare('INSERT INTO users (name, email, password, phone_number, role) VALUES (?, ?, ?, ?, "employee")');
            $statement->bind_param('ssss', $name, $email, $hashedPassword, $phone_number);
            $result = $statement->execute();
            $statement->close();

            return $result;
        } catch (\Throwable $e) {
            error_log('Gagal membuat karyawan: ' . $e->getMessage());
            return false;
        }
        
    }

    public function emailUsedByOtherUser(string $email, int $userId = 0): bool
    {
        if ($userId > 0) {
            $stmt = $this->connection->prepare(
                'SELECT 1 FROM users WHERE email = ? AND user_id != ? LIMIT 1'
            );
            $stmt->bind_param('si', $email, $userId);
        } else {
            $stmt = $this->connection->prepare(
                'SELECT 1 FROM users WHERE email = ? LIMIT 1'
            );
            $stmt->bind_param('s', $email);
        }
        $stmt->execute();
        $exists = $stmt->get_result()->num_rows > 0;
        $stmt->close();

        return $exists;
    }

    public function updateEmployee(int $userId, string $name, string $email, string $phone_number, ?string $password = null): bool
    {
        if ($password !== null && $password !== '') {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $this->connection->prepare(
                'UPDATE users SET name = ?, email = ?, phone_number = ?, password = ? WHERE user_id = ?'
            );
            $stmt->bind_param('ssssi', $name, $email, $phone_number, $hash, $userId);
        } else {
            $stmt = $this->connection->prepare(
                'UPDATE users SET name = ?, email = ?, phone_number = ? WHERE user_id = ?'
            );
            $stmt->bind_param('sssi', $name, $email, $phone_number, $userId);
        }

        $result = $stmt->execute();
        $stmt->close();

        return $result;
    }

    public function getRelationCounts(int $userId): array
    {
        $stmt = $this->connection->prepare(
            'SELECT
                (SELECT COUNT(*) FROM stock_ins WHERE user_id = ?) AS stock_ins,
                (SELECT COUNT(*) FROM stock_outs WHERE user_id = ?) AS stock_outs'
        );
        $stmt->bind_param('ii', $userId, $userId);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc() ?: [];
        $stmt->close();

        $stockIns  = (int) ($row['stock_ins'] ?? 0);
        $stockOuts = (int) ($row['stock_outs'] ?? 0);

        return [
            'stock_ins'  => $stockIns,
            'stock_outs' => $stockOuts,
            'total'      => $stockIns + $stockOuts,
        ];
    }

    public function deleteEmployee(int $userId): bool
    {
        if ($userId <= 0) {
            return false;
        }
        try {
            $statement = $this->connection->prepare('DELETE FROM users WHERE user_id = ?');
            $statement->bind_param('i', $userId);
            $statement->execute();
            $affected = $statement->affected_rows;
            $statement->close();

            return $affected > 0;
        } catch (\Throwable $e) {
            error_log('Gagal menghapus karyawan: ' . $e->getMessage());
            return false;
        }
    }
}