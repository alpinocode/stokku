<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\CategoryModels;
use App\Middleware\AuthMiddleware;

final class CategoryControllers
{
    private const ROLES = ['owner', 'employee'];

    public function showCategory(): void
    {
        AuthMiddleware::require(self::ROLES);

        try {
            $categoryModel = new CategoryModels();
            $search = trim((string) ($_GET['q'] ?? ''));
            $total = $categoryModel->countCategories($search);
            $pagination = stokku_paginate_meta($total, 'category-pagination', 'kategori', 10);
            $categories = $categoryModel->getAllCategory($search, $pagination['perPage'], $pagination['offset']);
            require BASE_PATH . '/views/dashboard/category.php';
        } catch (\Throwable $e) {
            error_log('Kesalahan pada server: ' . $e->getMessage());
            text_response(500, 'Terjadi kesalahan pada server.');
        }
    }

    public function createCategory(): void
    {
        AuthMiddleware::require(self::ROLES);
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            method_not_allowed('POST');
            return;
        }

        [$name, $description, $message, $errors] = $this->readInput($_POST);
        if ($errors !== []) {
            json_error(422, $message, $errors);
            return;
        }

        try {
            $model = new CategoryModels();
            if ($model->existsByName($name)) {
                json_error(422, 'Kategori sudah terdaftar', ['category' => '']);
                return;
            }
            if (!$model->createCategory($name, $description)) {
                text_response(500, 'Gagal menambahkan kategori.');
                return;
            }
            flash_message('Data kategori berhasil ditambahkan.');
            text_response(201, 'Kategori berhasil ditambahkan.');
        } catch (\Throwable $e) {
            error_log('Kesalahan pada server: ' . $e->getMessage());
            text_response(500, 'Terjadi kesalahan pada server.');
        }
    }

    public function updateCategory(string|int $categoryId): void
    {
        AuthMiddleware::require(self::ROLES);
        if ($_SERVER['REQUEST_METHOD'] !== 'PATCH') {
            method_not_allowed('PATCH');
            return;
        }

        $categoryId = parse_positive_int($categoryId);
        if ($categoryId === null) {
            text_response(400, 'ID kategori tidak valid.');
            return;
        }

        $body = parse_patch_body();
        [$name, $description, $message, $errors] = $this->readInput($body);
        if ($errors !== []) {
            json_error(422, $message, $errors);
            return;
        }

        try {
            $model = new CategoryModels();
            if (!$model->categoryExists($categoryId)) {
                text_response(404, 'Kategori tidak ditemukan.');
                return;
            }
            if ($model->existsByName($name, $categoryId)) {
                json_error(422, 'Kategori sudah terdaftar', ['category' => '']);
                return;
            }
            if (!$model->updateCategory($categoryId, $name, $description)) {
                text_response(500, 'Terjadi kesalahan saat memperbarui kategori.');
                return;
            }
            flash_message('Data kategori berhasil diubah.');
            text_response(200, 'Kategori berhasil diperbarui.');
        } catch (\Throwable $e) {
            error_log('Kesalahan pada server: ' . $e->getMessage());
            text_response(500, 'Terjadi kesalahan pada server.');
        }
    }

    public function deleteCategory(string|int $categoryId): void
    {
        AuthMiddleware::require(self::ROLES);
        if ($_SERVER['REQUEST_METHOD'] !== 'DELETE') {
            method_not_allowed('DELETE');
            return;
        }

        $categoryId = parse_positive_int($categoryId);
        if ($categoryId === null) {
            text_response(400, 'ID kategori tidak valid.');
            return;
        }

        try {
            $model = new CategoryModels();
            if (!$model->categoryExists($categoryId)) {
                text_response(404, 'Kategori tidak ditemukan atau gagal dihapus.');
                return;
            }

            if (require_delete_confirmation($model->getRelationCounts($categoryId))) {
                return;
            }

            if (!$model->deleteCategory($categoryId)) {
                text_response(404, 'Kategori tidak ditemukan atau gagal dihapus.');
                return;
            }
            flash_message('Data kategori berhasil dihapus.');
            text_response(200, 'Kategori berhasil dihapus.');
        } catch (\mysqli_sql_exception $e) {
            if ((int) $e->getCode() === 1451) {
                text_response(409, 'Kategori tidak dapat dihapus karena masih dipakai oleh produk.');
                return;
            }
            error_log('Kesalahan pada server: ' . $e->getMessage());
            text_response(500, 'Terjadi kesalahan pada server.');
        } catch (\Throwable $e) {
            error_log('Kesalahan pada server: ' . $e->getMessage());
            text_response(500, 'Terjadi kesalahan pada server.');
        }
    }
    private function readInput(array $source): array
    {
        $name = trim((string) ($source['category'] ?? $source['category_name'] ?? $source['name'] ?? ''));
        $description = trim((string) ($source['description'] ?? ''));

        $errors = [];
        $hasEmpty = false;

        if ($name === '') {
            $errors['category'] = '';
            $hasEmpty = true;
        } elseif (mb_strlen($name) > 100) {
            $errors['category'] = 'Nama kategori maksimal 100 karakter.';
        }

        if (mb_strlen($description) > 255) {
            $errors['description'] = 'Keterangan maksimal 255 karakter.';
        }

        return [$name, $description, $hasEmpty ? 'Data wajib diisi. Silakan coba lagi.' : '', $errors];
    }
}
