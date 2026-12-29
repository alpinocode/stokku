<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\SupllierModels;
use App\Middleware\AuthMiddleware;

final class SupllierControllers
{
    public function showSuppliers(): void
    {
        AuthMiddleware::require(['owner', 'employee']);

        try {
            $model = new SupllierModels();
            $search = trim((string) ($_GET['q'] ?? ''));
            $total = $model->countSuppliers($search);
            $pagination = stokku_paginate_meta($total, 'supplier-pagination', 'supplier', 9);
            $suppliers = $model->getAllSuppliersWithProducts($search, $pagination['perPage'], $pagination['offset']);
            $products = $model->getAllProductOptions();

            require BASE_PATH . '/views/dashboard/supplier.php';
        } catch (\Throwable $e) {
            error_log('Kesalahan pada server: ' . $e->getMessage());
            text_response(500, 'Terjadi kesalahan pada server.');
        }
    }

    public function createSupplier(): void
    {
        AuthMiddleware::require(['owner', 'employee']);
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            method_not_allowed('POST');
            return;
        }

        $input = $this->readInput($_POST);
        if ($input['errors'] !== []) {
            json_error(422, $input['message'], $input['errors']);
            return;
        }

        try {
            $model = new SupllierModels();
            if ($model->existsByCompanyName($input['name_company'])) {
                json_error(422, 'Supplier sudah terdaftar', ['name_company' => '']);
                return;
            }

            $ok = $model->createSupplier(
                $input['contact_person'],
                $input['name_company'],
                $input['phone_number'],
                $input['product_id']
            );
            if (!$ok) {
                text_response(500, 'Gagal menyimpan supplier.');
                return;
            }
            flash_message('Data supplier berhasil ditambahkan.');
            text_response(201, 'Supplier berhasil ditambahkan.');
            return;
        } catch (\Throwable $e) {
            error_log('Kesalahan pada server: ' . $e->getMessage());
            text_response(500, 'Terjadi kesalahan pada server.');
        }
    }

    public function updateSupplier(string|int $supplier_id): void
    {
        AuthMiddleware::require(['owner', 'employee']);
        if ($_SERVER['REQUEST_METHOD'] !== 'PATCH') {
            method_not_allowed('PATCH');
            return;
        }

        $supplier_id = parse_positive_int($supplier_id);
        if ($supplier_id === null) {
            text_response(400, 'ID supplier tidak valid.');
            return;
        }

        $body = parse_patch_body();
        $input = $this->readInput($body);
        if ($input['errors'] !== []) {
            json_error(422, $input['message'], $input['errors']);
            return;
        }

        try {
            $model = new SupllierModels();
            if ($model->existsByCompanyName($input['name_company'], $supplier_id)) {
                json_error(422, 'Supplier sudah terdaftar', ['name_company' => '']);
                return;
            }

            $ok = $model->updateSupplier(
                $supplier_id,
                $input['contact_person'],
                $input['name_company'],
                $input['phone_number'],
                $input['product_id']
            );
            if (!$ok) {
                text_response(500, 'Gagal memperbarui supplier.');
                return;
            }
            flash_message('Data supplier berhasil diubah.');
            text_response(200, 'Supplier berhasil diperbarui.');
            return;
        } catch (\Throwable $e) {
            error_log('Kesalahan pada server: ' . $e->getMessage());
            text_response(500, 'Terjadi kesalahan pada server.');
        }
    }

    public function deleteSupplier(string|int $supplier_id): void
    {
        AuthMiddleware::require(['owner', 'employee']);
        if ($_SERVER['REQUEST_METHOD'] !== 'DELETE') {
            method_not_allowed('DELETE');
            return;
        }

        $supplier_id = parse_positive_int($supplier_id);
        if ($supplier_id === null) {
            text_response(400, 'ID supplier tidak valid.');
            return;
        }

        try {
            $model = new SupllierModels();
            if (require_delete_confirmation($model->getRelationCounts($supplier_id))) {
                return;
            }

            $deleted = $model->deleteSupplier($supplier_id);
            if (!$deleted) {
                text_response(404, 'Supplier tidak ditemukan atau gagal dihapus.');
                return;
            }
            flash_message('Data supplier berhasil dihapus.');
            text_response(200, 'Supplier berhasil dihapus.');
            return;
        } catch (\mysqli_sql_exception $e) {
            if ((int) $e->getCode() === 1451) {
                text_response(409, 'Supplier tidak dapat dihapus karena sudah memiliki riwayat transaksi.');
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
        $contactPerson = trim((string) ($source['contact_person'] ?? $source['supplier_name'] ?? ''));
        $nameCompany = trim((string) ($source['name_company'] ?? ''));
        $phone = trim((string) ($source['phone_number'] ?? ''));
        $raw = $source['product_id'] ?? [];
        $productIds = is_array($raw) ? array_values(array_unique(array_filter(array_map('intval', $raw), static fn(int $id): bool => $id > 0))) : [];

        $errors = [];
        $hasEmpty = false;

        if ($nameCompany === '') {
            $errors['name_company'] = '';
            $hasEmpty = true;
        } elseif (mb_strlen($nameCompany) > 100) {
            $errors['name_company'] = 'Nama perusahaan maksimal 100 karakter.';
        }

        if ($contactPerson === '') {
            $errors['contact_person'] = '';
            $hasEmpty = true;
        } elseif (mb_strlen($contactPerson) > 100) {
            $errors['contact_person'] = 'Nama kontak maksimal 100 karakter.';
        }

        if ($phone === '') {
            $errors['phone_number'] = '';
            $hasEmpty = true;
        } elseif (!preg_match('/^[0-9+\-\s]{8,20}$/', $phone)) {
            $errors['phone_number'] = 'Format nomor telepon tidak valid (minimal 8 digit angka).';
        }

        if ($productIds === []) {
            $errors['product_id'] = 'Pilih minimal satu produk yang dipasok.';
            $hasEmpty = true;
        }

        return [
            'message' => $hasEmpty ? 'Data wajib diisi. Silakan coba lagi.' : '',
            'errors' => $errors,
            'contact_person' => $contactPerson,
            'name_company' => $nameCompany,
            'phone_number' => $phone,
            'product_id' => $productIds,
        ];
    }
}