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
        // $userRole = $_SESSION['user']['role'];
        // echo("Cek user berdasarkan sesiion: ". $userRole);

        // if ($userRole !== 'owner'){
        //     http_response_code(401);
        //     echo "Anda Tidak dapat mengakses ini";
        //     header('/dashboard');
        // }
        try {
            $result = $this->connection->query(
                'SELECT * FROM users ORDER BY user_id DESC'
            );

            $employees = $result->fetch_all(\MYSQLI_ASSOC);
            $result->free();

            return $employees;
        } catch (\Throwable $e) {
            error_log('Gagal mengambil data karyawan: ' . $e->getMessage());

            return [];
        }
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
        if ($userId <= 0 || !$this->cekEmployeeId($userId)) {
            echo("Data karyawan tidak ditemukan!");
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
            http_response_code(500);
            echo("Terjadi Kesalahan pada server" . $e->getMessage());
            return false;
        }
        
    }

    public function updateEmployee(int $userId, string $name, string $email, string $phone_number, string $password): bool
    {
        if ($userId <= 0 || !$this->cekEmployeeId($userId)) {
            echo("Data karyawan tidak ditemukan!");
        }

        try {
            $newHash = password_hash($password, PASSWORD_DEFAULT);
            $statement = $this->connection->prepare('UPDATE users SET name = ?, email = ?, phone_number = ?, password = ? WHERE user_id = ?');
            $statement->bind_param('ssssi', $name, $email, $phone_number, $newHash, $userId);
            $result = $statement->execute();
            $statement->close();

            return $result;
        } catch (\Throwable $e) {
            http_response_code(500);
            echo("Terjadi Kesalahan pada server" . $e->getMessage());
            return false;
        }
       
    }

    public function deleteEmployee(int $userId): bool
    {
        if ($userId <= 0 || !$this->cekEmployeeId($userId)) {
            echo("Data karyawan tidak ditemukan!");
        }
        try {
            $statement = $this->connection->prepare('DELETE FROM users WHERE user_id = ?');
            $statement->bind_param('i', $userId);
            $result = $statement->execute();
            $statement->close();

            return $result;
        } catch (\Throwable $e) {
            http_response_code(500);
            echo("Terjadi Kesalahan pada server" . $e->getMessage());
            return false;
        }
   
    }
}