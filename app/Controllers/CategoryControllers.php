<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\CategoryModels;

final class CategoryControllers
{
    public function showCategory(): void
    {
     
        $categoryModel = new CategoryModels();
        $categories = $categoryModel->getAllCategory();

        require BASE_PATH . '/views/dashboard/category.php';
    }

    public function createCategory(): void
    {
            
            if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
                http_response_code(405);
                exit('Method Not Allowed');
            }

            // $csrfToken = $_POST['csrf_token'] ?? '';

            // if (
            //     !is_string($csrfToken) ||
            //     !isset($_SESSION['csrf_token']) ||
            //     !hash_equals($_SESSION['csrf_token'], $csrfToken)
            // ) {
            //     http_response_code(403);
            //     exit('CSRF token tidak valid.');
            // }

            $category = trim($_POST['category'] ?? '');
            $description = trim($_POST['description'] ?? '');

            if ($category === '') {
                $_SESSION['error'] = 'Nama kategori wajib diisi.';
                header('Location: /categories');
                exit;
            }

            $codeCategory = 'CAT-' . strtoupper(bin2hex(random_bytes(4)));
            try {
                $categoryModel = new CategoryModels();

                $success = $categoryModel->createCategory(
                    $codeCategory,
                    $category,
                    $description
                );

                if ($success) {
                    $_SESSION['success'] = 'Kategori berhasil ditambahkan.';
                } else {
                    $_SESSION['error'] = 'Gagal menambahkan kategori.';
                }
                header('Location: /category');
                exit;
            } catch (\Throwable $e) {
                http_response_code(500);
                error_log("Kesalahan Pada Server: " . $e->getMessage());
            }
            
    }

    public function updateCategory(int $categoryId): void
    {
        if(!$categoryId || $categoryId <= 0) {
            http_response_code(403);
            error_log("Category Id tidak ditemukan");
            exit;
        }

            
        if ($_SERVER['REQUEST_METHOD'] === 'PATCH') {
            $codeCategory = $_POST['code_category'] ?? '';
            $category = $_POST['category'] ?? '';
            $description = $_POST['description'] ?? '';

            try {
                $employeModel = new \App\Models\CategoryModels();
                $success = $employeModel->updateCategory($codeCategory,$category, $description);
                if ($success) {
                    http_response_code(200);
                    echo 'Karyawan berhasil diperbarui.';
                } else {
                    http_response_code(500);
                    echo 'Terjadi kesalahan saat memperbarui karyawan.';
                }
            } catch (\Throwable $e) {
                http_response_code(500);
                error_log("Kesalahan Pada Server: " . $e->getMessage());
            }

        } else {
            http_response_code(405);
            echo 'Metode tidak diizinkan.';
        }
       
    }

    public function deleteCategory(int $categoryId): void
    {
        if($_SERVER['REQUEST_METHOD'] === 'DELETE') {
            try {
                $categoryModel = new CategoryModels;
                $success = $categoryModel->deleteCategory($categoryId);
                if ($success) {
                    http_response_code(201);
                    echo 'Category berhasil dihapus.';
                } else {
                    http_response_code(500);
                    echo 'Terjadi kesalahan saat menghapus karyawan.';
                }

            } catch (\Throwable $e) {
                http_response_code(500);
                error_log("Kesalahan Pada Server: " . $e->getMessage());
            }
        } else {
            http_response_code(500);
            echo 'Metode tidak diizinkan.';
        }
    }
}
