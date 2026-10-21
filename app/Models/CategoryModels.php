<?php

declare(strict_types=1);

namespace App\Models;

final class CategoryModels
{
    private \mysqli $connection;

    public function __construct()
    {
        $this->connection = require dirname(__DIR__, 2) . "/config/database.php";
    }

    public function getAllCategory(): array
    {
        try {
            $result = $this->connection->query('SELECT * FROM category');
            $category = $result->fetch_all(\MYSQLI_ASSOC);
            $result->free();
            return $category;
        } catch (\Throwable $e) {
            error_log('Gagal mengambil data category: ' . $e->getMessage());

            return [];
        }

    }

    public function createCategory(string $code_category, string $category, string $description):bool
    {
        try {
            $statement = $this->connection->prepare(
                'INSERT INTO category (code_category, category, description) VALUES (?,?,?)'
            );

            $statement->bind_param('sss', $code_category, $category, $description);

            $statement->execute();
            $statement->close();

            return true;
        } catch (\Throwable $e) {
            $this->connection->rollback();

            error_log("Gagal membuat category:". $e->getMessage());
            return false;
        }
    }

    public function updateCategory(string $code_category,string $category, string $description) {
        try {
            $statement = $this->connection->prepare(
                'UPDATE category SET category=?, description=? where code_category = 1'
            );

            $statement->bind_param(
                'sss', $category, $description, $code_category
            );

            $result = $statement->execute();
            $statement->close();

            return $result;
        } catch (\Throwable $e) {
            $this->connection->rollback();
            error_log("Gagal Memperbarui produk: " . $e->getMessage());
            return false;
        }
    }

    public function deleteCategory(int $categoryId):bool
    {
        try {
            if(!$categoryId) {
                http_response_code(403);
                echo("Category Id tidak ditemukan");
            }

            $statement = $this->connection->prepare('DELETE FROM category WHERE code_category = ?');
            $statement->bind_param('i', $categoryId);
            $result = $statement->execute();
            $statement->close();
            return  $result;
        } catch (\Throwable $e) {
            http_response_code(500);
            echo("Terjadi Kesalahan pada server" . $e->getMessage());
            return false;
        }
    }
}